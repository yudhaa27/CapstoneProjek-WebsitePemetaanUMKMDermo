<?php

namespace App\Console\Commands;

use App\Models\Umkm;
use App\Models\UmkmPhoto;
use App\Services\Photos\CloudinaryPhotoStorage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class MigrateUmkmPhotosToCloudinary extends Command
{
    protected $signature = 'umkm:photos-migrate-cloudinary {--execute : Upload and update photo metadata}';

    protected $description = 'Check or migrate existing local UMKM photos to Cloudinary';

    public function handle(): int
    {
        $execute = (bool) $this->option('execute');
        $this->info($execute ? 'Mode eksekusi.' : 'Mode dry-run.');
        $failed = 0;
        $processed = 0;

        // A legacy-only pointer needs a gallery row before it can be migrated safely.
        $legacyOnly = Umkm::whereNotNull('photo_path')->where('photo_path', '<>', '')->doesntHave('photos')->pluck('id');
        foreach ($legacyOnly as $id) {
            $this->warn("UMKM $id hanya memiliki photo_path. Rekonsiliasi galeri dahulu.");
            $failed++;
        }

        foreach (UmkmPhoto::where('storage_provider', 'local')->lazyById() as $candidate) {
            try {
                if ($execute) {
                    $migrated = DB::transaction(function () use ($candidate) {
                        $business = Umkm::lockForUpdate()->find($candidate->umkm_id);
                        $photo = UmkmPhoto::lockForUpdate()->find($candidate->id);
                        if (! $business || ! $photo || $photo->storage_provider !== 'local') {
                            return false;
                        }

                        [$file, $hash] = $this->validateLocal($business, $photo);
                        $this->migrate($business, $photo, $file, $hash);

                        return true;
                    });
                    if (! $migrated) {
                        continue;
                    }
                } else {
                    $this->validateLocal($candidate->umkm, $candidate);
                }
                $processed++;
                $this->line("Foto {$candidate->id} ".($execute ? 'berhasil dimigrasi.' : 'siap dimigrasi.'));
            } catch (Throwable $error) {
                $failed++;
                $reason = in_array($error->getMessage(), [
                    'Metadata lokal tidak konsisten.', 'File lokal hilang atau berada di luar storage.',
                    'Format gambar tidak valid.', 'APP_KEY belum dikonfigurasi.',
                ], true) ? $error->getMessage() : 'Periksa log dan jurnal sebelum retry.';
                Log::warning('UMKM photo migration failed.', ['photo_id' => $candidate->id, 'error' => $error::class]);
                $this->error("Foto {$candidate->id} gagal. $reason");
            }
        }

        $this->info("Diproses $processed, gagal $failed.");

        return $failed ? self::FAILURE : self::SUCCESS;
    }

    private function validateLocal(Umkm $business, UmkmPhoto $photo): array
    {
        $primary = $photo->is_primary ? $photo : $business->primaryPhoto()->first();
        if (! UmkmPhoto::safePath($photo->path) || $photo->public_id !== null || $photo->secure_url !== null
            || ! $primary || $business->photo_path !== $primary->path) {
            throw new RuntimeException('Metadata lokal tidak konsisten.');
        }

        $disk = Storage::disk('public');
        $root = realpath($disk->path(''));
        $file = realpath($disk->path($photo->path));
        if ($root === false || $file === false || ! str_starts_with($file, rtrim($root, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR)
            || ! is_file($file) || ! is_readable($file)) {
            throw new RuntimeException('File lokal hilang atau berada di luar storage.');
        }

        $image = @getimagesize($file);
        if (! in_array($image[2] ?? null, [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
            throw new RuntimeException('Format gambar tidak valid.');
        }

        $hash = hash_file('sha256', $file);
        if ($hash === false) {
            throw new RuntimeException('File lokal hilang atau berada di luar storage.');
        }

        return [$file, $hash];
    }

    private function migrate(Umkm $business, UmkmPhoto $photo, string $file, string $hash): void
    {
        $key = config('app.key');
        if (! is_string($key) || $key === '') {
            throw new RuntimeException('APP_KEY belum dikonfigurasi.');
        }
        $identity = json_encode([$business->id, $photo->id, $photo->path, $hash], JSON_THROW_ON_ERROR);
        $id = 'dermora/umkm/migrated/'.hash_hmac('sha256', 'id:'.$identity, $key);
        $owner = hash_hmac('sha256', 'ownership:'.$identity, $key);
        $journal = storage_path('app/private/cloudinary-photo-migration.jsonl');
        File::ensureDirectoryExists(dirname($journal));
        $entry = json_encode([
            'umkm_id' => $business->id, 'photo_id' => $photo->id, 'path' => $photo->path,
            'sha256' => $hash, 'public_id' => $id, 'is_primary' => $photo->is_primary,
            'legacy_photo_path' => $business->photo_path,
        ], JSON_THROW_ON_ERROR).PHP_EOL;
        if (file_put_contents($journal, $entry, FILE_APPEND | LOCK_EX) !== strlen($entry)) {
            throw new RuntimeException('Jurnal migrasi tidak dapat ditulis.');
        }

        $metadata = app(CloudinaryPhotoStorage::class)->migrateLocalFile($file, $id, $owner);
        if (hash_file('sha256', $file) !== $hash || ! $photo->update($metadata)
            || ($photo->is_primary && ! $business->update(['photo_path' => null]))) {
            throw new RuntimeException('File berubah atau metadata gagal disimpan.');
        }
    }
}
