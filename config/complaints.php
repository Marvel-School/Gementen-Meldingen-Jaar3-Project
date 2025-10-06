<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Complaint Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration options for the complaint system including file uploads,
    | categories, and other complaint-related settings.
    |
    */

    /**
     * Maximum number of photos per complaint
     */
    'max_photos' => env('COMPLAINT_MAX_PHOTOS', 3),

    /**
     * Maximum photo file size in kilobytes (5MB default)
     */
    'max_photo_size' => env('COMPLAINT_MAX_PHOTO_SIZE', 5120),

    /**
     * Allowed photo MIME types
     */
    'allowed_mime_types' => [
        'image/jpeg',
        'image/jpg',
        'image/png',
    ],

    /**
     * Allowed photo file extensions
     */
    'allowed_extensions' => [
        'jpg',
        'jpeg',
        'png',
    ],

    /**
     * Available complaint categories
     */
    'categories' => [
        'straatverlichting' => 'Straatverlichting',
        'zwerfvuil' => 'Zwerfvuil',
        'groenvoorziening' => 'Groenvoorziening',
        'wegdek' => 'Wegdek',
        'overig' => 'Overig',
    ],

    /**
     * Available complaint statuses (use KlachtStatus enum instead)
     */
    'statuses' => \App\Enums\KlachtStatus::options(),

    /**
     * Image processing settings
     */
    'image' => [
        'max_width' => env('COMPLAINT_IMAGE_MAX_WIDTH', 1920),
        'max_height' => env('COMPLAINT_IMAGE_MAX_HEIGHT', 1080),
        'jpeg_quality' => env('COMPLAINT_IMAGE_QUALITY', 85),
    ],

    /**
     * Archive settings
     */
    'archive' => [
        'after_days' => env('COMPLAINT_ARCHIVE_AFTER_DAYS', 180), // 6 months
    ],

    /**
     * Privacy settings
     */
    'privacy' => [
        'hash_ip_after_days' => env('COMPLAINT_HASH_IP_AFTER_DAYS', 30),
    ],

];
