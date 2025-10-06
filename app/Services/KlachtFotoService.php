<?php

namespace App\Services;

use App\Models\Klacht;
use App\Models\KlachtFoto;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class KlachtFotoService
{
    private ImageManager $imageManager;
    
    public function __construct()
    {
        $this->imageManager = new ImageManager(new Driver());
    }

    /**
     * Process and store uploaded photos for a complaint
     */
    public function processUploads(Klacht $klacht, ?array $files): array
    {
        $uploadedFiles = [];
        $errors = [];

        // Check if files array is valid
        if (empty($files) || !is_array($files)) {
            return [
                'files' => $uploadedFiles,
                'errors' => $errors
            ];
        }

        foreach ($files as $file) {
            if (!$file instanceof UploadedFile || !$file->isValid()) {
                continue;
            }

            // Validate the file
            try {
                $validationErrors = FileUploadHelper::validateFile($file);
                if (!empty($validationErrors)) {
                    $errors = array_merge($errors, $validationErrors);
                    continue;
                }
            } catch (\App\Exceptions\FileUploadException $e) {
                $errors[] = $e->getMessage();
                \Log::warning('File validation failed', [
                    'filename' => $file->getClientOriginalName(),
                    'error' => $e->getMessage()
                ]);
                continue;
            } catch (\Exception $e) {
                $errors[] = "Validatiefout voor {$file->getClientOriginalName()}: " . $e->getMessage();
                \Log::error('Unexpected file validation error', [
                    'filename' => $file->getClientOriginalName(),
                    'error' => $e->getMessage()
                ]);
                continue;
            }

            try {
                $uploadedFile = $this->storeFile($klacht, $file);
                if ($uploadedFile) {
                    $uploadedFiles[] = $uploadedFile;
                }
            } catch (\Exception $e) {
                $errors[] = "Fout bij uploaden van {$file->getClientOriginalName()}: " . $e->getMessage();
                \Log::error('File upload error', [
                    'klacht_id' => $klacht->id,
                    'filename' => $file->getClientOriginalName(),
                    'error' => $e->getMessage()
                ]);
            }
        }

        return [
            'files' => $uploadedFiles,
            'errors' => $errors
        ];
    }

    /**
     * Store a single file with processing
     */
    private function storeFile(Klacht $klacht, UploadedFile $file): ?KlachtFoto
    {
        // Generate secure filename and path
        $filename = FileUploadHelper::generateSecureFilename($file);
        $storagePath = FileUploadHelper::getStoragePath($filename);
        
        // Ensure directory exists
        $disk = config('fileupload.disk', 'klacht_fotos');
        FileUploadHelper::ensureDirectoryExists($disk, $storagePath);

        // Store the original image (temporarily disable processing)
        $stored = Storage::disk($disk)->putFileAs(
            dirname($storagePath),
            $file,
            basename($storagePath)
        );
        
        if (!$stored) {
            throw new \Exception('Kon bestand niet opslaan');
        }

        // Create database record
        return KlachtFoto::create([
            'klacht_id' => $klacht->id,
            'bestandsnaam' => $storagePath,
            'originele_naam' => $file->getClientOriginalName(),
        ]);
    }

    /**
     * Process image: resize, optimize, and convert to standard format
     */
    private function processImage(UploadedFile $file): string
    {
        $config = config('fileupload', [
            'max_width' => 1920,
            'max_height' => 1080,
            'jpeg_quality' => 85
        ]);
        
        $image = $this->imageManager->read($file->getPathname());
        
        // Resize if image is too large
        $maxWidth = $config['max_width'] ?? 1920;
        $maxHeight = $config['max_height'] ?? 1080;
        
        if ($image->width() > $maxWidth || $image->height() > $maxHeight) {
            $image->scaleDown(width: $maxWidth, height: $maxHeight);
        }
        
        // Convert to JPEG for consistency and compression
        $quality = $config['jpeg_quality'] ?? 85;
        return $image->toJpeg(quality: $quality);
    }

    /**
     * Delete a photo and its file
     */
    public function deletePhoto(KlachtFoto $foto): bool
    {
        try {
            // Delete file from storage
            if (Storage::disk('klacht_fotos')->exists($foto->bestandsnaam)) {
                Storage::disk('klacht_fotos')->delete($foto->bestandsnaam);
            }
            
            // Delete database record
            return $foto->delete();
        } catch (\Exception $e) {
            \Log::error('Error deleting photo: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete all photos for a complaint
     */
    public function deleteAllPhotos(Klacht $klacht): bool
    {
        try {
            foreach ($klacht->fotos as $foto) {
                $this->deletePhoto($foto);
            }
            return true;
        } catch (\Exception $e) {
            \Log::error('Error deleting all photos for complaint ' . $klacht->id . ': ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get URL for a photo (for display purposes)
     */
    public function getPhotoUrl(KlachtFoto $foto): string
    {
        // For security, we'll serve photos through a controller route
        // rather than direct file access
        return route('klacht.foto', ['foto' => $foto->id]);
    }

    /**
     * Clean up orphaned files (files without database records)
     */
    public function cleanupOrphanedFiles(): int
    {
        $deletedCount = 0;
        $allFiles = Storage::disk('klacht_fotos')->allFiles();
        
        foreach ($allFiles as $filePath) {
            $exists = KlachtFoto::where('bestandsnaam', $filePath)->exists();
            
            if (!$exists) {
                Storage::disk('klacht_fotos')->delete($filePath);
                $deletedCount++;
            }
        }
        
        return $deletedCount;
    }

    /**
     * Get file size in human readable format
     */
    public function getFileSize(KlachtFoto $foto): string
    {
        if (!Storage::disk('klacht_fotos')->exists($foto->bestandsnaam)) {
            return 'Onbekend';
        }
        
        $bytes = Storage::disk('klacht_fotos')->size($foto->bestandsnaam);
        
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }
}