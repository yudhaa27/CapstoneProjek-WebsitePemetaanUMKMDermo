<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->changePath(true);
        Schema::table('umkm_photos', function (Blueprint $table) {
            $table->string('storage_provider', 20)->default('local');
            $table->string('public_id')->nullable()->unique();
            $table->text('secure_url')->nullable();
        });

        $rule = "(storage_provider = 'local' AND path IS NOT NULL AND trim(path) <> ''
            AND public_id IS NULL AND secure_url IS NULL)
            OR (storage_provider = 'cloudinary' AND path IS NULL
            AND public_id IS NOT NULL AND trim(public_id) <> ''
            AND secure_url IS NOT NULL AND secure_url LIKE 'https://res.cloudinary.com/%/image/upload/%')";

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE umkm_photos ADD CONSTRAINT photo_provider_valid CHECK ($rule)");
        } else {
            $rule = preg_replace('/\b(storage_provider|path|public_id|secure_url)\b/', 'NEW.$1', $rule);
            foreach (['INSERT', 'UPDATE'] as $event) {
                DB::statement("CREATE TRIGGER photo_provider_$event BEFORE $event ON umkm_photos
                    WHEN NOT ($rule) BEGIN SELECT RAISE(ABORT, 'Invalid photo metadata'); END");
            }
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('LOCK TABLE umkm_photos IN ACCESS EXCLUSIVE MODE');
        }
        if (DB::table('umkm_photos')->where('storage_provider', '<>', 'local')
            ->orWhereNull('path')->orWhereNotNull('public_id')->orWhereNotNull('secure_url')->exists()) {
            throw new RuntimeException('Restore Cloudinary photos to local storage before rollback.');
        }

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE umkm_photos DROP CONSTRAINT photo_provider_valid');
        } else {
            DB::statement('DROP TRIGGER photo_provider_INSERT');
            DB::statement('DROP TRIGGER photo_provider_UPDATE');
        }
        Schema::table('umkm_photos', function (Blueprint $table) {
            $table->dropUnique(['public_id']);
            $table->dropColumn(['storage_provider', 'public_id', 'secure_url']);
        });
        $this->changePath(false);
    }

    private function changePath(bool $nullable): void
    {
        // SQLite rebuilds the table on change() and loses partial index predicates.
        $sqlite = DB::getDriverName() === 'sqlite';
        if ($sqlite) {
            DB::statement('DROP INDEX umkm_photos_one_primary');
        }
        Schema::table('umkm_photos', function (Blueprint $table) use ($nullable) {
            $table->string('path')->nullable($nullable)->change();
        });
        if ($sqlite) {
            DB::statement('CREATE UNIQUE INDEX umkm_photos_one_primary ON umkm_photos (umkm_id) WHERE is_primary');
        }
    }
};
