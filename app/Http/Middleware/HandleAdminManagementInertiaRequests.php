<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Middleware;

class HandleAdminManagementInertiaRequests extends Middleware
{
    protected $rootView = 'inertia';

    public function handle(Request $request, Closure $next)
    {
        $flag = $request->routeIs('admin.cluster.*') ? 'react_admin_clustering' : 'react_admin_umkm';

        if (! config("frontend.$flag") && $request->isMethodSafe()) {
            $response = $request->header('X-Inertia')
                ? Inertia::location($request->getSchemeAndHttpHost() . $request->getRequestUri())
                : $next($request);
            $response->setVary('X-Inertia', false);

            return $response;
        }

        return parent::handle($request, $next);
    }
}
