<?php

namespace App\Services\Contracts;

use App\Models\Klacht;
use App\Models\KlachtFoto;

interface KlachtFotoServiceInterface
{
    /**
     * Process and store uploaded photos for a complaint
     */
    public function processUploads(Klacht $klacht, ?array $files): array;

    /**
     * Delete a photo and its file
     */
    public function deletePhoto(KlachtFoto $foto): bool;

    /**
     * Delete all photos for a complaint
     */
    public function deleteAllPhotos(Klacht $klacht): int;

    /**
     * Clean up orphaned files (files without database records)
     */
    public function cleanupOrphanedFiles(): int;

    /**
     * Get file size in human readable format
     */
    public function getFileSize(KlachtFoto $foto): string;

    /**
     * Get URL for a photo (for display purposes)
     */
    public function getPhotoUrl(KlachtFoto $foto): string;
}
