<?php

namespace Tests\Support;

use App\Contracts\CustomerReviewMediaProcessor;
use App\Exceptions\ReviewMediaProcessingException;
use Illuminate\Http\UploadedFile;

class FakeCustomerReviewMediaProcessor implements CustomerReviewMediaProcessor
{
    public bool $failVideo = false;

    public int $videoDuration = 12;

    public bool $videoCompressionEnabled = true;

    public function supportsVideoCompression(): bool
    {
        return $this->videoCompressionEnabled;
    }

    public function isValidDirectMp4(UploadedFile $file): bool
    {
        $header = @file_get_contents($file->getRealPath(), false, null, 0, 16);

        return $file->isValid() && $file->getMimeType() === 'video/mp4'
            && strtolower($file->getClientOriginalExtension()) === 'mp4'
            && $file->getSize() >= 16 && $file->getSize() <= 10 * 1024 * 1024
            && is_string($header) && substr($header, 4, 4) === 'ftyp';
    }

    public function processImage(UploadedFile $file): array
    {
        return $this->makeMedia('image', 'image/webp', null, null);
    }

    public function processVideo(UploadedFile $file): array
    {
        if ($this->failVideo) {
            throw new ReviewMediaProcessingException('Video processing is unavailable. Please try again later.');
        }

        if (! $this->videoCompressionEnabled) {
            $path = tempnam(sys_get_temp_dir(), 'review-direct-').'.mp4';
            copy($file->getRealPath(), $path);

            return [
                'type' => 'video',
                'path' => $path,
                'thumbnail_path' => null,
                'mime_type' => 'video/mp4',
                'duration_seconds' => null,
                'file_size_bytes' => filesize($path),
            ];
        }

        return $this->makeMedia('video', 'video/mp4', $this->videoDuration, 'thumbnail');
    }

    public function cleanup(array $processed): void
    {
        foreach ([$processed['path'], $processed['thumbnail_path']] as $path) {
            if (is_string($path) && is_file($path)) {
                unlink($path);
            }
        }
    }

    private function makeMedia(string $type, string $mime, ?int $duration, ?string $thumbnailContent): array
    {
        $path = tempnam(sys_get_temp_dir(), 'review-');
        file_put_contents($path, 'optimized-'.$type);
        $thumbnail = null;

        if ($thumbnailContent !== null) {
            $thumbnail = tempnam(sys_get_temp_dir(), 'review-thumb-');
            file_put_contents($thumbnail, $thumbnailContent);
        }

        return [
            'type' => $type,
            'path' => $path,
            'thumbnail_path' => $thumbnail,
            'mime_type' => $mime,
            'duration_seconds' => $duration,
            'file_size_bytes' => filesize($path),
        ];
    }
}
