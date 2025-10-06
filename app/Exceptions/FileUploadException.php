<?php

namespace App\Exceptions;

use Exception;

class FileUploadException extends Exception
{
    public static function invalidFileType(string $filename, array $allowedTypes): self
    {
        $types = implode(', ', $allowedTypes);
        return new self("File '{$filename}' has invalid type. Allowed types: {$types}");
    }

    public static function fileTooLarge(string $filename, int $maxSize): self
    {
        $maxSizeMB = round($maxSize / 1024, 1);
        return new self("File '{$filename}' exceeds maximum size of {$maxSizeMB}MB");
    }

    public static function storageError(string $filename): self
    {
        return new self("Failed to store file: {$filename}");
    }

    public static function notAnImage(string $filename): self
    {
        return new self("File '{$filename}' is not a valid image");
    }
}
