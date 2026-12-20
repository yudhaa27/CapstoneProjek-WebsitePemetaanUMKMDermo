<?php

namespace App\Http\Controllers;

use App\Models\BusinessCategory;
use App\Models\ClusterRun;
use App\Models\Umkm;
use App\Support\WhatsAppNumber;
use App\View\PublicUmkmGallery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\UrlWindow;
use Inertia\Inertia;
use Inertia\Response;

class PublicController extends Controller
{
    /**
     * Beranda Publik
     */
    public function home(Request $request): Response
    {
        $totalUmkm = Umkm::where('status', 'published')->count();
        $latestClusterRun = $this->latestSuccessfulRun();
        $clusterCount = $latestClusterRun?->cluster_count;
        $clusterCost = $latestClusterRun?->cost;

        $imageNames = [
            'hero-artisan.jpg', 'batik-product-1.png', 'batik-product-2.png',
            'batik-product-3.png', 'batik-product-4.png', 'batik-product-5.png',
            'dermo-batik.jpg', 'dermo-zero-waste.jpg', 'dermo-kkn-unp.jpg',
            'dermo-voli-antar-rt.jpg', 'dermo-musrenbang-musbangkel.jpg',
        ];
        $images = collect($imageNames)->mapWithKeys(fn (string $file) => [$file => asset("images/$file")]);

        return $this->publicPage($request, 'Home', 'Warisan Luhur, Sentuhan Masa Depan - Batik & UMKM Desa Dermo', [
            'totalUmkm' => sprintf('%02d', $totalUmkm),
            'clusterCount' => $clusterCount,
            'clusterCost' => $clusterCost === null ? null : number_format($clusterCost, 1),
            'images' => $images,
            'mapDataUrl' => route('api.map.data'),
        ]);
    }

    /**
     * Halaman Peta Persebaran UMKM
     */
    public function map(Request $request): Response
    {
        $categories = BusinessCategory::orderBy('name')->get();
        $latestRun = $this->latestSuccessfulRun();

        $clusters = $latestRun 
            ? $latestRun->assignments()->select('cluster_label')->distinct()->pluck('cluster_label')
            : collect();

        return $this->publicPage($request, 'Map', 'Peta Persebaran Lokasi UMKM Kelurahan Dermo', [
            'categories' => $categories->map(fn (BusinessCategory $category) => [
                'id' => $category->id,
                'name' => $category->name,
            ]),
            'clusters' => $clusters,
            'mapDataUrl' => route('api.map.data'),
        ]);
    }

