<?php

namespace App\Http\Middleware;

use Inertia\Middleware;

class HandlePublicInertiaRequests extends Middleware
{
    protected $rootView = 'public-inertia';
}
