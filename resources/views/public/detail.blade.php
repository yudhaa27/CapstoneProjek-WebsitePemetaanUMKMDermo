@extends('layouts.app')

@section('title', $umkm->name . ' - Potensi UMKM Kelurahan Dermo')

@section('content')
@php
    // Prepare multi-image gallery slides for UMKM
    $gallery = [];
    if ($umkm->photo_path) {
        $gallery[] = [
            'src' => asset('storage/' . $umkm->photo_path),
            'caption' => 'Foto Gerai / Dokumentasi Utama ' . $umkm->name,
            'tag' => 'FOTO UTAMA'
        ];
    }

    // Contextual secondary product & workshop gallery slides
    $catLower = strtolower($umkm->category?->name ?? '');
    $nameLower = strtolower($umkm->name);

    if (str_contains($catLower, 'batik') || str_contains($nameLower, 'batik')) {
        $gallery[] = [
            'src' => asset('images/batik-product-1.jpg'),
            'caption' => 'Koleksi Batik Tulis & Cap Motif Khas Kelurahan Dermo',
            'tag' => 'KATALOG KARYA'
        ];
        $gallery[] = [
            'src' => asset('images/village-canting.jpg'),
            'caption' => 'Presisi Kriya Canting Tulis Menggunakan Malam Tradisional',
            'tag' => 'PROSES PEMBUATAN'
        ];
        $gallery[] = [
            'src' => asset('images/village-drying.jpg'),
            'caption' => 'Pengeringan Alami Sinar Surya & Pewarnaan Alami Dedaunan',
            'tag' => 'WORKSHOP KRIYA'
        ];
    } elseif (str_contains($catLower, 'kuliner') || str_contains($nameLower, 'tahu') || str_contains($nameLower, 'pecel') || str_contains($nameLower, 'kopi') || str_contains($nameLower, 'sambal') || str_contains($nameLower, 'cenil')) {
        $gallery[] = [
            'src' => asset('images/village-tour.jpg'),
            'caption' => 'Interaksi Hangat Bersama Pembeli & Wisatawan Desa',
            'tag' => 'LAYANAN PELANGGAN'
        ];
        $gallery[] = [
            'src' => asset('images/village-elders.jpg'),
            'caption' => 'Resep Olahan Tradisional Turun-Temurun Tiga Generasi',
            'tag' => 'WARISAN RESEP'
        ];
        $gallery[] = [
            'src' => asset('images/village-culture.jpg'),
            'caption' => 'Keikutsertaan dalam Bazar & Pameran Budaya Dermo',
            'tag' => 'DOKUMENTASI USAHA'
        ];
    } else {
        $gallery[] = [
            'src' => asset('images/batik-product-2.jpg'),
            'caption' => 'Display Karya & Produk Unggulan Bernilai Estetika Tinggi',
            'tag' => 'PRODUK UNGGULAN'
        ];
        $gallery[] = [
            'src' => asset('images/village-tour.jpg'),
            'caption' => 'Aktivitas Tempat Kerja & Suasana Operasional Unit Usaha',
            'tag' => 'TEMPAT PRODUKSI'
        ];
        $gallery[] = [
            'src' => asset('images/village-elders.jpg'),
            'caption' => 'Kerukunan & Paguyuban Pelaku Usaha Kelurahan Dermo',
            'tag' => 'PAGUYUBAN DESA'
        ];
    }

    if (empty($gallery)) {
        $gallery[] = [
            'src' => asset('images/batik-product-1.jpg'),
            'caption' => 'Dokumentasi Galeri Usaha Kelurahan Dermo',
            'tag' => 'DOKUMENTASI'
        ];
    }
@endphp

