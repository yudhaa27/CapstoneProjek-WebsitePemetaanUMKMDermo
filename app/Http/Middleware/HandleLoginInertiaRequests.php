<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Middleware;

class HandleLoginInertiaRequests extends Middleware
{
    protected $rootView = 'login-inertia';

    public function handle(Request $request, Closure $next)
    {
        if (! config('frontend.react_auth_login') && $request->isMethodSafe()) {
            if ($request->header('X-Inertia')) {
                $request->session()->reflash();
                $response = Inertia::location($request->getSchemeAndHttpHost() . $request->getRequestUri());
            } else {
                $response = $next($request);
            }

            $response->setVary('X-Inertia', false);

            return $response;
        }

        return parent::handle($request, $next);
    }
}
