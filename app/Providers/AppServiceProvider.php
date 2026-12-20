<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use RuntimeException;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (! $this->app->environment('production')) {
            return;
        }

        $origin = config('app.url');
        $assetOrigin = config('app.asset_url') ?? $origin;
        foreach ([$origin, $assetOrigin] as $url) {
            $parts = is_string($url) ? parse_url($url) : false;
            if (! $parts || ($parts['scheme'] ?? null) !== 'https' || empty($parts['host'])
                || array_intersect(['user', 'pass', 'query', 'fragment'], array_keys($parts))) {
                throw new RuntimeException('APP_URL and ASSET_URL must use HTTPS in production without credentials, query, or fragment.');
            }
        }

        URL::useOrigin($origin);
        URL::useAssetOrigin($assetOrigin);
        URL::forceHttps();
    }
}
