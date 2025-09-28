<?php

return [
    /*
    |--------------------------------------------------------------------------
    | File Upload Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for complaint photo uploads
    |
    */

    'max_file_size' => env('MAX_FILE_SIZE', 5120), // KB
    'max_files_per_complaint' => env('MAX_FILES_PER_COMPLAINT', 3),
    'allowed_mime_types' => [
        'image/jpeg',
        'image/jpg', 
        'image/png'
    ],
    'allowed_extensions' => explode(',', env('ALLOWED_FILE_TYPES', 'jpg,jpeg,png')),
    
    // Image processing settings
    'max_width' => 1920,
    'max_height' => 1080,
    'jpeg_quality' => 85,
    
    // Storage settings
    'disk' => 'klacht_fotos',
    'cleanup_orphaned_files' => true,
];