<?php

namespace App\Http\Controllers;

use App\Models\ClusterRun;
use App\Models\ClusterAssignment;
use App\Models\Umkm;
use App\Services\KModesService;
use App\View\AdminPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Inertia\Response;

class ClusterController extends Controller
{
    /**
     * Tampilkan riwayat dan hasil clustering K-Modes
     */
    public function index(Request $request): View|Response
    {
        $runs = ClusterRun::with(['assignments.umkm', 'creator'])
            ->latest()
            ->paginate(10);

        $latestRun = ClusterRun::with(['assignments.umkm'])->latest()->first();

        $readyCount = Umkm::readyForClustering()->count();
        $totalCount = Umkm::count();

        if (config('frontend.react_admin_clustering')) {
            return AdminPage::render($request, 'Cluster/Index', 'Clustering K-Modes UMKM', 'Analisis & Segmentasi K-Modes UMKM', [
                'runs' => $runs->getCollection()->map(fn (ClusterRun $run) => $this->runSummary($run)),
                'latestRun' => $latestRun ? [
                    ...$this->runSummary($latestRun),
                    'completedAt' => $latestRun->completed_at?->format('d M Y, H:i:s'),
                    'version' => $latestRun->model_version,
                    'assignments' => $latestRun->assignments->map(function (ClusterAssignment $assignment) {
                        $business = $assignment->umkm;

                        return [
                            'id' => $assignment->id,
                            'cluster' => $assignment->cluster_label,
                            'name' => $business->name,
                            'address' => $business->address,
                            'businessUrl' => route('admin.umkm.show', $business),
                            'productType' => $business->product_type_label,
                            'marketReach' => $business->market_reach_label,
                            'serviceType' => $business->service_type_label,
                            'legalityLabel' => $business->business_legality_label,
                            'isLegal' => $business->business_legality === 'memiliki_legalitas',
                            'ownershipLabel' => $business->ownership_status_label,
                        ];
                    }),
                ] : null,
                'readyCount' => $readyCount,
                'totalCount' => $totalCount,
                'runUrl' => route('admin.cluster.run'),
            ]);
        }

        return view('admin.cluster.index', compact('runs', 'latestRun', 'readyCount', 'totalCount'));
    }

    /**
     * Jalankan proses clustering K-Modes
     */
    public function run(Request $request, KModesService $service): RedirectResponse
    {
        $request->validate([
            'k' => ['nullable', 'integer', 'min:2', 'max:10'],
        ]);

        $k = (int) $request->input('k', 3);

        try {
            $run = $service->runClustering($k, auth()->id());

            return redirect()->back()->with(
                'success',
                "Clustering K-Modes berhasil dijalankan dengan {$run->cluster_count} klaster untuk {$run->data_count} UMKM."
            );
        } catch (\Exception $e) {
            $message = $e->getMessage();
            $expected = preg_match('/^Data UMKM yang memiliki atribut clustering lengkap belum mencukupi \(saat ini: \d+ UMKM\)\. Minimal dibutuhkan 2 data UMKM\.$/D', $message);

            if (! $expected) {
                report($e);
            }

            $safeMessage = $expected
                ? 'Gagal menjalankan clustering: ' . $message
                : 'Gagal menjalankan clustering. Periksa log aplikasi.';

            return redirect()->back()->with([
                'error' => $safeMessage,
                'clustering_public_error' => $safeMessage,
            ]);
        }
    }

    private function runSummary(ClusterRun $run): array
    {
        return [
            'id' => $run->id,
            'createdAt' => $run->created_at->format('d M Y, H:i'),
            'algorithm' => $run->algorithm,
            'clusterCount' => $run->cluster_count,
            'dataCount' => $run->data_count,
            'cost' => $run->cost === null ? null : number_format($run->cost, 2),
            'status' => $run->status,
        ];
    }
}
