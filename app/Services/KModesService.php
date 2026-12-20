<?php

namespace App\Services;

use App\Models\ClusterAssignment;
use App\Models\ClusterRun;
use App\Models\Umkm;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Process\Process;

class KModesService
{
    public const PROFILE_THRESHOLD = 0.6;

    private const ATTRIBUTE_PRIORITY = [
        'market_reach',
        'business_legality',
        'service_type',
        'ownership_status',
        'product_type',
    ];

    /**
     * Bentuk label klaster yang mudah dibaca dari profil klaster hasil Python.
     */
    public function buildClusterLabel(int $index, array $profile): string
    {
        $clusterNumber = $index + 1;
        $attributes = $profile['attributes'] ?? [];

        $candidates = [];
        foreach (self::ATTRIBUTE_PRIORITY as $priority => $column) {
            if (!isset($attributes[$column]) || !is_array($attributes[$column])) {
                continue;
            }

            $share = (float) ($attributes[$column]['share'] ?? 0.0);
            $mode = (string) ($attributes[$column]['mode'] ?? '');

            if ($mode === '' || $share < self::PROFILE_THRESHOLD) {
                continue;
            }

            $candidates[] = [
                'column' => $column,
                'mode' => $mode,
                'share' => $share,
                'priority' => $priority,
            ];
        }

        if ($candidates === []) {
            return "Klaster {$clusterNumber} (tanpa ciri dominan)";
        }

        usort($candidates, static function (array $a, array $b): int {
            $shareCmp = $b['share'] <=> $a['share'];
            if ($shareCmp !== 0) {
                return $shareCmp;
            }

            return $a['priority'] <=> $b['priority'];
        });

        $topTraits = array_slice($candidates, 0, 3);
        $labels = array_map(
            fn (array $item): string => $this->formatAttributeLabel($item['column'], $item['mode']),
            $topTraits
        );

        return "Klaster {$clusterNumber} (" . implode(', ', $labels) . ')';
    }

    private function formatAttributeLabel(string $column, string $mode): string
    {
        if ($mode === 'lainnya') {
            return match ($column) {
                'product_type' => 'Produk lainnya',
                'ownership_status' => 'Kepemilikan lainnya',
                default => 'Lainnya',
            };
        }

        $map = match ($column) {
            'market_reach' => Umkm::MARKET_REACHES,
            'business_legality' => Umkm::LEGALITY_STATUSES,
            'service_type' => Umkm::SERVICE_TYPES,
            'ownership_status' => Umkm::OWNERSHIP_STATUSES,
            'product_type' => Umkm::PRODUCT_TYPES,
            default => [],
        };

        return $map[$mode] ?? ucfirst(str_replace('_', ' ', $mode));
    }

    /**
     * Jalankan proses clustering K-Modes menggunakan Python
     *
     * @param int $k Jumlah klaster yang diinginkan
     * @param int|null $userId ID user admin yang memicu clustering
     * @return ClusterRun
     * @throws \Exception
     */
    public function runClustering(int $k = 3, ?int $userId = null): ClusterRun
    {
        // 1. Ambil data UMKM yang memiliki kelima atribut clustering lengkap
        $umkms = Umkm::readyForClustering()->orderBy('id')->get();

        if ($umkms->count() < 2) {
            throw new \RuntimeException(
                "Data UMKM yang memiliki atribut clustering lengkap belum mencukupi (saat ini: {$umkms->count()} UMKM). Minimal dibutuhkan 2 data UMKM."
            );
        }

        // Sesuaikan k jika k melebihi jumlah data yang valid
        $effectiveK = min($k, $umkms->count());

        // 2. Buat entri ClusterRun dengan status pending
        $run = ClusterRun::create([
            'created_by' => $userId,
            'algorithm' => 'k-modes',
            'cluster_count' => $effectiveK,
            'data_count' => $umkms->count(),
            'status' => 'running',
            'model_version' => 'kmodes-0.12.2',
        ]);

        // 3. Susun payload JSON untuk Python
        $records = $umkms->map(function (Umkm $umkm) {
            return [
                'id' => $umkm->id,
                'product_type' => $umkm->product_type,
                'market_reach' => $umkm->market_reach,
                'service_type' => $umkm->service_type,
                'business_legality' => $umkm->business_legality,
                'ownership_status' => $umkm->ownership_status,
            ];
        })->values()->toArray();

        $payload = json_encode([
            'k' => $effectiveK,
            'data' => $records,
        ], JSON_UNESCAPED_UNICODE);

        // 4. Jalankan script Python kmodes_cluster.py
        $scriptPath = base_path('scripts/kmodes_cluster.py');
        $pythonBinary = config('kmodes.python', 'python');
        $timeout = (int) config('kmodes.timeout', 60);

        $process = new Process([$pythonBinary, $scriptPath]);
        $process->setInput($payload);
        $process->setTimeout($timeout);

        try {
            $process->mustRun();
            $output = $process->getOutput();
            $result = json_decode($output, true);

            if (!$result || !isset($result['success']) || !$result['success']) {
                $errorMsg = $result['error'] ?? $process->getErrorOutput() ?? 'Terjadi kesalahan eksekusi script Python K-Modes.';
                $run->update([
                    'status' => 'failed',
                    'error_message' => $errorMsg,
                ]);
                throw new \RuntimeException($errorMsg);
            }

            // 5. Bangun label klaster dari cluster_profiles lalu simpan ke database
            $clusterLabels = [];
            foreach ($result['cluster_profiles'] ?? [] as $profile) {
                $cIdx = (int) $profile['index'];
                $clusterLabels[$cIdx] = $this->buildClusterLabel($cIdx, $profile);
            }

            DB::transaction(function () use ($run, $result, $clusterLabels) {
                foreach ($result['assignments'] as $assign) {
                    $cIdx = (int) $assign['cluster_index'];
                    $label = $clusterLabels[$cIdx] ?? ('Klaster ' . ($cIdx + 1) . ' (tanpa ciri dominan)');

                    ClusterAssignment::create([
                        'cluster_run_id' => $run->id,
                        'umkm_id' => $assign['umkm_id'],
                        'cluster_label' => $label,
                    ]);
                }

                $run->update([
                    'status' => 'completed',
                    'cost' => $result['cost'] ?? null,
                    'cluster_count' => $result['k'],
                    'data_count' => $result['data_count'],
                    'completed_at' => now(),
                ]);
            });

            return $run->fresh(['assignments.umkm']);

        } catch (\Exception $e) {
            $run->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);
            throw $e;
        }
    }
}
