<?php

return [
    'provider' => env('UMKM_PHOTO_PROVIDER', env('APP_ENV') === 'production' ? null : 'local'),
    'cloud' => [
        'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
        'api_key' => env('CLOUDINARY_API_KEY'),
        'api_secret' => env('CLOUDINARY_API_SECRET'),
    ],
    'timeout' => env('CLOUDINARY_TIMEOUT', 30),
];
