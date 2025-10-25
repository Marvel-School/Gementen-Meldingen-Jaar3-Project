<?php

return [
    /*
    |--------------------------------------------------------------------------
    | File Upload Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for complaint photo uploads.
    | This file references values from config/complaints.php to maintain
    | a single source of truth for upload settings.
    |
    */

    // Reference values from complaints config to avoid duplication
    'max_file_size' => config('complaints.max_photo_size', env('MAX_FILE_SIZE', 5120)), // KB
    'max_files_per_complaint' => config('complaints.max_photos', env('MAX_FILES_PER_COMPLAINT', 3)),
    'allowed_mime_types' => config('complaints.allowed_mime_types', [
        'image/jpeg',
        'image/jpg', 
        'image/png'
    ]),
    'allowed_extensions' => config('complaints.allowed_extensions', explode(',', env('ALLOWED_FILE_TYPES', 'jpg,jpeg,png'))),
    
    // Image processing settings (reference complaints config)
    'max_width' => config('complaints.image.max_width', 1920),
    'max_height' => config('complaints.image.max_height', 1080),
    'jpeg_quality' => config('complaints.image.jpeg_quality', 85),
    
    // Storage settings (unique to this config)
    'disk' => env('FILE_UPLOAD_DISK', 'klacht_fotos'),
    'cleanup_orphaned_files' => env('CLEANUP_ORPHANED_FILES', true),
];
