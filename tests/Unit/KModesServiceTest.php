<?php

namespace Tests\Unit;

use App\Services\KModesService;
use Tests\TestCase;

class KModesServiceTest extends TestCase
{
    public function test_build_cluster_label_with_dominant_traits_limits_to_top_three_by_share(): void
    {
        $service = new KModesService();

        $profile = [
            'index' => 0,
            'size' => 10,
            'attributes' => [
                'product_type' => ['mode' => 'makanan', 'count' => 9, 'share' => 0.9],
                'market_reach' => ['mode' => 'lokal', 'count' => 8, 'share' => 0.8],
                'service_type' => ['mode' => 'offline', 'count' => 7, 'share' => 0.7],
                'business_legality' => ['mode' => 'memiliki_legalitas', 'count' => 6, 'share' => 0.6],
                'ownership_status' => ['mode' => 'milik_sendiri', 'count' => 5, 'share' => 0.5],
            ],
        ];

        $this->assertSame(
            'Klaster 1 (Makanan, Lokal, Offline)',
            $service->buildClusterLabel(0, $profile)
        );
    }

    public function test_build_cluster_label_breaks_ties_using_attribute_priority_order(): void
    {
        $service = new KModesService();

        // Semua memiliki share 0.8; urutan prioritas:
        // market_reach, business_legality, service_type, ownership_status, product_type
        $profile = [
            'index' => 1,
            'size' => 5,
            'attributes' => [
                'product_type' => ['mode' => 'kerajinan', 'count' => 4, 'share' => 0.8],
                'ownership_status' => ['mode' => 'sewa', 'count' => 4, 'share' => 0.8],
                'service_type' => ['mode' => 'online', 'count' => 4, 'share' => 0.8],
                'business_legality' => ['mode' => 'belum_memiliki_legalitas', 'count' => 4, 'share' => 0.8],
                'market_reach' => ['mode' => 'regional', 'count' => 4, 'share' => 0.8],
            ],
        ];

        $this->assertSame(
            'Klaster 2 (Regional, Belum Memiliki Legalitas, Online)',
            $service->buildClusterLabel(1, $profile)
        );
    }

    public function test_build_cluster_label_returns_fallback_when_no_dominant_traits(): void
    {
        $service = new KModesService();

        $profile = [
            'index' => 2,
            'size' => 10,
            'attributes' => [
                'product_type' => ['mode' => 'minuman', 'count' => 5, 'share' => 0.5],
                'market_reach' => ['mode' => 'lokal', 'count' => 5, 'share' => 0.59],
                'service_type' => ['mode' => 'offline', 'count' => 4, 'share' => 0.4],
                'business_legality' => ['mode' => 'memiliki_legalitas', 'count' => 3, 'share' => 0.3],
                'ownership_status' => ['mode' => 'milik_sendiri', 'count' => 2, 'share' => 0.2],
            ],
        ];

        $this->assertSame(
            'Klaster 3 (tanpa ciri dominan)',
            $service->buildClusterLabel(2, $profile)
        );
    }

    public function test_build_cluster_label_formats_lainnya_with_attribute_name(): void
    {
        $service = new KModesService();

        $profile = [
            'index' => 0,
            'size' => 4,
            'attributes' => [
                'product_type' => ['mode' => 'lainnya', 'count' => 4, 'share' => 1.0],
                'ownership_status' => ['mode' => 'lainnya', 'count' => 3, 'share' => 0.75],
                'market_reach' => ['mode' => 'lokal', 'count' => 2, 'share' => 0.5],
                'service_type' => ['mode' => 'offline', 'count' => 2, 'share' => 0.5],
                'business_legality' => ['mode' => 'memiliki_legalitas', 'count' => 2, 'share' => 0.5],
            ],
        ];

        $this->assertSame(
            'Klaster 1 (Produk lainnya, Kepemilikan lainnya)',
            $service->buildClusterLabel(0, $profile)
        );
    }

    public function test_invalid_python_cost_and_assignment_ids_are_rejected(): void
    {
        $method = new \ReflectionMethod(KModesService::class, 'validateResult');
        $header = [
            'success' => true, 'algorithm' => 'k-modes', 'cost' => 0,
            'k' => 2, 'data_count' => 2, 'skipped_count' => 0, 'cluster_profiles' => [[], []],
        ];
        $features = array_fill_keys([
            'market_reach', 'business_legality', 'service_type', 'ownership_status', 'product_type',
        ], 'fixture');
        $assignment = ['umkm_id' => 1, 'cluster_index' => 0, 'features' => $features];
        $validIds = [$assignment, array_replace($assignment, ['umkm_id' => 2])];

        foreach ([
            array_replace($header, ['cost' => INF, 'assignments' => $validIds]),
            array_replace($header, ['cost' => -1, 'assignments' => $validIds]),
            array_replace($header, ['assignments' => [$assignment, $assignment]]),
            array_replace($header, ['assignments' => [$assignment, array_replace($assignment, ['umkm_id' => 3])]]),
        ] as $result) {
            try {
                $method->invoke(new KModesService, $result, 2, [1, 2]);
                $this->fail('Output tidak valid harus ditolak.');
            } catch (\UnexpectedValueException $error) {
                $this->assertSame('Output K-Modes tidak sesuai kontrak.', $error->getMessage());
            }
        }
    }
}
