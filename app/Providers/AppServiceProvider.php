<?php

namespace App\Providers;

use App\Services\Photos\CloudinaryPhotoStorage;
use App\Services\Photos\LocalPhotoStorage;
use App\Services\Photos\PhotoStorage;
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
        $this->app->bind(CloudinaryPhotoStorage::class, fn () => CloudinaryPhotoStorage::configured());
        $this->app->bind(PhotoStorage::class, fn ($app) => match (config('umkm_photos.provider')) {
            'local' => $app->make(LocalPhotoStorage::class),
            'cloudinary' => $app->make(CloudinaryPhotoStorage::class),
            default => throw new RuntimeException('Tentukan UMKM_PHOTO_PROVIDER yang valid.'),
        });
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
