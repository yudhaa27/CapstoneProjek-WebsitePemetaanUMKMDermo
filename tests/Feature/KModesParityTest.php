<?php

namespace Tests\Feature;

use App\Models\BusinessCategory;
use App\Models\ClusterRun;
use App\Models\Umkm;
use App\Models\User;
use App\Services\KModesService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class KModesParityTest extends TestCase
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
     * Baca CSV fixture menggunakan fungsi bawaan PHP, buat 20 UMKM di database uji,
     * dan kembalikan pemetaan id database => nomor id_umkm CSV.
     *
     * @return array<int, int>
     */
    private function seedUmkmsFromCsv(): array
    {
        $csvPath = base_path('tests/Fixtures/umkm_dermo_kosakata_sistem.csv');
        $handle = fopen($csvPath, 'r');
        $this->assertNotFalse($handle, 'Gagal membuka file CSV fixture.');

        $headers = fgetcsv($handle);
        $this->assertIsArray($headers, 'Header CSV tidak terbaca.');

        $dbIdToCsvNum = [];

        while (($row = fgetcsv($handle)) !== false) {
            if ($row === [null] || count($row) !== count($headers)) {
                continue;
            }

            $record = array_combine($headers, $row);
            $csvNum = (int) preg_replace('/\D+/', '', $record['id_umkm']);

            $umkm = Umkm::create([
                'category_id' => $this->category->id,
                'name' => $record['nama_umkm'],
                'slug' => Str::slug($record['id_umkm']),
                'address' => 'Jl. Dermo',
                'business_scale' => 'mikro',
                'sales_channel' => 'offline',
                'product_type' => $record['jenis_produk'],
                'market_reach' => $record['jangkauan_pemasaran'],
                'service_type' => $record['jenis_pelayanan'],
                'business_legality' => $record['legalitas_usaha'],
                'ownership_status' => $record['status_kepemilikan'],
                'status' => 'published',
            ]);

            $dbIdToCsvNum[$umkm->id] = $csvNum;
        }

        fclose($handle);

        return $dbIdToCsvNum;
    }

    /**
     * Kelompokkan assignment milik satu ClusterRun berdasarkan cluster_label.
     *
     * @param array<int, int> $dbIdToCsvNum
     * @return array<string, list<int>>
     */
    private function groupAssignmentsByLabel(ClusterRun $run, array $dbIdToCsvNum): array
    {
        $groups = [];

        foreach ($run->assignments as $assignment) {
            $label = $assignment->cluster_label;
            $groups[$label][] = $dbIdToCsvNum[$assignment->umkm_id];
        }

        foreach ($groups as &$members) {
            sort($members);
        }
        unset($members);

        return $groups;
    }

    /**
     * Kanonisasi himpunan kelompok agar perbandingan tidak bergantung pada nomor/urutan klaster.
     *
     * @param array<string, list<int>> $groups
     * @return list<list<int>>
     */
    private function canonicalizeMemberSets(array $groups): array
    {
        $sets = array_values($groups);

        usort($sets, static function (array $a, array $b): int {
            return ($a[0] ?? 0) <=> ($b[0] ?? 0);
        });

        return $sets;
    }

    public function test_kmodes_clustering_matches_notebook_reference(): void
    {
        $dbIdToCsvNum = $this->seedUmkmsFromCsv();
        $this->assertCount(20, $dbIdToCsvNum);

        $service = app(KModesService::class);
        $run1 = $service->runClustering(3, $this->admin->id);

        // a) Status completed, cost == 23.0 (toleransi 0.0001), jumlah assignments 20
        $this->assertSame('completed', $run1->status);
        $this->assertEqualsWithDelta(23.0, (float) $run1->cost, 0.0001);
        $this->assertCount(20, $run1->assignments);

        // b) Tepat 3 kelompok dengan keanggotaan yang sesuai (dibandingkan sebagai himpunan)
        $groups1 = $this->groupAssignmentsByLabel($run1, $dbIdToCsvNum);
        $this->assertCount(3, $groups1);

        $expectedSets = [
            [1, 2, 3, 5, 6],
            [4, 7, 8, 9, 10, 11, 12, 13, 14, 17, 20],
            [15, 16, 18, 19],
        ];
        usort($expectedSets, static fn (array $a, array $b): int => $a[0] <=> $b[0]);

        $actualSets1 = $this->canonicalizeMemberSets($groups1);
        $this->assertSame($expectedSets, $actualSets1);

        // c) Menjalankan dua kali menghasilkan pembagian yang sama
        $run2 = $service->runClustering(3, $this->admin->id);
        $this->assertSame('completed', $run2->status);
        $this->assertCount(20, $run2->assignments);

        $groups2 = $this->groupAssignmentsByLabel($run2, $dbIdToCsvNum);
        $actualSets2 = $this->canonicalizeMemberSets($groups2);
        $this->assertSame($actualSets1, $actualSets2);

        // d) Setiap label cocok /^Klaster \d+ \(.+\)$/ dan ketiga label berbeda
        $labels = array_keys($groups1);
        $this->assertCount(3, array_unique($labels));

        $traitsBySize = [];
        foreach ($groups1 as $label => $members) {
            $this->assertMatchesRegularExpression('/^Klaster \d+ \(.+\)$/', $label);
            preg_match('/^Klaster \d+ \((.+)\)$/', $label, $matches);
            $traitsBySize[count($members)] = $matches[1] ?? '';
        }

        // e) Teks ciri per kelompok berdasarkan ukuran anggota
        $this->assertSame('Memiliki Legalitas, Milik Sendiri, Regional', $traitsBySize[11] ?? null);
        $this->assertSame('Lokal, Offline, Milik Sendiri', $traitsBySize[5] ?? null);
        $this->assertSame('Memiliki Legalitas, Online, Kepemilikan lainnya', $traitsBySize[4] ?? null);
    }
}
