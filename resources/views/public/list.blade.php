@extends('layouts.app')

@section('title', 'Katalog & Direktori UMKM Kelurahan Dermo')

@section('content')
<!-- ========================================================================= -->
<!-- HEADER / HERO SECTION DIREKTORI                                           -->
<!-- ========================================================================= -->
<section class="relative bg-gradient-to-b from-[#EDF5FD] via-[#F6F9FD] to-white border-b border-[#DCE7F2] py-14 lg:py-18 overflow-hidden">
    <!-- Subtle Background Ornament Pattern -->
    <div class="absolute inset-0 opacity-[0.035] pointer-events-none" style="background-image: radial-gradient(#0B2A4A 1.5px, transparent 1.5px); background-size: 24px 24px;"></div>
    <div class="absolute -top-32 -right-32 w-96 h-96 bg-[#4FA3E0]/15 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-32 -left-32 w-96 h-96 bg-[#1E5AA8]/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
            <div class="max-w-3xl">
                <!-- Pill Badge -->
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-[#DCE8F5] text-[#1E5AA8] text-xs font-bold uppercase tracking-wider mb-3 shadow-xs">
                    <span class="w-2 h-2 rounded-full bg-[#1E5AA8] animate-pulse"></span>
                    <span>Direktori Resmi Pelaku Usaha Kelurahan Dermo</span>
                </div>

                <!-- Main Headline -->
                <h1 class="font-serif-title text-3xl sm:text-4xl lg:text-[44px] font-bold text-[#0B2A4A] tracking-tight leading-[1.18]">
                    Katalog & Direktori Potensi UMKM
                </h1>

                <!-- Subtitle -->
                <p class="text-sm sm:text-base text-slate-600 mt-3 leading-relaxed max-w-2xl">
                    Jelajahi keaslian produk batik tulis adiluhung, cita rasa olahan pangan khas, dan inovasi kriya tangan dari sentra unit usaha warga Kelurahan Dermo yang terintegrasi secara geospasial.
                </p>
            </div>

            <!-- Quick Action: Map Navigation Card -->
            <div class="flex-shrink-0">
                <a href="{{ route('public.map') }}" class="inline-flex items-center gap-3 px-5 py-3 rounded-2xl bg-white border border-[#DCE7F2] hover:border-[#1E5AA8] shadow-sm hover:shadow-md hover:-translate-y-0.5 text-[#0B2A4A] group transition-all">
                    <div class="w-10 h-10 rounded-xl bg-[#EAF3FB] text-[#1E5AA8] flex items-center justify-center font-bold group-hover:bg-[#1E5AA8] group-hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                    </div>
                    <div>
                        <span class="text-xs font-bold text-[#0B2A4A] block">Buka Peta Interaktif (GIS)</span>
                        <span class="text-[11px] text-slate-500 block">Jelajahi persebaran spasial & klaster &rarr;</span>
                    </div>
                </a>
            </div>
        </div>

        <!-- Horizontal Category Pills Bar -->
        <div class="mt-8 pt-6 border-t border-[#DCE7F2]/80 flex items-center gap-2 overflow-x-auto pb-2 scrollbar-none">
            <a href="{{ route('public.list', request()->except('category', 'page')) }}" 
                class="px-4 py-2 rounded-full text-xs font-bold whitespace-nowrap transition-all {{ !request('category') ? 'bg-[#1E5AA8] text-white shadow-sm shadow-[#1E5AA8]/25' : 'bg-white text-slate-600 border border-[#DCE7F2] hover:border-[#1E5AA8] hover:text-[#1E5AA8]' }}">
                Semua Kategori ({{ $categories->sum('umkms_count') }})
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('public.list', array_merge(request()->except('page'), ['category' => $cat->id])) }}" 
                    class="px-4 py-2 rounded-full text-xs font-bold whitespace-nowrap transition-all {{ request('category') == $cat->id ? 'bg-[#1E5AA8] text-white shadow-sm shadow-[#1E5AA8]/25' : 'bg-white text-slate-600 border border-[#DCE7F2] hover:border-[#1E5AA8] hover:text-[#1E5AA8]' }}">
                    {{ $cat->name }} ({{ $cat->umkms_count }})
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- ========================================================================= -->
<!-- FILTER SEARCH & CONTROLS SECTION                                          -->
<!-- ========================================================================= -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-6 relative z-20">
    <div class="bg-white p-5 rounded-2xl border border-[#DCE7F2] shadow-[0_10px_30px_rgba(11,42,74,0.06)]">
        <form method="GET" action="{{ route('public.list') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
            
            <!-- Search Keyword Input (Span 4) -->
            <div class="lg:col-span-4">
                <label for="search" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Cari Usaha / Produk</label>
                <div class="relative">
                    <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Ketik nama UMKM, produk, atau alamat..."
                        class="w-full h-11 pl-10 pr-4 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1E5AA8] focus:bg-white transition">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
            </div>

            <!-- Filter Kategori Dropdown (Span 3) -->
            <div class="lg:col-span-3">
                <label for="category" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Kategori Usaha</label>
                <select name="category" id="category" 
                    class="w-full h-11 px-3 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-700 font-medium focus:outline-none focus:ring-2 focus:ring-[#1E5AA8] focus:bg-white transition">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Segmentasi Klaster K-Modes (Span 3) -->
            <div class="lg:col-span-3">
                <label for="cluster" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">
                    Klaster K-Modes
                </label>
                <select name="cluster" id="cluster" 
                    class="w-full h-11 px-3 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-700 font-medium focus:outline-none focus:ring-2 focus:ring-[#1E5AA8] focus:bg-white transition">
                    <option value="">Semua Klaster</option>
                    @foreach($clusters as $c)
                        <option value="{{ $c }}" {{ request('cluster') == $c ? 'selected' : '' }}>
                            {{ $c }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Action Buttons (Span 2) -->
            <div class="lg:col-span-2 flex items-end gap-2">
                <button type="submit" class="flex-1 h-11 rounded-xl bg-[#1E5AA8] hover:bg-[#164785] text-white font-bold text-xs sm:text-sm shadow-md shadow-[#1E5AA8]/20 flex items-center justify-center gap-1.5 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                    <span>Filter</span>
                </button>

                @if(request()->hasAny(['search', 'category', 'cluster', 'scale']))
                    <a href="{{ route('public.list') }}" title="Hapus Filter" 
                        class="h-11 px-3 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-600 flex items-center justify-center text-xs font-semibold transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <!-- Active Filter Tags (If any) -->
        @if(request()->hasAny(['search', 'category', 'cluster', 'scale']))
            <div class="mt-4 pt-3 border-t border-slate-100 flex flex-wrap items-center gap-2 text-xs">
                <span class="text-slate-400 font-semibold">Filter aktif:</span>
                
                @if(request('search'))
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#EAF3FB] text-[#1E5AA8] font-medium border border-[#DCE7F2]">
                        Kata kunci: "<strong>{{ request('search') }}</strong>"
                        <a href="{{ route('public.list', request()->except('search', 'page')) }}" class="hover:text-red-500 font-bold ml-1">&times;</a>
                    </span>
                @endif

                @if(request('category'))
                    @php $catObj = $categories->firstWhere('id', request('category')); @endphp
                    @if($catObj)
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#EAF3FB] text-[#1E5AA8] font-medium border border-[#DCE7F2]">
                            Kategori: <strong>{{ $catObj->name }}</strong>
                            <a href="{{ route('public.list', request()->except('category', 'page')) }}" class="hover:text-red-500 font-bold ml-1">&times;</a>
                        </span>
                    @endif
                @endif

                @if(request('cluster'))
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 font-medium border border-emerald-200">
                        Klaster: <strong>{{ request('cluster') }}</strong>
                        <a href="{{ route('public.list', request()->except('cluster', 'page')) }}" class="hover:text-red-500 font-bold ml-1">&times;</a>
                    </span>
                @endif

                <a href="{{ route('public.list') }}" class="text-[#1E5AA8] hover:underline font-bold text-xs ml-auto">
                    Hapus Semua Filter
                </a>
            </div>
        @endif
    </div>
</section>

<!-- ========================================================================= -->
<!-- MAIN CARDS DIRECTORY GRID                                                 -->
<!-- ========================================================================= -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <!-- Result Header Counter -->
    <div class="flex items-center justify-between mb-8 pb-3 border-b border-slate-200/80">
        <p class="text-xs sm:text-sm text-slate-500">
            Menemukan <span class="font-extrabold text-[#0B2A4A]">{{ $umkms->total() }}</span> unit usaha terdaftar di Kelurahan Dermo
        </p>

        <span class="text-xs text-slate-400 hidden sm:inline">
            Halaman {{ $umkms->currentPage() }} dari {{ $umkms->lastPage() }}
        </span>
    </div>

    <!-- Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
        @forelse($umkms as $umkm)
            <div class="bg-white rounded-[26px] border border-[#E2EDF9] shadow-[0_8px_30px_rgba(11,42,74,0.04)] hover:shadow-[0_20px_40px_rgba(11,42,74,0.09)] hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between group overflow-hidden">
                
                <div>
                    <!-- Card Image Thumbnail -->
                    <div class="relative aspect-[16/10] bg-slate-900 overflow-hidden">
                        @if($umkm->photo_path)
                            <img src="{{ asset('storage/' . $umkm->photo_path) }}" alt="{{ $umkm->name }}" 
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        @else
                            <div class="w-full h-full bg-gradient-to-tr from-[#0B2A4A] via-[#1E5AA8] to-[#4FA3E0] flex flex-col items-center justify-center text-white p-6 text-center">
                                <span class="text-4xl font-serif font-black tracking-wider text-white/90">
                                    {{ strtoupper(substr($umkm->name, 0, 1)) }}
                                </span>
                                <span class="text-xs font-semibold text-sky-200 mt-1 line-clamp-1">
                                    {{ $umkm->category?->name ?? 'UMKM Desa Dermo' }}
                                </span>
                            </div>
                        @endif

                        <!-- Gradient Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-black/20 pointer-events-none"></div>

                        <!-- Top Floating Badges -->
                        <div class="absolute top-3.5 left-3.5 flex flex-wrap gap-1.5 z-10">
                            <!-- Category Badge -->
                            <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-white/95 backdrop-blur-md text-[#0B2A4A] shadow-sm">
                                {{ $umkm->category?->name ?? 'Umum' }}
                            </span>
                        </div>

                        <!-- Cluster Tag (Top Right) -->
                        @if($umkm->latestClusterAssignment)
                            @php
                                $cLabel = $umkm->latestClusterAssignment->cluster_label;
                                $badgeColor = 'bg-[#1E5AA8]';
                                if (str_contains($cLabel, 'Klaster 2')) $badgeColor = 'bg-[#0B2A4A]';
                                elseif (str_contains($cLabel, 'Klaster 3')) $badgeColor = 'bg-[#059669]';
                            @endphp
                            <div class="absolute top-3.5 right-3.5 z-10">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider {{ $badgeColor }} text-white shadow-sm backdrop-blur-md">
                                    {{ str_starts_with($cLabel, 'Klaster') ? explode('(', $cLabel)[0] : $cLabel }}
                                </span>
                            </div>
                        @endif

                        <!-- Product Type Pill (Bottom Left on Image) -->
                        @if($umkm->product_type_label)
                            <div class="absolute bottom-3 left-3.5 z-10">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-slate-950/75 backdrop-blur-md text-sky-200">
                                    🏷️ {{ $umkm->product_type_label }}
                                </span>
                            </div>
                        @endif
                    </div>

                    <!-- Card Body Content -->
                    <div class="p-6">
                        <!-- UMKM Title -->
                        <h2 class="font-serif-title text-xl font-bold text-[#0B2A4A] group-hover:text-[#1E5AA8] transition-colors leading-snug line-clamp-1">
                            <a href="{{ route('public.detail', $umkm->slug) }}">
                                {{ $umkm->name }}
                            </a>
                        </h2>

                        <!-- Description Snippet -->
                        <p class="text-xs text-slate-500 mt-2 line-clamp-2 leading-relaxed">
                            {{ $umkm->description ?? 'Unit usaha binaan Kelurahan Dermo dengan produk dan pelayanan unggulan masyarakat lokal.' }}
                        </p>

                        <!-- 5 Atribut K-Modes Mini Highlights -->
                        <div class="mt-4 p-3 rounded-2xl bg-[#F6F9FD] border border-[#E2EDF9] space-y-1.5 text-[11px]">
                            <div class="flex items-center justify-between text-slate-600">
                                <span class="text-slate-400 font-medium">Jangkauan Pasar:</span>
                                <span class="font-bold text-[#0B2A4A]">
                                    {{ $umkm->market_reach_label ?? ucfirst($umkm->market_reach ?? 'Lokal') }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between text-slate-600">
                                <span class="text-slate-400 font-medium">Layanan:</span>
                                <span class="font-semibold text-slate-700">
                                    {{ $umkm->service_type_label ?? ucfirst($umkm->service_type ?? 'Offline') }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between text-slate-600">
                                <span class="text-slate-400 font-medium">Legalitas:</span>
                                <span class="font-semibold text-emerald-700">
                                    {{ $umkm->business_legality_label ?? 'Terverifikasi' }}
                                </span>
                            </div>
                        </div>

                        <!-- Address -->
                        <div class="flex items-start gap-2 mt-4 text-xs text-slate-500">
                            <svg class="w-4 h-4 text-[#1E5AA8] flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="line-clamp-1">{{ $umkm->address }}</span>
                        </div>
                    </div>
                </div>

                <!-- Card Footer Bar -->
                <div class="px-6 py-4 bg-slate-50/70 border-t border-[#F0F4F9] flex items-center justify-between gap-2">
                    <!-- WhatsApp Quick Chat -->
                    @if($umkm->public_phone)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $umkm->public_phone) }}" target="_blank"
                            class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-600 hover:text-emerald-700 transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                            <span>WhatsApp</span>
                        </a>
                    @else
                        <span class="text-[11px] text-slate-400 font-medium">Pelayanan Toko</span>
                    @endif

                    <!-- Detail & Location CTA -->
                    <a href="{{ route('public.detail', $umkm->slug) }}" 
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-[#EAF3FB] hover:bg-[#1E5AA8] text-[#1E5AA8] hover:text-white text-xs font-bold transition-all shadow-xs">
                        <span>Rincian & Peta</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>

            </div>
        @empty
            <!-- Empty State -->
            <div class="col-span-full py-20 px-4 text-center bg-white rounded-3xl border border-[#DCE7F2] shadow-sm">
                <div class="w-16 h-16 rounded-3xl bg-[#EAF3FB] text-[#1E5AA8] flex items-center justify-center mx-auto mb-4 font-bold">
                    <svg class="w-8 h-8 text-[#1E5AA8]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="font-serif-title text-2xl font-bold text-[#0B2A4A]">Tidak Ada UMKM Ditemukan</h3>
                <p class="text-xs sm:text-sm text-slate-500 mt-1.5 max-w-md mx-auto leading-relaxed">
                    Kami tidak menemukan unit usaha yang cocok dengan kriteria pencarian atau filter yang Anda pilih.
                </p>
                <div class="mt-6 flex items-center justify-center gap-3">
                    <a href="{{ route('public.list') }}" 
                        class="px-5 py-2.5 rounded-full bg-[#1E5AA8] hover:bg-[#164785] text-white text-xs font-bold shadow-md shadow-[#1E5AA8]/20 transition">
                        Reset Semua Filter
                    </a>
                    <a href="{{ route('public.map') }}" 
                        class="px-5 py-2.5 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                        Buka Peta Spasial
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($umkms->hasPages())
        <div class="mt-14 pt-6 border-t border-slate-200/80">
            {{ $umkms->links() }}
        </div>
    @endif
</section>
@endsection
