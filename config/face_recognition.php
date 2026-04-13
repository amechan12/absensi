<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Face Recognition API Configuration
    |--------------------------------------------------------------------------
    |
    | URL dan konfigurasi untuk Python Face Recognition Service
    |
    */

    'api_url' => env('FACE_RECOGNITION_API_URL', 'http://localhost:5000'),
    
    'timeout' => env('FACE_RECOGNITION_TIMEOUT', 30),
    
    'confidence_threshold' => env('FACE_RECOGNITION_THRESHOLD', 0.6),
    
    /*
    |--------------------------------------------------------------------------
    | Storage Configuration
    |--------------------------------------------------------------------------
    */
    
    'storage' => [
        'face_images_path' => 'face_images',
        'temp_path' => 'temp',
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Face Detection Settings
    |--------------------------------------------------------------------------
    */
    
    'detection' => [
        'max_faces_allowed' => 1, // Hanya boleh 1 wajah saat registrasi/absensi
        'min_face_size' => 80, // Minimum ukuran wajah dalam pixel
    ],
];