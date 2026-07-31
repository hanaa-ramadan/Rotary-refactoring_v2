<?php

return [
    'app_id' => env('NATIVEPHP_APP_ID', 'com.rotary.dental'),
    'name' => env('APP_NAME', 'Rotary Dental'),
    'version' => env('NATIVEPHP_APP_VERSION', '1.0.0'),
    'author' => env('NATIVEPHP_AUTHOR', 'Rotary Clinic'),
    'description' => 'Offline-first dental practice management desktop application.',
    'window' => [
        'title' => env('APP_NAME', 'Rotary Dental'),
        'width' => 1280,
        'height' => 800,
        'min_width' => 1024,
        'min_height' => 768,
        'resizable' => true,
    ],
    'php' => [
        'memory_limit' => '512M',
        'upload_max_filesize' => '64M',
        'post_max_size' => '72M',
        'max_execution_time' => 120,
    ],
    'storage' => [
        'database' => 'database.sqlite',
        'xray_directory' => 'xrays',
        'export_directory' => 'exports',
    ],
];