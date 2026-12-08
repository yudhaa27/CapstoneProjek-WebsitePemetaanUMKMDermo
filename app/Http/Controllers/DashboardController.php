<?php

namespace App\Http\Controllers;

use App\Models\BusinessCategory;
use App\Models\ClusterRun;
use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;
use Symfony\Component\HttpFoundation\Response;

class DashboardController extends Controller
{
    /**
     * Tampilkan Ringkasan Dashboard Admin
     */
    public function index(Request $request): View|InertiaResponse|Response
    {
        $useReact = config('frontend.react_admin_dashboard');

        if (! $useReact && $request->header('X-Inertia')) {
            return Inertia::location(route('admin.dashboard'));
        }

        $totalUmkm = Umkm::count();
        $publishedCount = Umkm::where('status', 'published')->count();
        $draftCount = Umkm::where('status', '!=', 'published')->count();
        $withCoordsCount = Umkm::whereNotNull('latitude')->whereNotNull('longitude')->count();

        $scaleCounts = [
            'mikro' => Umkm::where('business_scale', 'mikro')->count(),
            'kecil' => Umkm::where('business_scale', 'kecil')->count(),
            'menengah' => Umkm::where('business_scale', 'menengah')->count(),
        ];

        $categories = BusinessCategory::withCount('umkms')->get();

        $latestUmkms = Umkm::with('category')->latest()->take(5)->get();
        $latestClusterRun = ClusterRun::latest()->first();

        if ($useReact) {
            $user = $request->user();
            $name = $user->name ?? 'Admin';

            return Inertia::render('Admin/Dashboard', [
                'totalUmkm' => $totalUmkm,
                'publishedCount' => $publishedCount,
                'draftCount' => $draftCount,
                'withCoordsCount' => $withCoordsCount,
                'scaleCounts' => $scaleCounts,
                'categories' => $categories->map(fn (BusinessCategory $category) => [
                    'id' => $category->id,
                    'name' => $category->name,
                    'description' => $category->description,
                    'count' => (int) $category->umkms_count,
                ])->all(),
                'latestUmkms' => $latestUmkms->map(fn (Umkm $umkm) => [
                    'id' => $umkm->id,
                    'name' => $umkm->name,
                    'address' => $umkm->address,
                    'categoryName' => $umkm->category?->name,
                    'businessScale' => $umkm->business_scale,
                    'salesChannel' => $umkm->sales_channel,
                    'hasCoordinates' => (bool) ($umkm->latitude && $umkm->longitude),
                    'editUrl' => route('admin.umkm.edit', $umkm),
                    'detailUrl' => route('admin.umkm.show', $umkm),
                ])->all(),
                'latestClusterCount' => $latestClusterRun?->cluster_count,
                'layout' => [
                    'user' => [
                        'name' => $name,
                        'email' => $user->email ?? 'admin@dermo.id',
                        'initial' => strtoupper(mb_substr($user->name ?? 'A', 0, 1)),
                    ],
                    'links' => [
                        'dashboard' => route('admin.dashboard'),
                        'businesses' => route('admin.umkm.index'),
                        'cluster' => route('admin.cluster.index'),
                        'map' => route('public.map'),
                        'home' => route('public.home'),
                        'create' => route('admin.umkm.create'),
                        'logout' => route('logout'),
                    ],
                    'logoUrl' => asset('images/logo-kelurahan-dermo.png'),
                    'react' => [
                        'dashboard' => true,
                        'businesses' => config('frontend.react_admin_umkm'),
                        'cluster' => config('frontend.react_admin_clustering'),
                    ],
                    'csrfToken' => $request->session()->token(),
                    'success' => $request->session()->get('success'),
                    'error' => $request->session()->get('error'),
                    'validationErrors' => $request->session()->get('errors')?->all() ?? [],
                ],
            ]);
        }

        return view('admin.dashboard', compact(
            'totalUmkm',
            'publishedCount',
            'draftCount',
            'withCoordsCount',
            'scaleCounts',
            'categories',
            'latestUmkms',
            'latestClusterRun'
        ));
    }
}
