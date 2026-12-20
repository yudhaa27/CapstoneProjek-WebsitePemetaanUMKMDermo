<?php

namespace App\Console\Commands;

use App\Services\KModesService;
use Illuminate\Console\Command;

class RunKModesClusterCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'umkm:cluster {--k=3 : Jumlah klaster K-Modes yang diinginkan}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Jalankan proses clustering K-Modes pada 5 atribut kategorikal data UMKM';

    /**
     * Execute the console command.
     */
    public function handle(KModesService $kmodesService): int
    {
        $k = filter_var($this->option('k'), FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 2, 'max_range' => 10],
        ]);
        if ($k === false) {
            $this->error('Jumlah klaster (k) harus bilangan bulat antara 2 dan 10.');
            return self::FAILURE;
        }

        $this->info("Memulai proses clustering K-Modes dengan k = {$k}...");

        try {
            $run = $kmodesService->runClustering($k);

            $this->info("Clustering K-Modes berhasil diselesaikan!");
            $this->table(
                ['Parameter', 'Nilai'],
                [
                    ['Cluster Run ID', $run->id],
                    ['Algoritma', $run->algorithm],
                    ['Jumlah Klaster (k)', $run->cluster_count],
                    ['Total UMKM Terproses', $run->data_count],
                    ['Cost / Heterogeneity', $run->cost ?? '-'],
                    ['Status', $run->status],
                    ['Waktu Selesai', $run->completed_at?->format('d M Y H:i:s') ?? '-'],
                ]
            );

            $assignments = $run->assignments->map(function ($a) {
                return [
                    'ID UMKM' => $a->umkm_id,
                    'Nama UMKM' => $a->umkm?->name ?? '-',
                    'Produk' => $a->umkm?->product_type ?? '-',
                    'Jangkauan' => $a->umkm?->market_reach ?? '-',
                    'Pelayanan' => $a->umkm?->service_type ?? '-',
                    'Legalitas' => $a->umkm?->business_legality ?? '-',
                    'Kepemilikan' => $a->umkm?->ownership_status ?? '-',
                    'Label Klaster' => $a->cluster_label,
                ];
            });

            $this->newLine();
            $this->info("Daftar Hasil Assignment Klaster:");
            $this->table(
                ['ID UMKM', 'Nama UMKM', 'Produk', 'Jangkauan', 'Pelayanan', 'Legalitas', 'Kepemilikan', 'Label Klaster'],
                $assignments->toArray()
            );

            return self::SUCCESS;
        } catch (\Throwable $e) {
            $this->error("Gagal menjalankan clustering: " . $e->getMessage());
            return self::FAILURE;
        }
    }
}
