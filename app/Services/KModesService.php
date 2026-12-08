<?php

namespace App\Services;

use App\Models\ClusterAssignment;
use App\Models\ClusterRun;
use App\Models\Umkm;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Process\Process;

class KModesService
{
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
        $umkms = Umkm::readyForClustering()->get();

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
        $pythonBinary = 'python';

        $process = new Process([$pythonBinary, $scriptPath]);
        $process->setInput($payload);
        $process->setTimeout(60);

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

            // 5. Simpan hasil clustering ke database dalam transaksi
            DB::transaction(function () use ($run, $result) {
                foreach ($result['assignments'] as $assign) {
                    ClusterAssignment::create([
                        'cluster_run_id' => $run->id,
                        'umkm_id' => $assign['umkm_id'],
                        'cluster_label' => $assign['cluster_label'],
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
