<?php

namespace App\Services;

use App\Models\Umkm;
use App\Models\UmkmPhoto;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class UmkmPhotoManager
{
    public function save(array $input, ?Umkm $existing = null): void
    {
        $legacyUpload = isset($input['photo']);
        $files = $legacyUpload ? [$input['photo']] : ($input['photos'] ?? []);
        $attributes = Arr::except($input, ['photo', 'photos', 'remove_photo_ids', 'primary_photo_id', 'primary_photo_index']);
        $paths = [];
        $obsolete = [];

        try {
            foreach ($files as $file) {
                $name = $file->hashName();
                $expected = 'umkm-images/' . $name;
                $paths[] = $expected;
                if (Storage::disk('public')->putFileAs('umkm-images', $file, $name) !== $expected) {
                    throw new RuntimeException('Umkm photo write failed.');
                }
            }

            $obsolete = DB::transaction(function () use ($existing, $attributes, $input, $paths, $legacyUpload) {
                $business = $existing
                    ? Umkm::query()->lockForUpdate()->findOrFail($existing->getKey())
                    : Umkm::create($attributes);

                return $this->syncGallery($business, $attributes, $input, $paths, $legacyUpload);
            });
        } catch (Throwable $exception) {
            $this->removeUnreferenced($paths);
            if ($exception instanceof ValidationException || $exception instanceof ModelNotFoundException) {
                throw $exception;
            }

            report($exception);
            throw ValidationException::withMessages(['photos' => 'Data dan foto belum tersimpan. Silakan coba kembali.']);
        }

        DB::afterCommit(fn () => $this->removeUnreferenced($obsolete));
    }

    private function syncGallery(Umkm $business, array $attributes, array $input, array $paths, bool $legacyUpload): array
    {
        $photos = $business->photos()->reorder('sort_order')->orderBy('id')->get()->toBase()->keyBy('id');
        $obsolete = [];
        if ($photos->isEmpty() && UmkmPhoto::safePath($business->photo_path)) {
            $legacy = $business->photos()->create(['path' => $business->photo_path, 'is_primary' => true, 'sort_order' => 0]);
            $photos->put($legacy->id, $legacy);
        }

        $removeIds = array_map('intval', $input['remove_photo_ids'] ?? []);
        $primaryId = isset($input['primary_photo_id']) ? (int) $input['primary_photo_id'] : null;
        $primaryIndex = isset($input['primary_photo_index']) ? (int) $input['primary_photo_index'] : null;
        $currentPrimary = $photos->firstWhere('is_primary', true);
        if ($legacyUpload && $currentPrimary) {
            $removeIds[] = $currentPrimary->id;
        }

        if (array_diff($removeIds, $photos->keys()->all()) !== []) {
            throw ValidationException::withMessages(['remove_photo_ids' => 'Foto yang akan dihapus tidak ditemukan pada usaha ini.']);
        }

        $retained = $photos->except($removeIds);
        if ($primaryId !== null && ! $retained->has($primaryId)) {
            throw ValidationException::withMessages(['primary_photo_id' => 'Pilih foto utama yang masih ada pada usaha ini.']);
        }
        if ($primaryIndex !== null && ! array_key_exists($primaryIndex, $paths)) {
            throw ValidationException::withMessages(['primary_photo_index' => 'Foto baru yang dipilih sebagai foto utama tidak ditemukan.']);
        }
        if ($retained->count() + count($paths) > 5) {
            throw ValidationException::withMessages(['photos' => 'Satu usaha dapat menyimpan maksimal 5 foto. Hapus foto lama atau kurangi jumlah unggahan.']);
        }

        foreach ($photos->only($removeIds) as $photo) {
            $obsolete[] = $photo->path;
            $photo->delete();
        }

        $new = [];
        $order = $retained->isEmpty() ? 0 : $retained->max('sort_order') + 1;
        foreach ($paths as $path) {
            $new[] = $business->photos()->create(['path' => $path, 'sort_order' => $order++]);
        }

        $primary = match (true) {
            $primaryId !== null => $retained->get($primaryId),
            $primaryIndex !== null => $new[$primaryIndex],
            $legacyUpload => $new[0],
            $currentPrimary !== null && $retained->has($currentPrimary->id) => $currentPrimary,
            default => $retained->first() ?? ($new[0] ?? null),
        };

        if ($primary && ! $primary->is_primary) {
            $business->photos()->where('is_primary', true)->update(['is_primary' => false]);
            $primary->update(['is_primary' => true]);
        }

        // Keep an unusable legacy pointer available for reconciliation until the owner adds photos.
        $attributes['photo_path'] = $primary?->path ?? ($photos->isEmpty() ? $business->photo_path : null);
        $business->update($attributes);

        return $obsolete;
    }

    public function delete(Umkm $business): void
    {
        $paths = DB::transaction(function () use ($business) {
            $locked = Umkm::query()->lockForUpdate()->findOrFail($business->getKey());
            $paths = $locked->photos()->pluck('path')->push($locked->photo_path)->all();
            $locked->delete();

            return $paths;
        });

        DB::afterCommit(fn () => $this->removeUnreferenced($paths));
    }

    private function removeUnreferenced(array $paths): void
    {
        foreach (array_unique($paths) as $path) {
            if (! UmkmPhoto::managedPath($path)) {
                continue;
            }

            try {
                if (UmkmPhoto::where('path', $path)->exists() || Umkm::where('photo_path', $path)->exists()) {
                    continue;
                }

                $public = Storage::disk('public');
                if ($public->exists($path) && ! $public->delete($path)) {
                    Log::warning('Unable to remove unreferenced UMKM photo.', ['path' => $path]);
                }
            } catch (Throwable $exception) {
                Log::warning('UMKM photo cleanup deferred.', ['path' => $path, 'error' => $exception::class]);
            }
        }
    }
}

