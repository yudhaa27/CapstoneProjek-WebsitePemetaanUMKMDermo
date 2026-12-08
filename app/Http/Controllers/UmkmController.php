<?php

namespace App\Http\Controllers;

use App\Http\Requests\UmkmRequest;
use App\Models\BusinessCategory;
use App\Models\Umkm;
use App\View\AdminPage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Inertia\Response;

class UmkmController extends Controller
{
    /**
     * Display a listing of the resource for Admin.
     */
    public function index(Request $request): View|Response
    {
        $query = Umkm::with(['category', 'latestClusterAssignment'])->latest();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'ilike', "%{$search}%")
                  ->orWhere('address', 'ilike', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->input('category'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $umkms = $query->paginate(10)->withQueryString();
        $categories = BusinessCategory::orderBy('name')->get();

        if (config('frontend.react_admin_umkm')) {
            return AdminPage::render($request, 'Umkm/Index', 'Manajemen Data UMKM', 'Daftar & Pengelolaan UMKM Kelurahan Dermo', [
                'businesses' => $umkms->getCollection()->map(fn (Umkm $item) => $this->businessCard($item)),
                'categories' => $this->categoryOptions($categories),
                'pagination' => AdminPage::pagination($umkms),
                'filters' => [
                    'search' => $request->string('search')->value(),
                    'category' => $request->string('category')->value(),
                    'status' => $request->string('status')->value(),
                    'active' => $request->anyFilled(['search', 'category', 'status']),
                ],
            ]);
        }

        return view('admin.umkm.index', compact('umkms', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View|Response
    {
        $categories = BusinessCategory::orderBy('name')->get();
        $productTypes = Umkm::PRODUCT_TYPES;
        $marketReaches = Umkm::MARKET_REACHES;
        $serviceTypes = Umkm::SERVICE_TYPES;
        $legalityStatuses = Umkm::LEGALITY_STATUSES;
        $ownershipStatuses = Umkm::OWNERSHIP_STATUSES;

        if (config('frontend.react_admin_umkm')) {
            return $this->formPage($request, $categories);
        }

        return view('admin.umkm.create', compact(
            'categories',
            'productTypes',
            'marketReaches',
            'serviceTypes',
            'legalityStatuses',
            'ownershipStatuses'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UmkmRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // Unique slug generation
        $slug = Str::slug($data['name']);
        $originalSlug = $slug;
        $counter = 1;
        while (Umkm::where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-{$counter}";
            $counter++;
        }
        $data['slug'] = $slug;

        // Upload photo if present
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('umkm-images', 'public');
            $data['photo_path'] = $path;
        }

        Umkm::create($data);

        return redirect()->route('admin.umkm.index')
            ->with('success', 'Data UMKM berhasil ditambahkan ke database.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Umkm $umkm): View|Response
    {
        if (config('frontend.react_admin_umkm')) {
            $umkm->load('category', 'latestClusterAssignment');

            return AdminPage::render($request, 'Umkm/Show', 'Detail UMKM: ' . $umkm->name, 'Profil Rinci UMKM', [
                'business' => [
                    ...$this->businessCard($umkm),
                    'createdAt' => $umkm->created_at->format('d M Y, H:i'),
                    'publicUrl' => route('public.detail', $umkm->slug),
                    'description' => $umkm->description,
                    'scale' => $umkm->business_scale,
                    'salesChannel' => $umkm->sales_channel,
                    'legalityLabel' => $umkm->business_legality_label,
                    'isLegal' => $umkm->business_legality === 'memiliki_legalitas',
                    'ownershipLabel' => $umkm->ownership_status_label,
                ],
            ]);
        }

        $umkm->load('category', 'clusterAssignments.run');
        return view('admin.umkm.show', compact('umkm'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Umkm $umkm): View|Response
    {
        $categories = BusinessCategory::orderBy('name')->get();
        $productTypes = Umkm::PRODUCT_TYPES;
        $marketReaches = Umkm::MARKET_REACHES;
        $serviceTypes = Umkm::SERVICE_TYPES;
        $legalityStatuses = Umkm::LEGALITY_STATUSES;
        $ownershipStatuses = Umkm::OWNERSHIP_STATUSES;

        if (config('frontend.react_admin_umkm')) {
            return $this->formPage($request, $categories, $umkm);
        }

        return view('admin.umkm.edit', compact(
            'umkm',
            'categories',
            'productTypes',
            'marketReaches',
            'serviceTypes',
            'legalityStatuses',
            'ownershipStatuses'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UmkmRequest $request, Umkm $umkm): RedirectResponse
    {
        $data = $request->validated();

        // Update slug if name changed
        if ($data['name'] !== $umkm->name) {
            $slug = Str::slug($data['name']);
            $originalSlug = $slug;
            $counter = 1;
            while (Umkm::where('slug', $slug)->where('id', '!=', $umkm->id)->exists()) {
                $slug = "{$originalSlug}-{$counter}";
                $counter++;
            }
            $data['slug'] = $slug;
        }

        // Handle photo upload & old photo removal
        if ($request->hasFile('photo')) {
            if ($umkm->photo_path && Storage::disk('public')->exists($umkm->photo_path)) {
                Storage::disk('public')->delete($umkm->photo_path);
            }
            $path = $request->file('photo')->store('umkm-images', 'public');
            $data['photo_path'] = $path;
        }

        $umkm->update($data);

        return redirect()->route('admin.umkm.index')
            ->with('success', 'Data UMKM berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Umkm $umkm): RedirectResponse
    {
        if ($umkm->photo_path && Storage::disk('public')->exists($umkm->photo_path)) {
            Storage::disk('public')->delete($umkm->photo_path);
        }

        $umkm->delete();

        return redirect()->route('admin.umkm.index')
            ->with('success', 'Data UMKM berhasil dihapus.');
    }

    private function categoryOptions(Collection $categories): Collection
    {
        return $categories->map(fn (BusinessCategory $category) => ['id' => $category->id, 'name' => $category->name]);
    }

    private function businessCard(Umkm $business): array
    {
        $hasCoordinates = $business->latitude && $business->longitude;

        return [
            'id' => $business->id,
            'name' => $business->name,
            'initial' => strtoupper(substr($business->name, 0, 1)),
            'address' => $business->address,
            'phone' => $business->public_phone,
            'category' => $business->category?->name,
            'productType' => $business->product_type_label,
            'marketReach' => $business->market_reach_label,
            'serviceType' => $business->service_type_label,
            'cluster' => $business->latestClusterAssignment?->cluster_label,
            'status' => $business->status,
            'location' => $hasCoordinates ? [$business->latitude, $business->longitude] : null,
            'coordinateText' => $hasCoordinates
                ? number_format($business->latitude, 4) . ', ' . number_format($business->longitude, 4)
                : null,
            'photoUrl' => $business->photo_path ? asset('storage/' . $business->photo_path) : null,
            'showUrl' => route('admin.umkm.show', $business),
            'editUrl' => route('admin.umkm.edit', $business),
            'deleteUrl' => route('admin.umkm.destroy', $business),
        ];
    }

    private function formPage(Request $request, Collection $categories, ?Umkm $business = null): Response
    {
        $values = [
            'name' => $business?->name ?? '',
            'category_id' => $business?->category_id ?? '',
            'description' => $business?->description ?? '',
            'address' => $business?->address ?? '',
            'business_scale' => $business?->business_scale ?? 'mikro',
            'sales_channel' => $business?->sales_channel ?? 'gabungan',
            'product_type' => $business?->product_type ?? '',
            'market_reach' => $business?->market_reach ?? '',
            'service_type' => $business?->service_type ?? '',
            'business_legality' => $business?->business_legality ?? '',
            'ownership_status' => $business?->ownership_status ?? '',
            'public_phone' => $business?->public_phone ?? '',
            'status' => $business?->status ?? 'published',
            'latitude' => $business?->latitude ?? -7.8034,
            'longitude' => $business?->longitude ?? 111.9861,
        ];
        foreach ($values as $field => $value) {
            $old = $request->old($field, $value);
            $values[$field] = is_scalar($old) ? $old : '';
        }

        return AdminPage::render(
            $request,
            'Umkm/Form',
            $business ? 'Edit UMKM: ' . $business->name : 'Tambah UMKM Baru',
            $business ? 'Perbarui Data UMKM' : 'Form Tambah Data UMKM',
            [
                'editing' => $business !== null,
                'values' => $values,
                'photoUrl' => $business?->photo_path ? asset('storage/' . $business->photo_path) : null,
                'cluster' => $business?->latestClusterAssignment?->cluster_label,
                'categories' => $this->categoryOptions($categories),
                'options' => [
                    'product_type' => Umkm::PRODUCT_TYPES,
                    'market_reach' => Umkm::MARKET_REACHES,
                    'service_type' => Umkm::SERVICE_TYPES,
                    'business_legality' => Umkm::LEGALITY_STATUSES,
                    'ownership_status' => Umkm::OWNERSHIP_STATUSES,
                ],
                'submitUrl' => $business ? route('admin.umkm.update', $business) : route('admin.umkm.store'),
                'resolveUrl' => route('admin.umkm.resolve-location'),
            ],
        );
    }

    /**
     * Resolves Google Maps / Sharelock URLs or text into Latitude & Longitude coordinates.
     */
    public function resolveLocation(Request $request): JsonResponse
    {
        $input = trim($request->input('url', ''));
        if (empty($input)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Silakan masukkan link Google Maps atau teks koordinat.'
            ], 422);
        }

        // 1. Direct Regex coordinates: -7.8034, 111.9861 or @-7.8034,111.9861 or ?q=-7.8034,111.9861
        if (preg_match('/(-?\d{1,2}\.\d{3,})[,\s]+(\d{1,3}\.\d{3,})/', $input, $matches)) {
            return response()->json([
                'status' => 'success',
                'lat' => (float) $matches[1],
                'lng' => (float) $matches[2],
                'source' => 'direct'
            ]);
        }

        // 2. If it's a URL, inspect / follow redirect
        if (filter_var($input, FILTER_VALIDATE_URL)) {
            try {
                $response = Http::withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)'
                ])->withoutRedirecting()->timeout(5)->get($input);

                $targetUrl = $response->header('Location') ?? $input;

                if ($targetUrl !== $input && filter_var($targetUrl, FILTER_VALIDATE_URL)) {
                    $next = Http::withHeaders([
                        'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)'
                    ])->withoutRedirecting()->timeout(5)->get($targetUrl);
                    if ($next->header('Location')) {
                        $targetUrl = $next->header('Location');
                    }
                }

                if (preg_match('/(-?\d{1,2}\.\d{3,})[,\s]+(\d{1,3}\.\d{3,})/', $targetUrl, $matches)) {
                    return response()->json([
                        'status' => 'success',
                        'lat' => (float) $matches[1],
                        'lng' => (float) $matches[2],
                        'source' => 'url_resolved'
                    ]);
                }
            } catch (\Exception $e) {
                // fall through
            }
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Koordinat tidak ditemukan pada link tersebut. Pastikan link sharelock atau koordinat valid.'
        ], 404);
    }
}
