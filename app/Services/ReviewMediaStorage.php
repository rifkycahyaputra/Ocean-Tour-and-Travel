<?php

namespace App\Services;

use App\Contracts\CustomerReviewMediaProcessor;
use App\Exceptions\ReviewMediaProcessingException;
use Aws\Middleware;
use Illuminate\Filesystem\AwsS3V3Adapter;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Psr\Http\Message\RequestInterface;
use Throwable;

class ReviewMediaStorage
{
    /** @var array<int, true> */
    private static array $r2ClientsConfigured = [];

    public function __construct(private CustomerReviewMediaProcessor $processor) {}

    /** @param array<int, UploadedFile> $images
     * @return array<int, array{type: string, path: string, thumbnail_path: ?string, mime_type: string, duration_seconds: ?int, file_size_bytes: int, sort_order: int}>
     */
    public function store(array $images, ?UploadedFile $video): array
    {
        $stored = [];

        try {
            foreach ($images as $image) {
                $stored[] = $this->storeOne($image, false, count($stored));
            }

            if ($video !== null) {
                $stored[] = $this->storeOne($video, true, count($stored));
            }

            return $stored;
        } catch (Throwable $exception) {
            $this->deleteStored($stored);
            throw $exception;
        }
    }

    /** @param array<int, array{path: string, thumbnail_path: ?string}> $stored */
    public function deleteStored(array $stored): void
    {
        $paths = [];
        foreach ($stored as $media) {
            $paths[] = $media['path'];
            if ($media['thumbnail_path'] !== null) {
                $paths[] = $media['thumbnail_path'];
            }
        }

        if ($paths !== []) {
            if (! $this->disk()->delete($paths)) {
                throw new ReviewMediaProcessingException('Stored review media could not be removed. Please retry or contact support.');
            }
        }
    }

    private function storeOne(UploadedFile $file, bool $video, int $sortOrder): array
    {
        $processed = $video ? $this->processor->processVideo($file) : $this->processor->processImage($file);
        $disk = $this->disk();
        $directory = 'customer-reviews/'.now()->format('Y/m');
        $extension = $video ? 'mp4' : 'webp';
        $path = $directory.'/'.Str::uuid().'.'.$extension;
        $thumbnailPath = $video && $processed['thumbnail_path'] !== null
            ? $directory.'/'.Str::uuid().'.jpg'
            : null;

        try {
            if ($video && $processed['duration_seconds'] !== null
                && $processed['duration_seconds'] > (int) config('reviews.max_video_seconds', 30)) {
                throw new ReviewMediaProcessingException('Videos must be 30 seconds or shorter.');
            }

            $this->writeStream($disk, $path, $processed['path']);
            if ($thumbnailPath !== null && $processed['thumbnail_path'] !== null) {
                $this->writeStream($disk, $thumbnailPath, $processed['thumbnail_path']);
            }

            return [
                ...$processed,
                'path' => $path,
                'thumbnail_path' => $thumbnailPath,
                'sort_order' => $sortOrder,
            ];
        } catch (Throwable $exception) {
            if (! $disk->delete(array_filter([$path, $thumbnailPath]))) {
                report(new ReviewMediaProcessingException('Partial review media storage cleanup failed.', previous: $exception));
            }

            throw new ReviewMediaProcessingException('Media could not be saved. Please try again.', previous: $exception);
        } finally {
            $this->processor->cleanup($processed);
        }
    }

    private function writeStream(FilesystemAdapter $disk, string $destination, string $source): void
    {
        $stream = fopen($source, 'rb');
        if ($stream === false) {
            throw new ReviewMediaProcessingException('The optimized media file could not be read.');
        }

        try {
            if (! $disk->writeStream($destination, $stream, ['visibility' => 'public'])) {
                throw new ReviewMediaProcessingException('Media storage is unavailable.');
            }
        } finally {
            fclose($stream);
        }
    }

    private function disk(): FilesystemAdapter
    {
        $diskName = (string) config('reviews.media_disk');
        $disk = Storage::disk($diskName);
        $endpoint = (string) config("filesystems.disks.{$diskName}.endpoint", '');
        $host = strtolower((string) parse_url($endpoint, PHP_URL_HOST));

        if ($disk instanceof AwsS3V3Adapter
            && str_ends_with($host, '.r2.cloudflarestorage.com')) {
            $client = $disk->getClient();
            $clientId = spl_object_id($client);

            if (! isset(self::$r2ClientsConfigured[$clientId])) {
                $client->getHandlerList()->appendBuild(
                    Middleware::mapRequest(static fn (RequestInterface $request): RequestInterface => $request->withoutHeader('x-amz-acl')),
                    'ocean-tour-r2-remove-unsupported-acl',
                );
                self::$r2ClientsConfigured[$clientId] = true;
            }
        }

        return $disk;
    }
}
