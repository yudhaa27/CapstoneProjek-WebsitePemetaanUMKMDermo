<?php

namespace App\Http\Middleware;

use Inertia\Middleware;

class HandleLoginInertiaRequests extends Middleware
{
    protected $rootView = 'login-inertia';
}
