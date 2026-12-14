<?php

use App\Services\LegacyUmkmPhotoBackfill;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('umkm_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('umkm_id')->constrained('umkms')->cascadeOnDelete();
            $table->string('path');
            $table->boolean('is_primary')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->unique(['umkm_id', 'path']);
            $table->index(['umkm_id', 'sort_order', 'id']);
            $table->index('path');
        });

        // Both supported drivers (PostgreSQL and SQLite) support partial indexes.
        DB::statement('CREATE UNIQUE INDEX umkm_photos_one_primary ON umkm_photos (umkm_id) WHERE is_primary');
        app(LegacyUmkmPhotoBackfill::class)->run();
    }

    public function down(): void
    {
        Schema::dropIfExists('umkm_photos');
    }
};

