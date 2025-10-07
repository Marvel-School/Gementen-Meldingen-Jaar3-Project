<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Contracts\Filesystem\Factory as FilesystemFactory;
use Illuminate\Support\Str;

class FileUploadHelper
{
    public function __construct(
        private readonly FilesystemFactory $storage
    ) {}

    /**
     * Generate a secure filename for uploaded files
     */
    public function generateSecureFilename(UploadedFile $file): string
    {
        $extension = $file->getClientOriginalExtension();
        $timestamp = now()->format('Y-m-d_H-i-s');
        $randomString = Str::random(16);
        
        return "{$timestamp}_{$randomString}.{$extension}";
    }

    /**
     * Generate a directory path based on date for organization
     */
    public function generateDirectoryPath(): string
    {
        return now()->format('Y/m');
    }

    /**
     * Get the full storage path for a file
     */
    public function getStoragePath(string $filename): string
    {
        $directory = $this->generateDirectoryPath();
        return "{$directory}/{$filename}";
    }

    /**
     * Validate file type and size
     */
    public function validateFile(UploadedFile $file): array
    {
        $errors = [];
        $config = config('fileupload', [
            'max_file_size' => 5120,
            'allowed_mime_types' => ['image/jpeg', 'image/jpg', 'image/png'],
            'allowed_extensions' => ['jpg', 'jpeg', 'png']
        ]);
        
        // Check file size
        $maxSizeBytes = ($config['max_file_size'] ?? 5120) * 1024;
        if ($file->getSize() > $maxSizeBytes) {
            $maxSizeMB = round(($config['max_file_size'] ?? 5120) / 1024, 1);
            $errors[] = "Bestand is te groot. Maximum grootte is {$maxSizeMB}MB.";
        }
        
        // Check MIME type
        $allowedMimeTypes = $config['allowed_mime_types'] ?? ['image/jpeg', 'image/jpg', 'image/png'];
        if (!in_array($file->getMimeType(), $allowedMimeTypes)) {
            $allowedTypes = implode(', ', $config['allowed_extensions'] ?? ['jpg', 'jpeg', 'png']);
            $errors[] = "Alleen {$allowedTypes} bestanden zijn toegestaan.";
        }
        
        // Verify it's actually an image
        $imageInfo = @getimagesize($file->getPathname());
        if ($imageInfo === false) {
            $errors[] = 'Bestand is geen geldige afbeelding.';
        }
        
        return $errors;
    }

    /**
     * Create directory if it doesn't exist
     */
    public function ensureDirectoryExists(string $disk, string $path): void
    {
        $directory = dirname($path);
        if (!$this->storage->disk($disk)->exists($directory)) {
            $this->storage->disk($disk)->makeDirectory($directory);
        }
    }

    /**
     * Format file size in human readable format
     */
    public function formatFileSize(int $bytes): string
    {
        return match(true) {
            $bytes >= 1048576 => number_format($bytes / 1048576, 2) . ' MB',
            $bytes >= 1024 => number_format($bytes / 1024, 2) . ' KB',
            default => $bytes . ' bytes'
        };
    }
}