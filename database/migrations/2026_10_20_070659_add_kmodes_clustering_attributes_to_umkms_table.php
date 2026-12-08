<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('umkms', function (Blueprint $table) {
            $table->string('product_type')->nullable()->after('business_scale')->comment('Jenis Produk untuk K-Modes: makanan, minuman, kerajinan, pakaian, pertanian, lainnya');
            $table->string('market_reach')->nullable()->after('product_type')->comment('Jangkauan Pemasaran: lokal, regional, nasional, internasional');
            $table->string('service_type')->nullable()->after('market_reach')->comment('Jenis Pelayanan: offline, online, offline_dan_online');
            $table->string('business_legality')->nullable()->after('service_type')->comment('Legalitas Usaha: memiliki_legalitas, belum_memiliki_legalitas');
            $table->string('ownership_status')->nullable()->after('business_legality')->comment('Status Kepemilikan: milik_sendiri, sewa, lainnya');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('umkms', function (Blueprint $table) {
            $table->dropColumn([
                'product_type',
                'market_reach',
                'service_type',
                'business_legality',
                'ownership_status',
            ]);
        });
    }
};
