<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Umkm extends Model
{
    use HasFactory;

    // K-Modes Clustering Categorical Options
    public const PRODUCT_TYPES = [
        'makanan' => 'Makanan',
        'minuman' => 'Minuman',
        'kerajinan' => 'Kerajinan',
        'pakaian' => 'Pakaian',
        'pertanian' => 'Pertanian',
        'lainnya' => 'Lainnya',
    ];

    public const MARKET_REACHES = [
        'lokal' => 'Lokal',
        'regional' => 'Regional',
        'nasional' => 'Nasional',
        'internasional' => 'Internasional',
    ];

    public const SERVICE_TYPES = [
        'offline' => 'Offline',
        'online' => 'Online',
        'offline_dan_online' => 'Offline dan Online',
    ];

    public const LEGALITY_STATUSES = [
        'memiliki_legalitas' => 'Memiliki Legalitas',
        'belum_memiliki_legalitas' => 'Belum Memiliki Legalitas',
    ];

    public const OWNERSHIP_STATUSES = [
        'milik_sendiri' => 'Milik Sendiri',
        'sewa' => 'Sewa',
        'lainnya' => 'Lainnya',
    ];

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'address',
        'latitude',
        'longitude',
        'business_scale',
        'sales_channel',
        'product_type',
        'market_reach',
        'service_type',
        'business_legality',
        'ownership_status',
        'public_phone',
        'photo_path',
        'status',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(BusinessCategory::class, 'category_id');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(UmkmPhoto::class)->orderByDesc('is_primary')->orderBy('sort_order')->orderBy('id');
    }

    public function primaryPhoto(): HasOne
    {
        return $this->hasOne(UmkmPhoto::class)->where('is_primary', true);
    }

    public function primaryPhotoUrl(): ?string
    {
        $primary = $this->relationLoaded('photos')
            ? $this->photos->firstWhere('is_primary', true)
            : $this->primaryPhoto;

        return $primary?->url() ?? UmkmPhoto::publicUrl($this->photo_path);
    }

    public function clusterAssignments(): HasMany
    {
        return $this->hasMany(ClusterAssignment::class, 'umkm_id');
    }

    /**
     * Get the latest cluster assignment for this UMKM.
     */
    public function latestClusterAssignment(): HasOne
    {
        return $this->hasOne(ClusterAssignment::class, 'umkm_id')->latestOfMany();
    }

    // Accessors for human-readable labels
    public function getProductTypeLabelAttribute(): ?string
    {
        return self::PRODUCT_TYPES[$this->product_type] ?? $this->product_type;
    }

    public function getMarketReachLabelAttribute(): ?string
    {
        return self::MARKET_REACHES[$this->market_reach] ?? $this->market_reach;
    }

    public function getServiceTypeLabelAttribute(): ?string
    {
        return self::SERVICE_TYPES[$this->service_type] ?? $this->service_type;
    }

    public function getBusinessLegalityLabelAttribute(): ?string
    {
        return self::LEGALITY_STATUSES[$this->business_legality] ?? $this->business_legality;
    }

    public function getOwnershipStatusLabelAttribute(): ?string
    {
        return self::OWNERSHIP_STATUSES[$this->ownership_status] ?? $this->ownership_status;
    }

    /**
     * Cek apakah seluruh 5 atribut clustering sudah lengkap terisi.
     */
    public function hasCompleteClusteringAttributes(): bool
    {
        return !empty($this->product_type)
            && !empty($this->market_reach)
            && !empty($this->service_type)
            && !empty($this->business_legality)
            && !empty($this->ownership_status);
    }

    /**
     * Scope data UMKM yang siap dikelompokkan dengan K-Modes (semua 5 atribut tidak kosong).
     */
    public function scopeReadyForClustering($query)
    {
        return $query->whereNotNull('product_type')
            ->whereNotNull('market_reach')
            ->whereNotNull('service_type')
            ->whereNotNull('business_legality')
            ->whereNotNull('ownership_status')
            ->where('product_type', '!=', '')
            ->where('market_reach', '!=', '')
            ->where('service_type', '!=', '')
            ->where('business_legality', '!=', '')
            ->where('ownership_status', '!=', '');
    }
}
