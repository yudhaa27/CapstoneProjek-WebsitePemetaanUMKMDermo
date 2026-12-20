<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UmkmPhoto extends Model
{
    protected $fillable = ['path', 'storage_provider', 'public_id', 'secure_url', 'is_primary', 'sort_order'];

    protected $casts = ['is_primary' => 'boolean', 'sort_order' => 'integer'];

    public function umkm(): BelongsTo
    {
        return $this->belongsTo(Umkm::class);
    }

    public static function safePath(?string $path): bool
    {
        return $path !== null
            && preg_match('~\A[\pL\pN_. -]+(?:/[\pL\pN_. -]+)*\z~u', $path) === 1
            && preg_match('~[. ](?:/|$)~u', $path) === 0;
    }

    public static function managedPath(?string $path): bool
    {
        return self::safePath($path) && str_starts_with($path, 'umkm-images/');
    }

    public static function publicUrl(?string $path): ?string
    {
        return self::safePath($path) ? asset('storage/' . $path) : null;
    }

    public function url(): ?string
    {
        if ($this->storage_provider === 'cloudinary') {
            $url = $this->secure_url;

            return is_string($url) && str_starts_with($url, 'https://res.cloudinary.com/')
                && filter_var($url, FILTER_VALIDATE_URL) ? $url : null;
        }

        return self::publicUrl($this->path);
    }
}

