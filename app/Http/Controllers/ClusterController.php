<?php

namespace App\Http\Controllers;

use App\Models\ClusterRun;
use App\Models\ClusterAssignment;
use App\Models\Umkm;
use App\Services\KModesService;
use App\View\AdminPage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class ClusterController extends Controller
{
    /**
     * Tampilkan riwayat dan hasil clustering K-Modes
     */
    public function index(Request $request): Response
    {
        $runs = $this->recentRuns()->paginate(10)->withQueryString();
        $latestRun = $this->recentRuns()->with('assignments.umkm')->first();
        $completed = $this->recentRuns()->where('status', 'completed');
        $resultRun = (clone $completed)->has('assignments')->first() ?? $completed->first();

        $readyCount = Umkm::readyForClustering()->count();
        $totalCount = Umkm::count();

        return AdminPage::render($request, 'Cluster/Index', 'Clustering K-Modes', 'Clustering K-Modes', [
            'runs' => $runs->getCollection()->map(fn (ClusterRun $run) => $this->runSummary($run)),
            'pagination' => AdminPage::pagination($runs),
            'latestRun' => $latestRun ? $this->runDetails($latestRun, true) : null,
            'displayedResultRun' => $resultRun ? $this->runDetails($resultRun, ! $resultRun->is($latestRun)) : null,
            'readyCount' => $readyCount,
            'totalCount' => $totalCount,
            'runUrl' => route('admin.cluster.run'),
        ]);
    }

    private function recentRuns(): Builder
    {
        return ClusterRun::query()->latest()->orderByDesc('id');
    }

    private function runDetails(ClusterRun $run, bool $includeAssignments): array
    {
        $details = [
            ...$this->runSummary($run),
            'completedAt' => $run->completed_at?->format('d M Y, H:i:s'),
            'version' => $run->model_version,
        ];

        if ($includeAssignments) {
            $details['assignments'] = $run->loadMissing('assignments.umkm')->assignments->map(function (ClusterAssignment $assignment) {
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
            });
        }

        return $details;
    }

    /**
     * Jalankan proses clustering K-Modes
     */
    public function run(Request $request, KModesService $service): RedirectResponse
    {
        $request->validate([
            'k' => ['nullable', 'integer', 'min:2', 'max:10'],
        ]);

        $k = (int) ($request->input('k') ?? 3);

        try {
            $run = $service->runClustering($k, auth()->id());

            return redirect()->back()->with(
                'success',
                "Clustering K-Modes berhasil dijalankan dengan {$run->cluster_count} klaster untuk {$run->data_count} UMKM."
            );
        } catch (\Throwable $e) {
            $message = $e->getMessage();
            $expected = in_array($message, [
                KModesService::INSUFFICIENT_RECORDS,
                KModesService::INSUFFICIENT_PATTERNS,
                KModesService::TRAINING_IN_PROGRESS,
            ], true) || preg_match('/^Data UMKM yang memiliki atribut clustering lengkap belum mencukupi \(saat ini: \d+ UMKM\)\. Minimal dibutuhkan 2 data UMKM\.$/D', $message);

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
