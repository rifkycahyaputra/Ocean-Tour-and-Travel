<?php

namespace App\Contracts;

use Illuminate\Http\UploadedFile;

interface CustomerReviewMediaProcessor
{
    public function supportsVideoCompression(): bool;

    public function isValidDirectMp4(UploadedFile $file): bool;

    /** @return array{type: string, path: string, thumbnail_path: ?string, mime_type: string, duration_seconds: ?int, file_size_bytes: int} */
    public function processImage(UploadedFile $file): array;

    /** @return array{type: string, path: string, thumbnail_path: ?string, mime_type: string, duration_seconds: ?int, file_size_bytes: int} */
    public function processVideo(UploadedFile $file): array;

    /** @param array{path: string, thumbnail_path: ?string} $processed */
    public function cleanup(array $processed): void;
}