<!-- Breadcrumbs Bar -->
<div class="bg-white border-b border-[#DCE7F2]/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5">
        <nav class="flex items-center gap-2 text-xs text-slate-500">
            <a href="{{ route('public.home') }}" class="hover:text-[#1E5AA8] font-medium transition">Beranda</a>
            <span class="text-slate-300">/</span>
            <a href="{{ route('public.list') }}" class="hover:text-[#1E5AA8] font-medium transition">Katalog UMKM</a>
            <span class="text-slate-300">/</span>
            <span class="text-[#0B2A4A] font-bold truncate">{{ $umkm->name }}</span>
        </nav>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-12">
    <!-- ========================================================================= -->
    <!-- MAIN DETAIL CARD (HERO SLIDER + SPECIFICATIONS)                           -->
    <!-- ========================================================================= -->
    <div class="bg-white rounded-[32px] border border-[#DCE7F2] shadow-[0_12px_40px_rgba(11,42,74,0.06)] overflow-hidden">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-0">
            
            <!-- LEFT COLUMN: INTERACTIVE IMAGE CAROUSEL / SLIDER (Span 6) -->
            <div class="lg:col-span-6 p-6 sm:p-8 bg-[#F6F9FD] border-b lg:border-b-0 lg:border-r border-[#DCE7F2] flex flex-col justify-between">
                <div>
                    <!-- Main Image Window Container -->
                    <div class="relative aspect-[4/3] rounded-[24px] overflow-hidden bg-slate-900 shadow-md group">
                        
                        <!-- Slides Loop -->
                        @foreach($gallery as $index => $item)
                            <div class="detail-slide-item absolute inset-0 transition-opacity duration-500 ease-in-out {{ $index === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0 pointer-events-none' }}"
                                data-index="{{ $index }}"
                                data-caption="{{ $item['caption'] }}"
                                data-tag="{{ $item['tag'] }}">
                                <img src="{{ $item['src'] }}" alt="{{ $item['caption'] }}" 
                                    class="w-full h-full object-cover">
                                
                                <!-- Dark Gradient Overlay for Caption readability -->
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-black/20 pointer-events-none"></div>
                            </div>
                        @endforeach

                        <!-- Top Floating Badges Overlay -->
                        <div class="absolute top-4 left-4 z-20 flex flex-wrap items-center gap-2">
                            <!-- Category Badge -->
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-white/95 backdrop-blur-md text-[#0B2A4A] shadow-sm">
                                {{ $umkm->category?->name ?? 'Kategori Umum' }}
                            </span>
                            <!-- Dynamic Tag Badge -->
                            <span id="slide-tag-badge" class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-[#0B2A4A]/90 text-white shadow-sm backdrop-blur-md">
                                {{ $gallery[0]['tag'] }}
                            </span>
                        </div>

                        <!-- Slide Counter Indicator (Top Right) -->
                        <div class="absolute top-4 right-4 z-20">
                            <span id="slide-counter-badge" class="px-3 py-1 rounded-full text-xs font-bold bg-slate-950/75 backdrop-blur-md text-white shadow-sm">
                                1 / {{ count($gallery) }}
                            </span>
                        </div>

                        <!-- Previous & Next Chevron Buttons -->
                        <button type="button" id="btn-slide-prev" aria-label="Slide Sebelumnya"
                            class="absolute left-3.5 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-white/85 hover:bg-white text-slate-800 flex items-center justify-center shadow-lg backdrop-blur-md hover:scale-105 transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                        </button>
                        <button type="button" id="btn-slide-next" aria-label="Slide Berikutnya"
                            class="absolute right-3.5 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-white/85 hover:bg-white text-slate-800 flex items-center justify-center shadow-lg backdrop-blur-md hover:scale-105 transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                        </button>

                        <!-- Bottom Slide Caption Bar -->
                        <div class="absolute bottom-4 inset-x-4 z-20">
                            <p id="slide-caption-text" class="text-xs font-medium text-slate-100 bg-slate-950/60 backdrop-blur-md px-3.5 py-2 rounded-xl border border-white/10 line-clamp-1">
                                {{ $gallery[0]['caption'] }}
                            </p>
                        </div>
                    </div>

                    <!-- Thumbnails Row (Mini Carousel) -->
                    <div class="mt-4 flex items-center gap-3 overflow-x-auto pb-1 scrollbar-none">
                        @foreach($gallery as $idx => $thumb)
                            <button type="button" onclick="goToSlide({{ $idx }})" 
                                class="detail-thumb-btn relative w-20 sm:w-24 aspect-[4/3] rounded-xl overflow-hidden bg-slate-900 border-2 transition-all flex-shrink-0 {{ $idx === 0 ? 'border-[#1E5AA8] ring-4 ring-[#1E5AA8]/20 scale-102' : 'border-transparent opacity-60 hover:opacity-100' }}">
                                <img src="{{ $thumb['src'] }}" alt="Thumbnail {{ $idx + 1 }}" class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Footer Hint -->
                <div class="mt-4 pt-3 border-t border-[#E2EDF9] flex items-center justify-between text-[11px] text-slate-500">
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-[#1E5AA8]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Galeri Dokumentasi & Produk
                    </span>
                    <span class="text-slate-400">Klik thumbnail untuk berpindah slide</span>
                </div>
            </div>

            <!-- RIGHT COLUMN: DETAILED SPECIFICATIONS & PROFILES (Span 6) -->
            <div class="lg:col-span-6 p-7 sm:p-10 flex flex-col justify-between space-y-6">
                <div class="space-y-5">
                    
                    <!-- Cluster & Attribute Header Badges -->
                    <div class="flex flex-wrap items-center gap-2">
                        @if($umkm->latestClusterAssignment)
                            @php
                                $cLabel = $umkm->latestClusterAssignment->cluster_label;
                                $clusterThemeBg = 'bg-[#1E5AA8]';
                                if (str_contains($cLabel, 'Klaster 2')) $clusterThemeBg = 'bg-[#0B2A4A]';
                                elseif (str_contains($cLabel, 'Klaster 3')) $clusterThemeBg = 'bg-[#059669]';
                            @endphp
                            <span class="px-3.5 py-1 rounded-full text-xs font-extrabold {{ $clusterThemeBg }} text-white shadow-sm flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-white/80 animate-ping"></span>
                                {{ $cLabel }}
                            </span>
                        @endif

                        @if($umkm->product_type_label)
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#EAF3FB] text-[#1E5AA8] border border-[#DCE7F2]">
                                🏷️ {{ $umkm->product_type_label }}
                            </span>
                        @endif

                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700 capitalize">
                            Skala: {{ $umkm->business_scale }}
                        </span>
                    </div>

                    <!-- UMKM Name -->
                    <div>
                        <h1 class="font-serif-title text-3xl sm:text-4xl font-bold text-[#0B2A4A] tracking-tight leading-tight">
                            {{ $umkm->name }}
                        </h1>
                        <span class="text-xs font-medium text-slate-400 mt-1 block">
                            Unit Usaha Terdaftar Kelurahan Dermo, Kec. Mojoroto, Kota Kediri
                        </span>
                    </div>

                    <!-- Description Text -->
                    <div class="text-sm text-slate-600 leading-relaxed space-y-1.5 pt-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-[#1E5AA8] block">Profil & Deskripsi Usaha</span>
                        <p class="leading-relaxed">
                            {{ $umkm->description ?? 'Unit usaha warga Kelurahan Dermo yang berkomitmen memberikan kualitas terbaik dengan memadukan keahlian kriya tangan, standar mutu prima, dan kearifan lokal Nusantara.' }}
                        </p>
                    </div>

                    <!-- 5-Atribut K-Modes Specifications Grid -->
                    <div class="pt-4 border-t border-[#E2EDF9]">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-500 block mb-3">
                            Karakteristik & Variabel Analisis K-Modes
                        </span>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                            <!-- 1. Jangkauan Pasar -->
                            <div class="p-3.5 rounded-2xl bg-[#F6F9FD] border border-[#E2EDF9]">
                                <span class="text-slate-400 font-bold block uppercase text-[10px]">1. Jangkauan Pasar</span>
                                <span class="text-[#0B2A4A] font-extrabold mt-1 block text-sm">
                                    🌐 {{ $umkm->market_reach_label ?? 'Lokal' }}
                                </span>
                            </div>

                            <!-- 2. Jenis Layanan -->
                            <div class="p-3.5 rounded-2xl bg-[#F6F9FD] border border-[#E2EDF9]">
                                <span class="text-slate-400 font-bold block uppercase text-[10px]">2. Jenis Pelayanan</span>
                                <span class="text-[#0B2A4A] font-extrabold mt-1 block text-sm">
                                    🛒 {{ $umkm->service_type_label ?? 'Offline' }}
                                </span>
                            </div>

                            <!-- 3. Legalitas Usaha -->
                            <div class="p-3.5 rounded-2xl bg-[#F6F9FD] border border-[#E2EDF9]">
                                <span class="text-slate-400 font-bold block uppercase text-[10px]">3. Status Legalitas</span>
                                <span class="font-bold mt-1 inline-flex items-center gap-1.5 text-sm {{ $umkm->business_legality === 'memiliki_legalitas' ? 'text-emerald-700' : 'text-slate-700' }}">
                                    <span class="w-2 h-2 rounded-full {{ $umkm->business_legality === 'memiliki_legalitas' ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                    {{ $umkm->business_legality_label ?? 'Belum terverifikasi' }}
                                </span>
                            </div>

                            <!-- 4. Status Kepemilikan -->
                            <div class="p-3.5 rounded-2xl bg-[#F6F9FD] border border-[#E2EDF9]">
                                <span class="text-slate-400 font-bold block uppercase text-[10px]">4. Status Kepemilikan</span>
                                <span class="text-[#0B2A4A] font-extrabold mt-1 block text-sm">
                                    🏠 {{ $umkm->ownership_status_label ?? 'Milik Sendiri' }}
                                </span>
                            </div>
                        </div>

                        <!-- Address & Contact Info -->
                        <div class="mt-3 p-4 rounded-2xl bg-[#F6F9FD] border border-[#E2EDF9] space-y-2 text-xs">
                            <div class="flex items-start gap-2.5 text-slate-600">
                                <svg class="w-4 h-4 text-[#1E5AA8] flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <div>
                                    <span class="text-slate-400 font-bold uppercase text-[10px] block">Alamat Fisik:</span>
                                    <span class="font-medium text-[#0B2A4A]">{{ $umkm->address }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Call to Action Buttons -->
                <div class="pt-6 border-t border-[#E2EDF9] flex flex-wrap items-center gap-3">
                    @if($umkm->public_phone)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $umkm->public_phone) }}?text=Halo%20{{ urlencode($umkm->name) }},%20saya%20melihat%20produk/usaha%20Anda%20di%20Website%20Pemetaan%20UMKM%20Kelurahan%20Dermo." target="_blank"
                            class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm shadow-md shadow-emerald-600/25 transition-all transform hover:-translate-y-0.5">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                            <span>Hubungi via WhatsApp</span>
                        </a>
                    @endif

                    <a href="#lokasi-peta" class="inline-flex items-center gap-2 px-5 py-3.5 rounded-2xl bg-[#EAF3FB] hover:bg-[#1E5AA8] text-[#1E5AA8] hover:text-white font-bold text-xs sm:text-sm transition-all shadow-xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>Lihat Lokasi di Peta</span>
                    </a>

                    <a href="{{ route('public.list') }}" class="inline-flex items-center gap-1.5 px-4 py-3.5 rounded-2xl border border-[#DCE7F2] text-slate-600 hover:text-[#0B2A4A] hover:bg-slate-50 font-bold text-xs sm:text-sm transition">
                        <span>&larr; Kembali ke Katalog</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- INTERACTIVE MAP LOCATION SECTION                                          -->
    <!-- ========================================================================= -->
    @if($umkm->latitude && $umkm->longitude)
        <div id="lokasi-peta" class="bg-white p-7 sm:p-10 rounded-[32px] border border-[#DCE7F2] shadow-[0_10px_30px_rgba(11,42,74,0.05)] space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#1E5AA8] block">Sistem Informasi Geografis</span>
                    <h2 class="font-serif-title text-2xl font-bold text-[#0B2A4A] mt-0.5">Lokasi Geospasial Pada Peta</h2>
                    <p class="text-xs text-slate-500 mt-1">Koordinat: <span class="font-mono text-slate-700">{{ $umkm->latitude }}, {{ $umkm->longitude }}</span> (Kelurahan Dermo, Kec. Mojoroto, Kota Kediri)</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="https://www.google.com/maps/search/?api=1&query={{ $umkm->latitude }},{{ $umkm->longitude }}" target="_blank"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                        <span>Buka di Google Maps</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                    <a href="{{ route('public.map') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#1E5AA8] hover:bg-[#164785] text-white text-xs font-bold transition shadow-sm">
                        <span>Peta Lengkap SIG &rarr;</span>
                    </a>
                </div>
            </div>

            <!-- Leaflet Container -->
            <div id="umkm-location-map" class="w-full h-96 rounded-2xl border border-slate-200 overflow-hidden shadow-inner"></div>
        </div>
    @endif

    <!-- ========================================================================= -->
    <!-- RELATED BUSINESSES IN SAME CATEGORY                                       -->
    <!-- ========================================================================= -->
    @if($relatedUmkms->count() > 0)
        <div class="space-y-6 pt-4">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#1E5AA8] block">Rekomendasi Lainnya</span>
                    <h2 class="font-serif-title text-2xl font-bold text-[#0B2A4A] mt-0.5">Usaha Serupa di Kelurahan Dermo</h2>
                </div>
                <a href="{{ route('public.list', ['category' => $umkm->category_id]) }}" class="text-xs font-bold text-[#1E5AA8] hover:underline flex items-center gap-1">
                    <span>Lihat Semua {{ $umkm->category?->name }}</span>
                    <span>&rarr;</span>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                @foreach($relatedUmkms as $rel)
                    <div class="bg-white rounded-3xl border border-[#DCE7F2] shadow-sm hover:shadow-md hover:-translate-y-1 transition-all overflow-hidden flex flex-col justify-between group">
                        <div>
                            <div class="aspect-[16/10] bg-slate-900 overflow-hidden relative">
                                @if($rel->photo_path)
                                    <img src="{{ asset('storage/' . $rel->photo_path) }}" alt="{{ $rel->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                @else
                                    <div class="w-full h-full bg-gradient-to-tr from-[#0B2A4A] to-[#1E5AA8] flex items-center justify-center text-white font-serif text-2xl font-bold">
                                        {{ strtoupper(substr($rel->name, 0, 1)) }}
                                    </div>
                                @endif
                                <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-white/95 text-[#0B2A4A]">
                                    {{ $rel->category?->name }}
                                </span>
                            </div>
                            <div class="p-5">
                                <h3 class="font-serif-title text-lg font-bold text-[#0B2A4A] group-hover:text-[#1E5AA8] transition line-clamp-1">
                                    {{ $rel->name }}
                                </h3>
                                <p class="text-xs text-slate-500 mt-1 line-clamp-2 leading-relaxed">
                                    {{ $rel->description ?? $rel->address }}
                                </p>
                            </div>
                        </div>

                        <div class="px-5 py-3.5 bg-slate-50/70 border-t border-slate-100 flex items-center justify-between text-xs">
                            <span class="text-slate-400 font-medium capitalize">Skala: {{ $rel->business_scale }}</span>
                            <a href="{{ route('public.detail', $rel->slug) }}" class="font-bold text-[#1E5AA8] hover:underline flex items-center gap-1">
                                <span>Lihat Profil</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    // ==========================================
    // DETAIL IMAGE CAROUSEL / SLIDER LOGIC
    // ==========================================
    let currentSlide = 0;
    const slides = document.querySelectorAll('.detail-slide-item');
    const thumbs = document.querySelectorAll('.detail-thumb-btn');
    const counterBadge = document.getElementById('slide-counter-badge');
    const captionText = document.getElementById('slide-caption-text');
    const tagBadge = document.getElementById('slide-tag-badge');
    const totalSlides = slides.length;

    function goToSlide(index) {
        if (totalSlides === 0) return;
        if (index < 0) index = totalSlides - 1;
        if (index >= totalSlides) index = 0;
        currentSlide = index;

        slides.forEach((sl, idx) => {
            if (idx === currentSlide) {
                sl.classList.remove('opacity-0', 'pointer-events-none');
                sl.classList.add('opacity-100');
            } else {
                sl.classList.add('opacity-0', 'pointer-events-none');
                sl.classList.remove('opacity-100');
            }
        });

        thumbs.forEach((th, idx) => {
            if (idx === currentSlide) {
                th.classList.add('border-[#1E5AA8]', 'ring-4', 'ring-[#1E5AA8]/20', 'scale-102');
                th.classList.remove('border-transparent', 'opacity-60');
            } else {
                th.classList.remove('border-[#1E5AA8]', 'ring-4', 'ring-[#1E5AA8]/20', 'scale-102');
                th.classList.add('border-transparent', 'opacity-60');
            }
        });

        if (counterBadge) counterBadge.textContent = `${currentSlide + 1} / ${totalSlides}`;
        if (captionText && slides[currentSlide]) captionText.textContent = slides[currentSlide].dataset.caption || '';
        if (tagBadge && slides[currentSlide]) tagBadge.textContent = slides[currentSlide].dataset.tag || '';
    }

    document.getElementById('btn-slide-prev')?.addEventListener('click', function () {
        goToSlide(currentSlide - 1);
    });

    document.getElementById('btn-slide-next')?.addEventListener('click', function () {
        goToSlide(currentSlide + 1);
    });

    // Keyboard Arrow navigation for slider
    document.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowLeft') goToSlide(currentSlide - 1);
        if (e.key === 'ArrowRight') goToSlide(currentSlide + 1);
    });

    // ==========================================
    // LEAFLET MAP INITIALIZATION
    // ==========================================
    @if($umkm->latitude && $umkm->longitude)
        document.addEventListener('DOMContentLoaded', function () {
            const lat = {{ $umkm->latitude }};
            const lng = {{ $umkm->longitude }};
            const map = L.map('umkm-location-map').setView([lat, lng], 16);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            // Custom Themed Cluster Pin
            const customIcon = L.divIcon({
                className: 'custom-detail-pin',
                html: `
                    <div style="background-color: #1E5AA8; width: 34px; height: 34px; border-radius: 50% 50% 50% 0; transform: rotate(-45deg); display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 14px rgba(11,42,74,0.35); border: 2.5px solid #ffffff;">
                        <span style="transform: rotate(45deg); color: #ffffff; font-size: 11px; font-weight: 800; font-family: sans-serif;">📍</span>
                    </div>
                `,
                iconSize: [34, 34],
                iconAnchor: [17, 34],
                popupAnchor: [0, -32]
            });

            L.marker([lat, lng], { icon: customIcon })
                .addTo(map)
                .bindPopup(`
                    <div class="p-1 max-w-xs text-slate-800">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#1E5AA8]">{{ $umkm->category?->name }}</span>
                        <h4 class="font-bold text-sm text-[#0B2A4A] mt-0.5">{{ $umkm->name }}</h4>
                        <p class="text-xs text-slate-500 mt-1">{{ $umkm->address }}</p>
                    </div>
                `)
                .openPopup();
        });
    @endif
</script>
@endpush
