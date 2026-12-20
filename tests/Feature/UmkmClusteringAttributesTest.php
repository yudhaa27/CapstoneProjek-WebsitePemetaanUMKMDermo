<?php

namespace Tests\Feature;

use App\Models\BusinessCategory;
use App\Models\ClusterRun;
use App\Models\Umkm;
use App\Models\User;
use App\Services\KModesService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UmkmClusteringAttributesTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected BusinessCategory $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'email' => 'admin@dermo.test',
            'name' => 'Admin Dermo',
            'password' => bcrypt('password'),
        ]);

        $this->category = BusinessCategory::create([
            'name' => 'Kuliner',
            'slug' => 'kuliner',
        ]);
    }

    /**
     * Test 1: Halaman Create UMKM memuat 5 atribut clustering K-Modes
     */
    public function test_create_form_displays_kmodes_categorical_attributes(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.umkm.create'));

        $response->assertOk()->assertInertia(fn ($page) => $page->component('Admin/Umkm/Form')
            ->has('options.product_type')
            ->has('options.market_reach')
            ->has('options.service_type')
            ->has('options.business_legality')
            ->has('options.ownership_status'));
    }

    /**
     * Test 2: Validasi gagal jika atribut wajib clustering belum diisi
     */
    public function test_validation_fails_when_clustering_attributes_are_missing(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.umkm.store'), [
            'name' => 'UMKM Tanpa Atribut',
            'category_id' => $this->category->id,
            'address' => 'Jl. Dermo RT 01 RW 01',
            'business_scale' => 'mikro',
            'sales_channel' => 'offline',
            'status' => 'published',
            // product_type, market_reach, service_type, business_legality, ownership_status sengaja dikosongkan
        ]);

        $response->assertSessionHasErrors([
            'product_type',
            'market_reach',
            'service_type',
            'business_legality',
            'ownership_status',
        ]);
    }

    /**
     * Test 3: Tambah UMKM baru dengan kelima atribut clustering berhasil disimpan ke database
     */
    public function test_store_umkm_with_all_clustering_attributes_succeeds(): void
    {
        $payload = [
            'name' => 'Batik Tulis Sekar Dermo',
            'category_id' => $this->category->id,
            'description' => 'Batik motif khas Dermo dengan pewarna alami',
            'address' => 'Jl. Sekar Dermo No. 10',
            'latitude' => -7.804100,
            'longitude' => 111.985200,
            'business_scale' => 'kecil',
            'sales_channel' => 'gabungan',
            'product_type' => 'pakaian',
            'market_reach' => 'nasional',
            'service_type' => 'offline_dan_online',
            'business_legality' => 'memiliki_legalitas',
            'ownership_status' => 'milik_sendiri',
            'public_phone' => '081234567899',
            'status' => 'published',
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.umkm.store'), $payload);

        $response->assertRedirect(route('admin.umkm.index'));
        $this->assertDatabaseHas('umkms', [
            'name' => 'Batik Tulis Sekar Dermo',
            'product_type' => 'pakaian',
            'market_reach' => 'nasional',
            'service_type' => 'offline_dan_online',
            'business_legality' => 'memiliki_legalitas',
            'ownership_status' => 'milik_sendiri',
        ]);
    }

    /**
     * Test 4: Halaman Edit dan Update data atribut clustering
     */
    public function test_edit_and_update_umkm_clustering_attributes(): void
    {
        $umkm = Umkm::where('name', 'Batik Tulis Sekar Dermo')->first() ?? Umkm::create([
            'name' => 'Batik Tulis Sekar Dermo',
            'slug' => 'batik-tulis-sekar-dermo',
            'category_id' => $this->category->id,
            'address' => 'Jl. Sekar Dermo No. 10',
            'business_scale' => 'kecil',
            'sales_channel' => 'gabungan',
            'product_type' => 'pakaian',
            'market_reach' => 'nasional',
            'service_type' => 'offline_dan_online',
            'business_legality' => 'memiliki_legalitas',
            'ownership_status' => 'milik_sendiri',
            'status' => 'published',
        ]);

        $editResponse = $this->actingAs($this->admin)->get(route('admin.umkm.edit', $umkm->id));
        $editResponse->assertOk()->assertInertia(fn ($page) => $page->component('Admin/Umkm/Form')
            ->where('values.product_type', 'pakaian'));

        // Update attributes: perluas jangkauan ke internasional
        $updateResponse = $this->actingAs($this->admin)->put(route('admin.umkm.update', $umkm->id), [
            'name' => 'Batik Tulis Sekar Dermo Ekspor',
            'category_id' => $this->category->id,
            'address' => 'Jl. Sekar Dermo No. 10',
            'business_scale' => 'menengah',
            'sales_channel' => 'gabungan',
            'product_type' => 'pakaian',
            'market_reach' => 'internasional',
            'service_type' => 'offline_dan_online',
            'business_legality' => 'memiliki_legalitas',
            'ownership_status' => 'milik_sendiri',
            'status' => 'published',
        ]);

        $updateResponse->assertRedirect(route('admin.umkm.index'));
        $this->assertDatabaseHas('umkms', [
            'id' => $umkm->id,
            'market_reach' => 'internasional',
            'business_scale' => 'menengah',
        ]);
    }

    /**
     * Test 5: Data UMKM lama (tanpa atribut clustering) tetap dapat diakses di detail publik dan admin
     */
    public function test_existing_umkms_remain_accessible(): void
    {
        $umkm = Umkm::create([
            'category_id' => $this->category->id,
            'name' => 'UMKM Lama Dermo',
            'slug' => 'umkm-lama-dermo',
            'address' => 'Jl. Dermo Lama No. 1',
            'business_scale' => 'mikro',
            'sales_channel' => 'offline',
            'status' => 'published',
        ]);

        // Akses admin show
        $adminShow = $this->actingAs($this->admin)->get(route('admin.umkm.show', $umkm->id));
        $adminShow->assertOk()->assertInertia(fn ($page) => $page->component('Admin/Umkm/Show')
            ->where('business.name', $umkm->name));

        // Akses public detail
        $publicDetail = $this->get(route('public.detail', $umkm->slug));
        $publicDetail->assertOk()->assertInertia(fn ($page) => $page->component('Public/Detail')
            ->where('business.name', $umkm->name));
    }

    /**
     * Test 6: Integrasi clustering K-Modes memproses kelima atribut dan menyimpan ke database
     */
    public function test_kmodes_clustering_processes_attributes_and_saves_results(): void
    {
        $dataset = [
            // Kelompok 1: Makanan lokal offline legal milik sendiri
            [
                'name' => 'Warung Dermo 1',
                'slug' => 'warung-dermo-1',
                'product_type' => 'makanan',
                'market_reach' => 'lokal',
                'service_type' => 'offline',
                'business_legality' => 'memiliki_legalitas',
                'ownership_status' => 'milik_sendiri',
            ],
            [
                'name' => 'Warung Dermo 2',
                'slug' => 'warung-dermo-2',
                'product_type' => 'makanan',
                'market_reach' => 'lokal',
                'service_type' => 'offline',
                'business_legality' => 'memiliki_legalitas',
                'ownership_status' => 'milik_sendiri',
            ],
            // Kelompok 2: Kerajinan regional online belum legal sewa
            [
                'name' => 'Kerajinan Dermo 1',
                'slug' => 'kerajinan-dermo-1',
                'product_type' => 'kerajinan',
                'market_reach' => 'regional',
                'service_type' => 'online',
                'business_legality' => 'belum_memiliki_legalitas',
                'ownership_status' => 'sewa',
            ],
            [
                'name' => 'Kerajinan Dermo 2',
                'slug' => 'kerajinan-dermo-2',
                'product_type' => 'kerajinan',
                'market_reach' => 'regional',
                'service_type' => 'online',
                'business_legality' => 'belum_memiliki_legalitas',
                'ownership_status' => 'sewa',
            ],
            // Kelompok 3: Pakaian nasional offline+online legal milik sendiri
            [
                'name' => 'Batik Dermo 1',
                'slug' => 'batik-dermo-1',
                'product_type' => 'pakaian',
                'market_reach' => 'nasional',
                'service_type' => 'offline_dan_online',
                'business_legality' => 'memiliki_legalitas',
                'ownership_status' => 'milik_sendiri',
            ],
            [
                'name' => 'Batik Dermo 2',
                'slug' => 'batik-dermo-2',
                'product_type' => 'pakaian',
                'market_reach' => 'nasional',
                'service_type' => 'offline_dan_online',
                'business_legality' => 'memiliki_legalitas',
                'ownership_status' => 'milik_sendiri',
            ],
        ];

        foreach ($dataset as $item) {
            Umkm::create(array_merge($item, [
                'category_id' => $this->category->id,
                'address' => 'Jl. Dermo',
                'business_scale' => 'mikro',
                'sales_channel' => 'offline',
                'status' => 'published',
            ]));
        }

        $service = app(KModesService::class);
        $run = $service->runClustering(3, $this->admin->id);

        $this->assertInstanceOf(ClusterRun::class, $run);
        $this->assertEquals('completed', $run->status);
        $this->assertEquals('k-modes', $run->algorithm);
        $this->assertGreaterThan(0, $run->assignments->count());
        $this->assertCount(count($dataset), $run->assignments);

        // Verifikasi setiap assignment memiliki cluster_label format baru ("Klaster N (...)")
        foreach ($run->assignments as $assignment) {
            $this->assertNotEmpty($assignment->cluster_label);
            $this->assertMatchesRegularExpression('/^Klaster \d+ \(.+\)$/', $assignment->cluster_label);
            $this->assertNotNull($assignment->umkm);
            $this->assertTrue($assignment->umkm->hasCompleteClusteringAttributes());
        }
    }
}
