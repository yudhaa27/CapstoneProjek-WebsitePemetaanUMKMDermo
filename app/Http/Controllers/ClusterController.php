<?php

namespace App\Http\Controllers;

use App\Models\ClusterRun;
use App\Models\Umkm;
use App\Services\KModesService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClusterController extends Controller
{
    /**
     * Tampilkan riwayat dan hasil clustering K-Modes
     */
    public function index(): View
    {
        $runs = ClusterRun::with(['assignments.umkm', 'creator'])
            ->latest()
            ->paginate(10);

        $latestRun = ClusterRun::with(['assignments.umkm'])->latest()->first();

        $readyCount = Umkm::readyForClustering()->count();
        $totalCount = Umkm::count();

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
            return redirect()->back()->with(
                'error',
                "Gagal menjalankan clustering: " . $e->getMessage()
            );
        }
    }
}
