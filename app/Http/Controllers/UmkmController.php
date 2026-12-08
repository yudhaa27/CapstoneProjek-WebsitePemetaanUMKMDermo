<?php

namespace App\Http\Controllers;

use App\Http\Requests\UmkmRequest;
use App\Models\BusinessCategory;
use App\Models\Umkm;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class UmkmController extends Controller
{
    /**
     * Display a listing of the resource for Admin.
     */
    public function index(Request $request): View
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

        return view('admin.umkm.index', compact('umkms', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $categories = BusinessCategory::orderBy('name')->get();
        $productTypes = Umkm::PRODUCT_TYPES;
        $marketReaches = Umkm::MARKET_REACHES;
        $serviceTypes = Umkm::SERVICE_TYPES;
        $legalityStatuses = Umkm::LEGALITY_STATUSES;
        $ownershipStatuses = Umkm::OWNERSHIP_STATUSES;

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
    public function show(Umkm $umkm): View
    {
        $umkm->load('category', 'clusterAssignments.run');
        return view('admin.umkm.show', compact('umkm'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Umkm $umkm): View
    {
        $categories = BusinessCategory::orderBy('name')->get();
        $productTypes = Umkm::PRODUCT_TYPES;
        $marketReaches = Umkm::MARKET_REACHES;
        $serviceTypes = Umkm::SERVICE_TYPES;
        $legalityStatuses = Umkm::LEGALITY_STATUSES;
        $ownershipStatuses = Umkm::OWNERSHIP_STATUSES;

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
