<?php

return [
    'proxies' => env('APP_ENV') === 'production'
        ? env('TRUSTED_PROXIES', '127.0.0.1,::1')
        : ['127.0.0.1', '::1'],
];
