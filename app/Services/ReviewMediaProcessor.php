<?php

namespace App\Services;

use App\Contracts\CustomerReviewMediaProcessor as CustomerReviewMediaProcessorContract;
use App\Exceptions\ReviewMediaProcessingException;
use Illuminate\Http\UploadedFile;
use Symfony\Component\Process\Process;
use Throwable;

class ReviewMediaProcessor implements CustomerReviewMediaProcessorContract
{
    private ?bool $videoCompressionSupport = null;

    public function supportsVideoCompression(): bool
    {
        if ($this->videoCompressionSupport !== null) {
            return $this->videoCompressionSupport;
        }

        if (! function_exists('proc_open')) {
            return $this->videoCompressionSupport = false;
        }

        try {
            $probe = new Process([(string) config('reviews.ffprobe_binary'), '-version']);
            $probe->setTimeout(3);
            $probe->mustRun();

            $encoders = new Process([(string) config('reviews.ffmpeg_binary'), '-hide_banner', '-encoders']);
            $encoders->setTimeout(5);
            $encoders->mustRun();

            return $this->videoCompressionSupport = preg_match('/\blibx264\b/', $encoders->getOutput()) === 1
                && preg_match('/\baac\b/', $encoders->getOutput()) === 1;
        } catch (Throwable) {
            return $this->videoCompressionSupport = false;
        }
    }

    public function isValidDirectMp4(UploadedFile $file): bool
    {
        if (! $file->isValid() || $file->getMimeType() !== 'video/mp4'
            || strtolower($file->getClientOriginalExtension()) !== 'mp4'
            || $file->getSize() < 16 || $file->getSize() > 10 * 1024 * 1024) {
            return false;
        }

        $stream = @fopen($file->getRealPath(), 'rb');
        if ($stream === false) {
            return false;
        }

        try {
            $header = fread($stream, 16);
        } finally {
            fclose($stream);
        }

        if (! is_string($header) || strlen($header) < 16 || substr($header, 4, 4) !== 'ftyp') {
            return false;
        }

        $boxSize = unpack('Nsize', substr($header, 0, 4))['size'] ?? 0;
        $majorBrand = substr($header, 8, 4);

        return $boxSize >= 16 && $boxSize <= $file->getSize()
            && preg_match('/^[\x20-\x7E]{4}$/', $majorBrand) === 1;
    }

    public function processImage(UploadedFile $file): array
    {
        if (! function_exists('imagewebp')) {
            throw new ReviewMediaProcessingException('WebP image support is not enabled on this server.');
        }

        $dimensions = @getimagesize($file->getRealPath());
        if ($dimensions === false || $dimensions[0] < 1 || $dimensions[1] < 1
            || (int) config('reviews.max_image_pixels', 24000000) < $dimensions[0] * $dimensions[1]) {
            throw new ReviewMediaProcessingException('The selected image dimensions are not supported.');
        }

        $image = @imagecreatefromstring((string) file_get_contents($file->getRealPath()));
        if ($image === false) {
            throw new ReviewMediaProcessingException('The selected image could not be decoded.');
        }

        $width = imagesx($image);
        $height = imagesy($image);
        $scale = min(1, 1200 / max($width, $height));
        $outputWidth = max(1, (int) round($width * $scale));
        $outputHeight = max(1, (int) round($height * $scale));
        $resized = imagecreatetruecolor($outputWidth, $outputHeight);

        if ($resized === false) {
            imagedestroy($image);
            throw new ReviewMediaProcessingException('The selected image could not be resized.');
        }

        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        imagecopyresampled($resized, $image, 0, 0, 0, 0, $outputWidth, $outputHeight, $width, $height);
        imagedestroy($image);

        $path = $this->temporaryPath('.webp');
        $saved = false;

        try {
            foreach ([84, 76, 68, 60, 52, 44] as $quality) {
                if (! imagewebp($resized, $path, $quality)) {
                    throw new ReviewMediaProcessingException('The selected image could not be encoded as WebP.');
                }

                clearstatcache(true, $path);
                if (filesize($path) <= 300 * 1024) {
                    break;
                }
            }

            $saved = true;

            return [
                'type' => 'image',
                'path' => $path,
                'thumbnail_path' => null,
                'mime_type' => 'image/webp',
                'duration_seconds' => null,
                'file_size_bytes' => filesize($path),
            ];
        } finally {
            imagedestroy($resized);
            if (! $saved && is_file($path)) {
                @unlink($path);
            }
        }
    }