    /**
     * Data JSON Marker UMKM untuk Leaflet
     */
    public function mapData(Request $request): JsonResponse
    {
        $runId = $this->latestSuccessfulRun()?->id;
        $query = Umkm::with(['category', 'clusterAssignments' => $this->assignmentsForRun($runId)])
            ->where('status', 'published')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude');

        if ($request->filled('category')) {
            $query->where('category_id', $request->input('category'));
        }

        if ($request->filled('cluster')) {
            $cluster = $request->input('cluster');
            $query->whereHas('clusterAssignments', function ($q) use ($cluster, $runId) {
                $q->where('cluster_run_id', $runId)->where('cluster_label', $cluster);
            });
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'ilike', "%{$search}%")
                  ->orWhere('address', 'ilike', "%{$search}%");
            });
        }

        $umkms = $query->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->name,
                'slug' => $item->slug,
                'category' => $item->category?->name ?? 'Umum',
                'category_slug' => $item->category?->slug ?? '',
                'address' => $item->address,
                'lat' => (float) $item->latitude,
                'lng' => (float) $item->longitude,
                'business_scale' => ucfirst($item->business_scale),
                'sales_channel' => ucfirst($item->sales_channel),
                'phone' => $item->public_phone,
                'photo_url' => $item->photo_path ? asset('storage/' . $item->photo_path) : null,
                'detail_url' => route('public.detail', $item->slug),
                'cluster_label' => $item->clusterAssignments->first()?->cluster_label,
                'product_type_label' => $item->product_type_label,
                'market_reach_label' => $item->market_reach_label,
                'service_type_label' => $item->service_type_label,
                'business_legality_label' => $item->business_legality_label,
                'ownership_status_label' => $item->ownership_status_label,
            ];
        });

        return response()->json([
            'status' => 'success',
            'count' => $umkms->count(),
            'data' => $umkms,
        ]);
    }

    /**
     * Halaman Daftar/Katalog UMKM
     */
    public function list(Request $request): Response
    {
        $latestRun = $this->latestSuccessfulRun();
        $runId = $latestRun?->id;
        $query = Umkm::with(['category', 'clusterAssignments' => $this->assignmentsForRun($runId), 'primaryPhoto'])->where('status', 'published');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'ilike', "%{$search}%")
                  ->orWhere('description', 'ilike', "%{$search}%")
                  ->orWhere('address', 'ilike', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->input('category'));
        }

        if ($request->filled('scale')) {
            $query->where('business_scale', $request->input('scale'));
        }

        if ($request->filled('cluster')) {
            $cluster = $request->input('cluster');
            $query->whereHas('clusterAssignments', function ($q) use ($cluster, $runId) {
                $q->where('cluster_run_id', $runId)->where('cluster_label', $cluster);
            });
        }

        $umkms = $query->latest()->paginate(9)->withQueryString();
        $categories = BusinessCategory::withCount(['umkms' => function ($q) {
            $q->where('status', 'published');
        }])->get();

        $clusters = $latestRun 
            ? $latestRun->assignments()->select('cluster_label')->distinct()->pluck('cluster_label')
            : collect();

        $window = UrlWindow::make($umkms);
        $pages = collect([
            $window['first'],
            is_array($window['slider']) ? '...' : null,
            $window['slider'],
            is_array($window['last']) ? '...' : null,
            $window['last'],
        ])
            ->filter()
            ->flatMap(fn ($part) => is_array($part)
                ? collect($part)->map(fn ($url, $page) => [
                    'page' => $page,
                    'url' => $url,
                    'label' => __('Go to page :page', ['page' => $page]),
                ])->values()
                : [['page' => $part]])
            ->values();
        $categoryFilter = $request->input('category');
        $selectedCategory = $categories->firstWhere('id', $categoryFilter);

        return $this->publicPage($request, 'Catalog', 'Katalog & Direktori UMKM Kelurahan Dermo', [
            'businesses' => $umkms->getCollection()->map(fn (Umkm $umkm) => [
                ...$this->card($umkm),
                'photoFallback' => strtoupper(substr($umkm->name, 0, 1)),
                'productType' => $umkm->product_type_label,
                'marketReach' => $umkm->market_reach_label ?? ucfirst($umkm->market_reach ?? 'Lokal'),
                'serviceType' => $umkm->service_type_label ?? ucfirst($umkm->service_type ?? 'Offline'),
                'legality' => $umkm->business_legality_label ?? 'Terverifikasi',
                'whatsappUrl' => $this->whatsappUrl($umkm),
                'cluster' => $this->cluster($umkm, short: true),
            ]),
            'categories' => $categories->map(fn (BusinessCategory $category) => [
                'id' => $category->id,
                'name' => $category->name,
                'count' => $category->umkms_count,
                'url' => route('public.list', [...$request->except('page'), 'category' => $category->id]),
            ]),
            'categoryTotal' => $categories->sum('umkms_count'),
            'clusters' => $clusters,
            'filters' => [
                'active' => $request->hasAny(['search', 'category', 'cluster', 'scale']),
                'search' => $request->string('search')->value(),
                'category' => $selectedCategory?->id,
                'allCategories' => ! $categoryFilter,
                'categoryName' => $selectedCategory?->name,
                'cluster' => $request->string('cluster')->value(),
                'withoutSearch' => route('public.list', $request->except('search', 'page')),
                'withoutCategory' => route('public.list', $request->except('category', 'page')),
                'withoutCluster' => route('public.list', $request->except('cluster', 'page')),
            ],
            'pagination' => [
                'total' => $umkms->total(),
                'currentPage' => $umkms->currentPage(),
                'lastPage' => $umkms->lastPage(),
                'firstItem' => $umkms->firstItem(),
                'lastItem' => $umkms->lastItem(),
                'count' => $umkms->count(),
                'hasPages' => $umkms->hasPages(),
                'previousUrl' => $umkms->previousPageUrl(),
                'nextUrl' => $umkms->nextPageUrl(),
                'pages' => $pages,
                'labels' => [
                    'navigation' => __('Pagination Navigation'),
                    'previous' => html_entity_decode(__('pagination.previous')),
                    'next' => html_entity_decode(__('pagination.next')),
                    'showing' => __('Showing'),
                    'to' => __('to'),
                    'of' => __('of'),
                    'results' => __('results'),
                ],
            ],
        ]);
    }

    /**
     * Halaman Detail UMKM
     */
    public function detail(Request $request, string $slug): Response
    {
        $runId = $this->latestSuccessfulRun()?->id;
        $umkm = Umkm::with(['category', 'clusterAssignments' => $this->assignmentsForRun($runId), 'photos'])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $relatedUmkms = Umkm::with(['category', 'primaryPhoto'])
            ->where('category_id', $umkm->category_id)
            ->where('id', '!=', $umkm->id)
            ->where('status', 'published')
            ->take(3)
            ->get();

        $location = $umkm->latitude && $umkm->longitude ? [
            'lat' => $umkm->latitude,
            'lng' => $umkm->longitude,
            'category' => $umkm->category?->name,
            'name' => $umkm->name,
            'address' => $umkm->address,
        ] : null;

        return $this->publicPage($request, 'Detail', $umkm->name . ' - Potensi UMKM Kelurahan Dermo', [
            'business' => [
                'id' => $umkm->id,
                'name' => $umkm->name,
                'category' => $umkm->category?->name,
                'address' => $umkm->address,
                'description' => $umkm->description,
                'scale' => $umkm->business_scale,
                'marketReach' => $umkm->market_reach_label,
                'serviceType' => $umkm->service_type_label,
                'productType' => $umkm->product_type_label,
                'legality' => $umkm->business_legality_label,
                'isLegal' => $umkm->business_legality === 'memiliki_legalitas',
                'ownership' => $umkm->ownership_status_label,
                'cluster' => $this->cluster($umkm),
                'whatsappUrl' => $this->whatsappUrl($umkm, withMessage: true),
                'categoryUrl' => route('public.list', ['category' => $umkm->category_id]),
            ],
            'location' => $location,
            'gallery' => PublicUmkmGallery::slides($umkm),
            'related' => $relatedUmkms->map(fn (Umkm $item) => [
                ...$this->card($item),
                'scale' => $item->business_scale,
                'photoFallback' => strtoupper(substr($item->name, 0, 1)),
            ]),
        ]);
    }

    private function card(Umkm $umkm): array
    {
        return [
            'id' => $umkm->id,
            'name' => $umkm->name,
            'category' => $umkm->category?->name,
            'address' => $umkm->address,
            'description' => $umkm->description,
            'photoUrl' => $umkm->primaryPhotoUrl(),
            'detailUrl' => route('public.detail', $umkm->slug),
        ];
    }

    private function latestSuccessfulRun(): ?ClusterRun
    {
        return ClusterRun::where('status', 'completed')->latest()->orderByDesc('id')->first();
    }

    private function assignmentsForRun(?int $runId): \Closure
    {
        return fn ($query) => $query->where('cluster_run_id', $runId);
    }

    private function cluster(Umkm $umkm, bool $short = false): array
    {
        $label = $umkm->clusterAssignments->first()?->cluster_label;
        static $colors = null;
        $colors ??= json_decode(file_get_contents(config_path('cluster_colors.json')), true, flags: JSON_THROW_ON_ERROR);
        if ($label === null || $label === '') {
            return ['label' => 'Belum dikelompokkan', 'color' => "bg-[{$colors['empty']}]"];
        }

        $hex = preg_match('/^Klaster\s+(\d+)\b/i', $label, $matches)
            ? ($colors['clusters'][$matches[1]] ?? $colors['fallback'])
            : $colors['fallback'];

        return [
            'label' => $short && str_starts_with($label, 'Klaster') ? explode('(', $label)[0] : $label,
            'color' => "bg-[{$hex}]",
        ];
    }

    private function whatsappUrl(Umkm $umkm, bool $withMessage = false): ?string
    {
        $number = WhatsAppNumber::normalize($umkm->public_phone);
        if ($number === null) {
            return null;
        }

        $url = "https://wa.me/$number";
        if (! $withMessage) {
            return $url;
        }

        $message = "Halo {$umkm->name}, saya melihat produk/usaha Anda di Website Pemetaan UMKM Kelurahan Dermo.";

        return $url.'?text='.rawurlencode($message);
    }

    private function publicPage(Request $request, string $page, string $title, array $props): Response
    {
        $canAccessAdmin = $request->user()?->isAdmin() ?? false;

        return Inertia::render("Public/$page", [
            'layout' => [
                'title' => $title,
                'currentRoute' => $request->route()->getName(),
                'canAccessAdmin' => $canAccessAdmin,
                'year' => date('Y'),
                'logo' => asset('images/logo-kelurahan-dermo.png'),
                'urls' => [
                    'home' => route('public.home'),
                    'catalog' => route('public.list'),
                    'map' => route('public.map'),
                    ...($canAccessAdmin ? ['dashboard' => route('admin.dashboard')] : []),
                ],
            ],
            ...$props,
        ])->withViewData('publicTitle', $title);
    }
}
