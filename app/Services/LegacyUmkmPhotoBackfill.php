<?php

namespace App\Services;

use App\Models\UmkmPhoto;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LegacyUmkmPhotoBackfill
{
    public function run(): void
    {
        DB::table('umkms')->select('id')->whereNotNull('photo_path')->chunkById(200, function ($businesses) {
            foreach ($businesses as $business) {
                DB::transaction(function () use ($business) {
                    $current = DB::table('umkms')->lockForUpdate()->find($business->id);
                    if (! UmkmPhoto::safePath($current?->photo_path)
                        || DB::table('umkm_photos')->where('umkm_id', $business->id)->exists()) {
                        return;
                    }

                    DB::table('umkm_photos')->insert([
                        'umkm_id' => $business->id,
                        'path' => $current->photo_path,
                        'is_primary' => true,
                        'sort_order' => 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                });
            }
        });
    }

    public function audit(): iterable
    {
        $public = Storage::disk('public');
        $shared = DB::table('umkms')->whereNotNull('photo_path')->where('photo_path', '<>', '')
            ->groupBy('photo_path')->havingRaw('COUNT(*) > 1')->pluck('photo_path')->flip();

        foreach (DB::table('umkms')->select('id', 'photo_path')->lazyById() as $business) {
            $path = $business->photo_path;
            $issues = [];
            if ($path === null || trim($path) === '') {
                $issues[] = 'kosong';
            } elseif (! UmkmPhoto::safePath($path)) {
                $issues[] = 'path tidak aman';
            } else {
                if (! UmkmPhoto::managedPath($path)) {
                    $issues[] = 'di luar umkm-images/';
                }
                if (! $public->exists($path)) {
                    $issues[] = 'file hilang';
                }
                if ($shared->has($path)) {
                    $issues[] = 'path dipakai bersama';
                }
            }

            if ($issues !== []) {
                yield [$business->id, implode(', ', $issues)];
            }
        }
    }
}