    public function processVideo(UploadedFile $file): array
    {
        if (! $this->supportsVideoCompression()) {
            return $this->copyDirectMp4($file);
        }

        $ffprobe = (string) config('reviews.ffprobe_binary');
        $ffmpeg = (string) config('reviews.ffmpeg_binary');
        $inputPath = $file->getRealPath();
        $outputPath = $this->temporaryPath('.mp4');
        $thumbnailPath = $this->temporaryPath('.jpg');
        $saved = false;

        try {
            $probe = new Process([
                $ffprobe, '-v', 'error', '-show_entries', 'format=duration',
                '-of', 'default=noprint_wrappers=1:nokey=1', $inputPath,
            ]);
            $probe->setTimeout(45);
            $probe->mustRun();
            $duration = (float) trim($probe->getOutput());

            if (! is_finite($duration) || $duration <= 0 || $duration > (int) config('reviews.max_video_seconds', 30)) {
                throw new ReviewMediaProcessingException('Videos must be 30 seconds or shorter.');
            }

            $compress = new Process([
                $ffmpeg, '-hide_banner', '-loglevel', 'error', '-y', '-i', $inputPath,
                '-map_metadata', '-1', '-vf', 'scale=1280:720:force_original_aspect_ratio=decrease:force_divisible_by=2',
                '-filter_threads', '2', '-c:v', 'libx264', '-preset', 'fast', '-threads', '2', '-b:v', '900k', '-maxrate', '1100k', '-bufsize', '1800k',
                '-c:a', 'aac', '-b:a', '96k', '-movflags', '+faststart', '-sn', $outputPath,
            ]);
            $compress->setTimeout(180);
            $compress->mustRun();

            $thumbnail = new Process([
                $ffmpeg, '-hide_banner', '-loglevel', 'error', '-y', '-ss', '0.5', '-i', $outputPath,
                '-frames:v', '1', '-vf', 'scale=640:640:force_original_aspect_ratio=decrease', $thumbnailPath,
            ]);
            $thumbnail->setTimeout(45);
            $thumbnail->mustRun();

            if (! is_file($outputPath) || ! is_file($thumbnailPath)) {
                throw new ReviewMediaProcessingException('The video could not be optimized.');
            }

            $saved = true;

            return [
                'type' => 'video',
                'path' => $outputPath,
                'thumbnail_path' => $thumbnailPath,
                'mime_type' => 'video/mp4',
                'duration_seconds' => (int) ceil($duration),
                'file_size_bytes' => filesize($outputPath),
            ];
        } catch (ReviewMediaProcessingException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            throw new ReviewMediaProcessingException('Video processing is unavailable. Please try again later.', previous: $exception);
        } finally {
            if (! $saved) {
                @unlink($outputPath);
                @unlink($thumbnailPath);
            }
        }
    }

    /** @return array{type: string, path: string, thumbnail_path: null, mime_type: string, duration_seconds: null, file_size_bytes: int} */
    private function copyDirectMp4(UploadedFile $file): array
    {
        if (! $this->isValidDirectMp4($file)) {
            throw new ReviewMediaProcessingException('Please upload a valid MP4 video no larger than 10 MB.');
        }

        $path = $this->temporaryPath('.mp4');
        if (! @copy($file->getRealPath(), $path)) {
            @unlink($path);
            throw new ReviewMediaProcessingException('The video could not be saved. Please try again.');
        }

        return [
            'type' => 'video',
            'path' => $path,
            'thumbnail_path' => null,
            'mime_type' => 'video/mp4',
            'duration_seconds' => null,
            'file_size_bytes' => filesize($path),
        ];
    }

    public function cleanup(array $processed): void
    {
        foreach ([$processed['path'] ?? null, $processed['thumbnail_path'] ?? null] as $path) {
            if (is_string($path) && is_file($path)) {
                @unlink($path);
            }
        }
    }

    private function temporaryPath(string $extension): string
    {
        $directory = storage_path('app/review-tmp');

        if (! is_dir($directory) && ! mkdir($directory, 0700, true) && ! is_dir($directory)) {
            throw new ReviewMediaProcessingException('Media temporary storage is unavailable.');
        }

        $path = tempnam($directory, 'review-');
        if ($path === false) {
            throw new ReviewMediaProcessingException('Media temporary storage is unavailable.');
        }

        @unlink($path);

        return $path.$extension;
    }
}
