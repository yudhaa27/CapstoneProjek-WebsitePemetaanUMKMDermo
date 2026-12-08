<?php

namespace App\Http\Middleware;

use Inertia\Middleware;

class HandleDashboardInertiaRequests extends Middleware
{
    protected $rootView = 'inertia';
}
