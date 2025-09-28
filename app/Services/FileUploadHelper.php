<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileUploadHelper
{
    /**
     * Generate a secure filename for uploaded files
     */
    public static function generateSecureFilename(UploadedFile $file): string
    {
        $extension = $file->getClientOriginalExtension();
        $timestamp = now()->format('Y-m-d_H-i-s');
        $randomString = Str::random(16);
        
        return "{$timestamp}_{$randomString}.{$extension}";
    }

    /**
     * Generate a directory path based on date for organization
     */
    public static function generateDirectoryPath(): string
    {
        return now()->format('Y/m');
    }

    /**
     * Get the full storage path for a file
     */
    public static function getStoragePath(string $filename): string
    {
        $directory = self::generateDirectoryPath();
        return "{$directory}/{$filename}";
    }

    /**
     * Validate file type and size
     */
    public static function validateFile(UploadedFile $file): array
    {
        $errors = [];
        $config = config('fileupload', [
            'max_file_size' => 5120, // 5MB in KB
            'allowed_mime_types' => ['image/jpeg', 'image/jpg', 'image/png'],
            'allowed_extensions' => ['jpg', 'jpeg', 'png']
        ]);
        
        // Check file size
        $maxSizeBytes = ($config['max_file_size'] ?? 5120) * 1024;
        if ($file->getSize() > $maxSizeBytes) {
            $maxSizeMB = round(($config['max_file_size'] ?? 5120) / 1024, 1);
            $errors[] = "Bestand is te groot. Maximum grootte is {$maxSizeMB}MB.";
        }
        
        // Check MIME type (not just extension)
        $allowedMimeTypes = $config['allowed_mime_types'] ?? ['image/jpeg', 'image/jpg', 'image/png'];
        if (!in_array($file->getMimeType(), $allowedMimeTypes)) {
            $allowedTypes = implode(', ', $config['allowed_extensions'] ?? ['jpg', 'jpeg', 'png']);
            $errors[] = "Alleen {$allowedTypes} bestanden zijn toegestaan.";
        }
        
        // Additional security check - verify it's actually an image
        $imageInfo = @getimagesize($file->getPathname());
        if ($imageInfo === false) {
            $errors[] = 'Bestand is geen geldige afbeelding.';
        }
        
        return $errors;
    }

    /**
     * Create directory if it doesn't exist
     */
    public static function ensureDirectoryExists(string $disk, string $path): void
    {
        $directory = dirname($path);
        if (!Storage::disk($disk)->exists($directory)) {
            Storage::disk($disk)->makeDirectory($directory);
        }
    }
}