<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Middleware;

class HandlePublicInertiaRequests extends Middleware
{
    protected $rootView = 'public-inertia';

    public function handle(Request $request, Closure $next)
    {
        $flag = match ($request->route()->getName()) {
            'public.home' => 'react_public_home',
            'public.map' => 'react_public_map',
            default => 'react_public_catalog',
        };

        if (! config("frontend.$flag")) {
            $response = $request->header('X-Inertia')
                ? Inertia::location($request->fullUrl())
                : $next($request);
            $response->setVary('X-Inertia', false);

            return $response;
        }

        return parent::handle($request, $next);
    }
}
