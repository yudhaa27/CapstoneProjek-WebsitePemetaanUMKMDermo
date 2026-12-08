@extends('layouts.app')

@section('title', 'Warisan Luhur, Sentuhan Masa Depan - Batik & UMKM Desa Dermo')

@push('styles')
<style>
    /* =============================================
       ANIMATION KEYFRAMES
    ============================================= */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(32px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes fadeInLeft {
        from { opacity: 0; transform: translateX(-32px); }
        to   { opacity: 1; transform: translateX(0); }
    }
    @keyframes fadeInRight {
        from { opacity: 0; transform: translateX(32px); }
        to   { opacity: 1; transform: translateX(0); }
    }
    @keyframes fadeIn {
        from { opacity: 0; }
        to   { opacity: 1; }
    }
    @keyframes scaleIn {
        from { opacity: 0; transform: scale(0.88); }
        to   { opacity: 1; transform: scale(1); }
    }
    @keyframes floatBadge {
        0%, 100% { transform: translateY(0px); }
        50%       { transform: translateY(-6px); }
    }
    @keyframes pulseRing {
        0%   { box-shadow: 0 0 0 0 rgba(30, 90, 168, 0.25); }
        70%  { box-shadow: 0 0 0 10px rgba(30, 90, 168, 0); }
        100% { box-shadow: 0 0 0 0 rgba(30, 90, 168, 0); }
    }
    @keyframes shimmer {
        0%   { background-position: -200% center; }
        100% { background-position: 200% center; }
    }

    /* =============================================
       ANIMATE-ON-SCROLL BASE CLASSES
       Elements start invisible; JS adds .is-visible
    ============================================= */
    .anim-fade-up,
    .anim-fade-left,
    .anim-fade-right,
    .anim-scale-in,
    .anim-fade-in {
        opacity: 0;
        will-change: opacity, transform;
    }
    .anim-fade-up    { transform: translateY(32px); }
    .anim-fade-left  { transform: translateX(-32px); }
    .anim-fade-right { transform: translateX(32px); }
    .anim-scale-in   { transform: scale(0.88); }

    .anim-fade-up.is-visible    { animation: fadeInUp   0.65s cubic-bezier(0.22,1,0.36,1) both; }
    .anim-fade-left.is-visible  { animation: fadeInLeft 0.65s cubic-bezier(0.22,1,0.36,1) both; }
    .anim-fade-right.is-visible { animation: fadeInRight 0.65s cubic-bezier(0.22,1,0.36,1) both; }
    .anim-scale-in.is-visible   { animation: scaleIn   0.65s cubic-bezier(0.22,1,0.36,1) both; }
    .anim-fade-in.is-visible    { animation: fadeIn    0.55s ease both; }

    /* Stagger delays for child groups */
    .stagger-children > *:nth-child(1) { animation-delay: 0.05s !important; }
    .stagger-children > *:nth-child(2) { animation-delay: 0.15s !important; }
    .stagger-children > *:nth-child(3) { animation-delay: 0.25s !important; }
    .stagger-children > *:nth-child(4) { animation-delay: 0.35s !important; }
    .stagger-children > *:nth-child(5) { animation-delay: 0.45s !important; }

    /* Delay utilities */
    .anim-delay-100 { animation-delay: 0.1s !important; }
    .anim-delay-200 { animation-delay: 0.2s !important; }
    .anim-delay-300 { animation-delay: 0.3s !important; }
    .anim-delay-400 { animation-delay: 0.4s !important; }
    .anim-delay-500 { animation-delay: 0.5s !important; }
    .anim-delay-600 { animation-delay: 0.6s !important; }

    /* Floating badges */
    .float-badge {
        animation: floatBadge 3.5s ease-in-out infinite;
    }
    .float-badge-alt {
        animation: floatBadge 4.2s ease-in-out infinite;
        animation-delay: -1.5s;
    }

    /* Hero badge pill pulse */
    .hero-pill {
        animation: pulseRing 2.8s ease infinite;
    }

    /* Stat number shimmer on appear */
    .stat-number-shimmer {
        background: linear-gradient(90deg, #0B2A4A 40%, #4FA3E0 50%, #0B2A4A 60%);
        background-size: 200% auto;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        animation: shimmer 1.8s linear;
    }

    /* Section badge hover pop */
    .section-badge {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .section-badge:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 14px rgba(30,90,168,0.18);
    }

    /* CTA card hover lift (enhance existing) */
    .cta-feature-card {
        transition: transform 0.25s ease, background 0.25s ease;
    }
    .cta-feature-card:hover {
        transform: translateX(4px);
        background: rgba(255,255,255,0.15) !important;
    }

    /* Bento gallery item hover */
    .bento-item {
        transition: transform 0.35s cubic-bezier(0.22,1,0.36,1), box-shadow 0.35s ease;
    }
    .bento-item:hover {
        transform: translateY(-4px);
        box-shadow: 0 24px 48px rgba(11,42,74,0.18);
    }

    /* Reduce motion preference */
    @media (prefers-reduced-motion: reduce) {
        .anim-fade-up, .anim-fade-left, .anim-fade-right,
        .anim-scale-in, .anim-fade-in {
            opacity: 1 !important;
            transform: none !important;
            animation: none !important;
        }
        .float-badge, .float-badge-alt, .hero-pill { animation: none !important; }
    }
</style>
@endpush

@section('content')
<!-- ========================================================================= -->
<!-- SECTION 1: HERO SECTION                                                   -->
<!-- ========================================================================= -->
<section class="relative overflow-hidden pt-8 pb-14 lg:pt-14 lg:pb-20 bg-gradient-to-b from-[#F2F7FC] via-[#F6FAFD] to-[#EDF4FA]" id="hero-section">
    <!-- Geometric Intersecting Rings & Diagonal Dashed Line Background SVG -->
    <div class="absolute inset-0 pointer-events-none -z-10 overflow-hidden flex items-center justify-center">
        <svg class="w-full h-full max-w-7xl" viewBox="0 0 1200 650" fill="none" xmlns="http://www.w3.org/2000/svg">
            <line x1="220" y1="20" x2="880" y2="520" stroke="#D3E3F2" stroke-width="1.5" stroke-dasharray="6 6" />
            <ellipse cx="860" cy="280" rx="310" ry="190" stroke="#DBEAFE" stroke-width="1.5" transform="rotate(-15 860 280)" />
            <ellipse cx="835" cy="285" rx="260" ry="260" stroke="#E2EEFC" stroke-width="1.5" />
            <ellipse cx="820" cy="295" rx="200" ry="140" stroke="#CDE1F5" stroke-width="1.2" stroke-dasharray="4 4" transform="rotate(35 820 295)" />
            <ellipse cx="540" cy="340" rx="170" ry="170" stroke="#E5F0FA" stroke-width="1" />
            <circle cx="850" cy="280" r="170" fill="#E2EDF9" filter="blur(75px)" opacity="0.75" />
            <circle cx="200" cy="190" r="140" fill="#EAF3FB" filter="blur(60px)" opacity="0.6" />
        </svg>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
            
            <!-- LEFT COLUMN: Headline, Deskripsi, Tombol Aksi -->
            <div class="lg:col-span-7 space-y-6 text-left anim-fade-left" id="hero-left-col">
                <!-- Capsule Badge Pill -->
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-[#DCE8F5] shadow-[0_2px_8px_-2px_rgba(11,42,74,0.06)] text-[#1E5AA8] text-[11px] font-bold tracking-wider uppercase hero-pill section-badge">
                    <span class="w-2 h-2 rounded-full bg-[#1E5AA8] inline-block"></span>
                    <span>PORTAL RESMI UMKM DESA DERMO</span>
                </div>

                <!-- Main Display Heading (Playfair Serif Font) -->
                <h1 class="font-serif-title text-4xl sm:text-5xl lg:text-[54px] font-bold text-[#0B2A4A] tracking-tight leading-[1.14]">
                    Warisan Luhur, <span class="text-[#4FA3E0] font-serif-title font-medium">Sentuhan</span><br class="hidden sm:inline">
                    <span class="text-[#4FA3E0] font-serif-title font-medium">Masa Depan:</span> Batik Desa<br class="hidden sm:inline">
                    Dermo
                </h1>

                <!-- Subtitle Description (Italic, Authentic) -->
                <p class="italic text-[#4A5E78] text-sm sm:text-base leading-relaxed max-w-xl font-normal pt-1">
                    Menghubungkan 50+ pengrajin batik tulis dan cap tradisional ke pasar global melalui inovasi digital berkelanjutan, presisi kriya tangan, dan nilai filosofis leluhur.
                </p>

                <!-- Action Button Group -->
                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a href="#peta-interaktif" 
                        class="inline-flex items-center gap-2.5 px-7 py-3.5 rounded-full bg-[#1E5AA8] hover:bg-[#164785] active:bg-[#12386a] text-white font-semibold text-sm shadow-[0_10px_25px_-5px_rgba(30,90,168,0.35)] transition-all duration-200 hover:-translate-y-0.5">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>Lihat Peta UMKM</span>
                    </a>

                    <a href="#katalog-karya" 
                        class="inline-flex items-center gap-2.5 px-7 py-3.5 rounded-full bg-white hover:bg-slate-50 border border-slate-200/90 text-[#0B2A4A] font-semibold text-sm shadow-[0_2px_10px_rgba(0,0,0,0.04)] transition-all duration-200 hover:-translate-y-0.5">
                        <svg class="w-4 h-4 text-[#0B2A4A]" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M4 4h7v7H4V4zm10 0h7v7h-7V4zM4 14h7v7H4v-7zm10 0h7v7h-7v-7z"/>
                        </svg>
                        <span>Katalog Batik Unggulan</span>
                    </a>
                </div>
            </div>

            <!-- RIGHT COLUMN: Visual Composition with Hero Frame & Badges -->
            <div class="lg:col-span-5 relative flex justify-center lg:justify-end mt-8 lg:mt-0 anim-fade-right anim-delay-200" id="hero-right-col">
                <div class="relative w-full max-w-[380px] sm:max-w-[420px]">
                    
                    <!-- Floating Badge TOP LEFT: Gerai -->
                    <div class="absolute -top-5 -left-4 sm:-left-7 z-20 bg-white/95 backdrop-blur-md px-4 py-3 rounded-2xl shadow-[0_12px_28px_rgba(11,42,74,0.12)] border border-slate-100 flex items-center gap-3 float-badge">
                        <div class="w-10 h-10 rounded-xl bg-[#EAF3FB] text-[#1E5AA8] flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <div>
                            <span class="text-sm font-extrabold text-[#0B2A4A] block leading-tight">58+ Gerai</span>
                            <span class="text-[11px] text-slate-500 font-medium block leading-tight mt-0.5">100% Pewarna Alami</span>
                        </div>
                    </div>

                    <!-- Main Frame Photo -->
                    <div class="relative rounded-[2rem] overflow-hidden shadow-[0_20px_50px_rgba(11,42,74,0.16)] bg-slate-900 group aspect-[358/363]">
                        <img src="{{ asset('images/hero-artisan.jpg') }}" 
                            alt="Ibu Warsiti Pengrajin Batik Canting Tulis Klasik Desa Dermo" 
                            class="w-full h-full object-cover object-center group-hover:scale-102 transition-transform duration-700 ease-out">
                    </div>

                    <!-- Floating Badge BOTTOM RIGHT: Rating & Ulasan -->
                    <div class="absolute -bottom-5 -right-3 sm:-right-7 z-20 bg-white/95 backdrop-blur-md px-4 py-3 rounded-2xl shadow-[0_15px_35px_rgba(11,42,74,0.14)] border border-slate-100 flex items-center gap-3 float-badge-alt">
                        <div class="w-10 h-10 rounded-xl bg-[#1E5AA8] text-white flex items-center justify-center font-bold flex-shrink-0 shadow-md shadow-blue-800/25">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="flex items-baseline gap-1">
                                <span class="text-base font-extrabold text-[#0B2A4A] leading-none">4.98</span>
                                <span class="text-xs text-slate-400 font-medium leading-none">/ 5.0</span>
                            </div>
                            <span class="text-[10px] text-slate-500 font-medium block mt-1 leading-none">1.2k+ Ulasan Terverifikasi</span>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<!-- ========================================================================= -->
<!-- 4 STATISTIK CLUSTERING & BASIS DATA UMKM                                  -->
<!-- ========================================================================= -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-2 mb-20 relative z-20">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6 stagger-children" id="stats-grid">
        
        <!-- CARD 1: Basis Data UMKM Teranalisis -->
        <div class="bg-white p-6 sm:p-7 rounded-[24px] border border-slate-100 shadow-[0_8px_30px_rgba(11,42,74,0.04)] hover:shadow-[0_16px_36px_rgba(11,42,74,0.08)] hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group anim-fade-up">
            <div class="flex items-center justify-between mb-6">
                <div class="w-12 h-12 rounded-2xl bg-[#EAF3FB] text-[#1E5AA8] flex items-center justify-center transition-colors group-hover:bg-[#1E5AA8] group-hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#EAF3FB] text-[#1E5AA8] text-xs font-semibold">
                    <svg class="w-3.5 h-3.5 text-[#1E5AA8]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    100% Terverifikasi
                </span>
            </div>
            <div>
                <p class="font-serif-title text-4xl sm:text-[42px] font-bold text-[#0B2A4A] tracking-tight leading-none">
                    {{ sprintf('%02d', $totalUmkm ?? 9) }}<span class="text-2xl text-[#1E5AA8] font-sans">+</span>
                </p>
                <h3 class="text-sm font-bold text-[#0B2A4A] mt-3.5">Basis Data UMKM</h3>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                    Unit usaha Kelurahan Dermo dengan atribut data terisi lengkap.
                </p>
            </div>
        </div>

        <!-- CARD 2: Segmentasi Klaster K-Modes -->
        <div class="bg-white p-6 sm:p-7 rounded-[24px] border border-slate-100 shadow-[0_8px_30px_rgba(11,42,74,0.04)] hover:shadow-[0_16px_36px_rgba(11,42,74,0.08)] hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group anim-fade-up">
            <div class="flex items-center justify-between mb-6">
                <div class="w-12 h-12 rounded-2xl bg-[#EAF3FB] text-[#1E5AA8] flex items-center justify-center transition-colors group-hover:bg-[#1E5AA8] group-hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>
                    </svg>
                </div>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#EAF3FB] text-[#1E5AA8] text-xs font-semibold">
                    <svg class="w-3.5 h-3.5 text-[#1E5AA8]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    K-Modes
                </span>
            </div>
            <div>
                <p class="font-serif-title text-4xl sm:text-[42px] font-bold text-[#0B2A4A] tracking-tight leading-none">
                    {{ $clusterCount ?? 3 }} <span class="text-2xl font-serif text-[#1E5AA8]">Klaster</span>
                </p>
                <h3 class="text-sm font-bold text-[#0B2A4A] mt-3.5">Segmentasi Klaster</h3>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                    Pengelompokan profil usaha berdasarkan kesamaan pola atribut.
                </p>
            </div>
        </div>

        <!-- CARD 3: 5 Dimensi Atribut Analisis -->
        <div class="bg-white p-6 sm:p-7 rounded-[24px] border border-slate-100 shadow-[0_8px_30px_rgba(11,42,74,0.04)] hover:shadow-[0_16px_36px_rgba(11,42,74,0.08)] hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group anim-fade-up">
            <div class="flex items-center justify-between mb-6">
                <div class="w-12 h-12 rounded-2xl bg-[#EAF3FB] text-[#1E5AA8] flex items-center justify-center transition-colors group-hover:bg-[#1E5AA8] group-hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                    </svg>
                </div>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#EAF3FB] text-[#1E5AA8] text-xs font-semibold">
                    <svg class="w-3.5 h-3.5 text-[#1E5AA8]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    Kategorikal
                </span>
            </div>
            <div>
                <p class="font-serif-title text-4xl sm:text-[42px] font-bold text-[#0B2A4A] tracking-tight leading-none">
                    05 <span class="text-2xl font-serif text-[#1E5AA8]">Atribut</span>
                </p>
                <h3 class="text-sm font-bold text-[#0B2A4A] mt-3.5">Dimensi Analisis</h3>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                    Produk, jangkauan pasar, layanan, legalitas, & kepemilikan.
                </p>
            </div>
        </div>

        <!-- CARD 4: Optimal Cost / Evaluasi Klaster -->
        <div class="bg-white p-6 sm:p-7 rounded-[24px] border border-slate-100 shadow-[0_8px_30px_rgba(11,42,74,0.04)] hover:shadow-[0_16px_36px_rgba(11,42,74,0.08)] hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group anim-fade-up">
            <div class="flex items-center justify-between mb-6">
                <div class="w-12 h-12 rounded-2xl bg-[#EAF3FB] text-[#1E5AA8] flex items-center justify-center transition-colors group-hover:bg-[#1E5AA8] group-hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#EAF3FB] text-[#1E5AA8] text-xs font-semibold">
                    <svg class="w-3.5 h-3.5 text-[#1E5AA8]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    Matching Mode
                </span>
            </div>
            <div>
                <p class="font-serif-title text-4xl sm:text-[42px] font-bold text-[#0B2A4A] tracking-tight leading-none">
                    @if($clusterCost !== null)
                        {{ number_format($clusterCost, 1) }}
                    @else
                        100<span class="text-2xl text-[#1E5AA8] font-sans">%</span>
                    @endif
                </p>
                <h3 class="text-sm font-bold text-[#0B2A4A] mt-3.5">
                    {{ $clusterCost !== null ? 'Cost Dissimilarity' : 'Presisi Data Terpetakan' }}
                </h3>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                    {{ $clusterCost !== null ? 'Jarak ketidaksamaan modus minimum hasil konvergensi.' : 'Seluruh koordinat dan profil usaha sukses terpetakan di GIS.' }}
                </p>
            </div>
        </div>

    </div>
</section>

<!-- ========================================================================= -->
<!-- SECTION 2: KATALOG KARYA BATIK UNGGULAN                                   -->
<!-- ========================================================================= -->
<section id="katalog-karya" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-24">
    <!-- Section Header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8 anim-fade-up">
        <div>
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#EAF3FB] text-[#1E5AA8] text-xs font-bold uppercase tracking-wider mb-2">
                <span>Katalog Karya Unggulan</span>
            </div>
            <h2 class="font-serif-title text-3xl sm:text-4xl font-bold text-[#0B2A4A]">Katalog Karya Batik Unggulan</h2>
            <p class="text-sm text-slate-500 mt-1.5 max-w-2xl">
                Koleksi mahakarya batik tulis dan cap asli Desa Dermo dengan standar mutu tinggi, pewarnaan alami, dan nilai filosofis adiluhung.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <button class="w-10 h-10 rounded-full border border-slate-200 bg-white hover:bg-slate-50 flex items-center justify-center text-slate-600 shadow-xs" aria-label="Previous">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </button>
            <button class="w-10 h-10 rounded-full border border-slate-200 bg-white hover:bg-slate-50 flex items-center justify-center text-slate-600 shadow-xs" aria-label="Next">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>
    </div>

    <!-- Product Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 stagger-children" id="catalog-grid">
        
        <!-- CARD 1: Wide Featured Product (Spans 2 cols on lg) -->
        <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-100 shadow-[0_8px_30px_rgba(11,42,74,0.06)] overflow-hidden flex flex-col md:flex-row group hover:shadow-xl transition-all duration-300 anim-fade-up">
            <div class="md:w-1/2 relative overflow-hidden bg-slate-900">
                <img src="{{ asset('images/batik-product-1.jpg') }}" alt="Sentra Batik Tulis Pagi Sore" class="w-full h-64 md:h-full object-cover group-hover:scale-105 transition-transform duration-700">
                <span class="absolute top-4 left-4 bg-[#0B2A4A]/80 backdrop-blur-md text-white text-[11px] font-semibold px-3 py-1 rounded-full">
                    BATIK TULIS KLASIK
                </span>
            </div>
            <div class="md:w-1/2 p-7 sm:p-8 flex flex-col justify-between">
                <div class="space-y-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#1E5AA8]">MAHAKARYA UNGGULAN</span>
                    <h3 class="font-serif-title text-2xl font-bold text-[#0B2A4A] leading-tight">
                        Sentra Batik Tulis "Pagi Sore"
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                        Motif Parang Seling Kembang Dermo dengan proses pewarna alami ekstrak daun indigofera dan kulit kayu tingi. Membutuhkan waktu pembuatan 45 hari kerja tangan.
                    </p>
                    <div class="pt-2">
                        <span class="text-xs text-slate-400 block font-medium">Rentang Harga</span>
                        <span class="text-lg sm:text-xl font-bold text-[#0B2A4A]">Rp 850.000 - Rp 1.500.000</span>
                    </div>
                </div>
                <div class="flex items-center gap-3 pt-6">
                    <a href="{{ route('public.list') }}" class="px-5 py-2.5 rounded-full bg-[#1E5AA8] hover:bg-[#164785] text-white text-xs font-semibold shadow-md shadow-[#1E5AA8]/20 transition">
                        Pesan Sekarang
                    </a>
                    <a href="{{ route('public.list') }}" class="px-5 py-2.5 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition">
                        Rincian Produk
                    </a>
                </div>
            </div>
        </div>

        <!-- CARD 2: Batik Canting Mas -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-[0_8px_30px_rgba(11,42,74,0.06)] overflow-hidden flex flex-col justify-between group hover:shadow-xl transition-all duration-300">
            <div class="relative h-56 overflow-hidden bg-slate-100">
                <img src="{{ asset('images/batik-product-2.jpg') }}" alt="Batik Canting Mas Dermo" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                <span class="absolute top-4 left-4 bg-[#0B2A4A]/80 backdrop-blur-md text-white text-[11px] font-semibold px-3 py-1 rounded-full">
                    BATIK TULIS SOGAN
                </span>
            </div>
            <div class="p-6 space-y-3">
                <span class="text-[10px] uppercase font-bold text-[#1E5AA8] tracking-wider">BATIK WARISAN</span>
                <h3 class="font-serif-title text-xl font-bold text-[#0B2A4A]">Batik Canting Mas</h3>
                <p class="text-xs text-slate-500 line-clamp-2">Kain motif Sekar Jagad Dermo dengan sentuhan sogan cokelat khas keraton Mataraman.</p>
                <div class="pt-2 flex items-center justify-between border-t border-slate-100">
                    <span class="text-sm font-bold text-[#0B2A4A]">Rp 650.000 - Rp 950.000</span>
                    <a href="{{ route('public.list') }}" class="w-8 h-8 rounded-full bg-[#EAF3FB] text-[#1E5AA8] flex items-center justify-center hover:bg-[#1E5AA8] hover:text-white transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </div>
        </div>

        <!-- CARD 3: Girilukisan Lawas -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-[0_8px_30px_rgba(11,42,74,0.06)] overflow-hidden flex flex-col justify-between group hover:shadow-xl transition-all duration-300">
            <div class="relative h-56 overflow-hidden bg-slate-100">
                <img src="{{ asset('images/batik-product-3.jpg') }}" alt="Girilukisan Lawas" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                <span class="absolute top-4 left-4 bg-[#0B2A4A]/80 backdrop-blur-md text-white text-[11px] font-semibold px-3 py-1 rounded-full">
                    BATIK TULIS LAWASAN
                </span>
            </div>
            <div class="p-6 space-y-3">
                <span class="text-[10px] uppercase font-bold text-[#1E5AA8] tracking-wider">CORAK TRADISIONAL</span>
                <h3 class="font-serif-title text-xl font-bold text-[#0B2A4A]">Girilukisan Lawas</h3>
                <p class="text-xs text-slate-500 line-clamp-2">Tekstur kain mori primissima dengan cantingan rapat motif sidomukti bermakna kemakmuran.</p>
                <div class="pt-2 flex items-center justify-between border-t border-slate-100">
                    <span class="text-sm font-bold text-[#0B2A4A]">Rp 450.000 - Rp 750.000</span>
                    <a href="{{ route('public.list') }}" class="w-8 h-8 rounded-full bg-[#EAF3FB] text-[#1E5AA8] flex items-center justify-center hover:bg-[#1E5AA8] hover:text-white transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </div>
        </div>

        <!-- CARD 4: Batik Indigofera Alam -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-[0_8px_30px_rgba(11,42,74,0.06)] overflow-hidden flex flex-col justify-between group hover:shadow-xl transition-all duration-300">
            <div class="relative h-56 overflow-hidden bg-slate-100">
                <img src="{{ asset('images/village-drying.jpg') }}" alt="Batik Indigofera Alam" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                <span class="absolute top-4 left-4 bg-emerald-800/80 backdrop-blur-md text-white text-[11px] font-semibold px-3 py-1 rounded-full">
                    PEWARNA ALAMI
                </span>
            </div>
            <div class="p-6 space-y-3">
                <span class="text-[10px] uppercase font-bold text-emerald-600 tracking-wider">RAMAH LINGKUNGAN</span>
                <h3 class="font-serif-title text-xl font-bold text-[#0B2A4A]">Batik Indigofera Alam</h3>
                <p class="text-xs text-slate-500 line-clamp-2">Warna biru lembut alami hasil fermentasi tanaman lokal tanpa bahan kimia sintetis.</p>
                <div class="pt-2 flex items-center justify-between border-t border-slate-100">
                    <span class="text-sm font-bold text-[#0B2A4A]">Rp 550.000 - Rp 900.000</span>
                    <a href="{{ route('public.list') }}" class="w-8 h-8 rounded-full bg-[#EAF3FB] text-[#1E5AA8] flex items-center justify-center hover:bg-[#1E5AA8] hover:text-white transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </div>
        </div>

        <!-- CARD 5: Gerai Kriya Berkah -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-[0_8px_30px_rgba(11,42,74,0.06)] overflow-hidden flex flex-col justify-between group hover:shadow-xl transition-all duration-300">
            <div class="relative h-56 overflow-hidden bg-slate-100">
                <img src="{{ asset('images/batik-product-4.jpg') }}" alt="Gerai Kriya Berkah" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                <span class="absolute top-4 left-4 bg-[#0B2A4A]/80 backdrop-blur-md text-white text-[11px] font-semibold px-3 py-1 rounded-full">
                    KRIYA & AKSESORIS
                </span>
            </div>
            <div class="p-6 space-y-3">
                <span class="text-[10px] uppercase font-bold text-[#1E5AA8] tracking-wider">PRODUK TURUNAN</span>
                <h3 class="font-serif-title text-xl font-bold text-[#0B2A4A]">Gerai Kriya Berkah</h3>
                <p class="text-xs text-slate-500 line-clamp-2">Aneka tas jinjing, dompet, selendang, dan aksesori kombinasi kain batik tulis dan anyaman.</p>
                <div class="pt-2 flex items-center justify-between border-t border-slate-100">
                    <span class="text-sm font-bold text-[#0B2A4A]">Rp 85.000 - Rp 350.000</span>
                    <a href="{{ route('public.list') }}" class="w-8 h-8 rounded-full bg-[#EAF3FB] text-[#1E5AA8] flex items-center justify-center hover:bg-[#1E5AA8] hover:text-white transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- ========================================================================= -->
<!-- SECTION 3: PETA INTERAKTIF SENTRA BATIK & UMKM DERMO (LEAFLET GIS)        -->
<!-- ========================================================================= -->
<section id="peta-interaktif" class="bg-gradient-to-b from-[#F2F7FC] to-white py-20 border-y border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="text-center max-w-2xl mx-auto mb-12 anim-fade-up">
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white border border-[#DCE8F5] text-[#1E5AA8] text-xs font-bold uppercase tracking-wider mb-2 shadow-xs">
                <span>Sistem Informasi Geografis (SIG)</span>
            </div>
            <h2 class="font-serif-title text-3xl sm:text-4xl font-bold text-[#0B2A4A]">
                Peta Interaktif Sentra Batik & UMKM Dermo
            </h2>
            <p class="text-sm text-slate-500 mt-2">
                Telusuri persebaran lokasi workshop pengrajin, galeri batik, dan sentra UMKM di seluruh penjuru Desa Dermo secara real-time.
            </p>
        </div>

        <!-- Interactive Map Container -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xl overflow-hidden grid grid-cols-1 lg:grid-cols-12 anim-scale-in">
            
            <!-- Sidebar: Search & Location List (4 cols) -->
            <div class="lg:col-span-4 p-5 sm:p-6 border-b lg:border-b-0 lg:border-r border-slate-200 flex flex-col justify-between space-y-4">
                <div class="space-y-4">
                    <!-- Search Input -->
                    <div class="relative">
                        <input type="text" id="map-search-input" placeholder="Cari nama pengrajin, galeri, dusun..." 
                            class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-[#1E5AA8] focus:bg-white transition">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>

                    <!-- Category Filter Tabs -->
                    <div class="flex items-center gap-1.5 overflow-x-auto pb-1 text-[11px] font-semibold text-slate-600">
                        <button class="px-3 py-1.5 rounded-full bg-[#1E5AA8] text-white whitespace-nowrap">Semua (58)</button>
                        <button class="px-3 py-1.5 rounded-full bg-slate-100 hover:bg-slate-200 whitespace-nowrap">Batik Tulis</button>
                        <button class="px-3 py-1.5 rounded-full bg-slate-100 hover:bg-slate-200 whitespace-nowrap">Batik Cap</button>
                        <button class="px-3 py-1.5 rounded-full bg-slate-100 hover:bg-slate-200 whitespace-nowrap">Pewarna Alam</button>
                    </div>

                    <!-- Location List -->
                    <div class="space-y-2.5 max-h-[360px] overflow-y-auto pr-1">
                        <div class="p-3.5 rounded-2xl bg-[#EAF3FB] border border-blue-200/80 cursor-pointer transition hover:shadow-xs">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-[#0B2A4A]">Gerai Canting Mas Dermo</span>
                                <span class="text-[10px] font-semibold text-[#1E5AA8] bg-white px-2 py-0.5 rounded-md shadow-xs">0.3 km</span>
                            </div>
                            <p class="text-[11px] text-slate-500 mt-1">Jl. Dermo Permai RT 02 / RW 01</p>
                            <span class="inline-block mt-2 text-[10px] font-semibold text-[#1E5AA8]">Batik Tulis Sogan • Buka</span>
                        </div>

                        <div class="p-3.5 rounded-2xl bg-white border border-slate-200/80 cursor-pointer hover:bg-slate-50 transition">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-[#0B2A4A]">Batik Tulis Ibu Warsiti</span>
                                <span class="text-[10px] font-semibold text-slate-500 bg-slate-100 px-2 py-0.5 rounded-md">0.8 km</span>
                            </div>
                            <p class="text-[11px] text-slate-500 mt-1">Dusun Dermo Krajan No. 14</p>
                            <span class="inline-block mt-2 text-[10px] font-semibold text-slate-600">Canting Tulis Alami • Buka</span>
                        </div>

                        <div class="p-3.5 rounded-2xl bg-white border border-slate-200/80 cursor-pointer hover:bg-slate-50 transition">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-[#0B2A4A]">Batik Sukorejo Asri</span>
                                <span class="text-[10px] font-semibold text-slate-500 bg-slate-100 px-2 py-0.5 rounded-md">1.2 km</span>
                            </div>
                            <p class="text-[11px] text-slate-500 mt-1">Gg. Melati RT 03 / RW 02</p>
                            <span class="inline-block mt-2 text-[10px] font-semibold text-slate-600">Batik Cap & Jumputan • Buka</span>
                        </div>

                        <div class="p-3.5 rounded-2xl bg-white border border-slate-200/80 cursor-pointer hover:bg-slate-50 transition">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-[#0B2A4A]">Pusat Kriya & Oleh-Oleh Dermo</span>
                                <span class="text-[10px] font-semibold text-slate-500 bg-slate-100 px-2 py-0.5 rounded-md">1.5 km</span>
                            </div>
                            <p class="text-[11px] text-slate-500 mt-1">Jl. Raya Dermo No. 88</p>
                            <span class="inline-block mt-2 text-[10px] font-semibold text-slate-600">Sentra UMKM Lengkap • Buka</span>
                        </div>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100">
                    <a href="{{ route('public.map') }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#1E5AA8] hover:bg-[#164785] text-white text-xs font-semibold shadow-xs transition">
                        <span>Buka Peta Mode Layar Penuh</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </div>

            <!-- Main Leaflet Map View (8 cols) -->
            <div class="lg:col-span-8 relative min-h-[460px] bg-slate-100">
                <div id="gis-main-map" class="w-full h-full min-h-[460px]"></div>

                <!-- Floating Info Card on Map Top Right -->
                <div class="absolute top-4 right-4 z-[400] max-w-xs bg-white/95 backdrop-blur-md p-4 rounded-2xl border border-slate-200 shadow-xl hidden sm:block">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/hero-artisan.jpg') }}" alt="Gerai Canting Mas" class="w-12 h-12 rounded-xl object-cover">
                        <div>
                            <span class="text-[10px] uppercase font-bold text-[#1E5AA8] tracking-wider block">SPOTLIGHT LOKASI</span>
                            <h4 class="text-xs font-bold text-[#0B2A4A]">Sentra Batik Ibu Warsiti</h4>
                            <span class="text-[10px] text-slate-500 block">Dusun Dermo Krajan</span>
                        </div>
                    </div>
                    <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-emerald-600 font-bold text-[11px]">Buka • 08.00 - 17.00</span>
                        <a href="{{ route('public.map') }}" class="text-[#1E5AA8] font-bold text-[11px] hover:underline">Petunjuk Arah &rarr;</a>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- ========================================================================= -->
<!-- SECTION 6: POTENSI DAN AKTIVITAS KELURAHAN DERMO                         -->
<!-- ========================================================================= -->
<section id="potensi-aktivitas-dermo" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12 anim-fade-up">
        <div>
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#EAF3FB] text-[#1E5AA8] text-xs font-bold uppercase tracking-wider mb-2">
                <span>POTENSI &amp; KEGIATAN</span>
            </div>
            <h2 class="font-serif-title text-3xl sm:text-4xl font-bold text-[#0B2A4A]">
                Potensi dan Aktivitas Kelurahan Dermo
            </h2>
            <p class="text-sm text-slate-500 mt-1 max-w-xl">
                Jelajahi potensi usaha lokal, kreativitas masyarakat, serta berbagai kegiatan yang mencerminkan semangat kebersamaan Kelurahan Dermo.
            </p>
        </div>
        <a href="https://kel-dermo.kedirikota.go.id/" class="inline-flex items-center gap-2 text-sm font-semibold text-[#1E5AA8] hover:text-[#164785]">
            <span>Jelajahi Kelurahan Dermo</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </a>
    </div>

    <!-- Bento Gallery Grid -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-5 stagger-children" id="bento-grid">
        
        <!-- Large Card 1 (Span 7) -->
        <a href="https://kel-dermo.kedirikota.go.id/batik-dermo" aria-labelledby="potensi-batik-dermo" class="md:col-span-7 h-80 sm:h-96 rounded-3xl overflow-hidden relative group shadow-md bg-slate-900 bento-item anim-fade-up">
            <img src="{{ asset('images/dermo-batik.jpg') }}" alt="Dokumentasi Batik Dermo dari Kelurahan Dermo" width="1024" height="1010" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/30 to-transparent p-6 sm:p-8 flex flex-col justify-end text-white">
                <span class="text-[10px] uppercase font-bold tracking-widest text-[#4FA3E0]">KERAJINAN LOKAL</span>
                <h3 id="potensi-batik-dermo" class="font-serif-title text-xl sm:text-2xl font-bold mt-1">Batik Dermo</h3>
                <p class="text-xs text-slate-300 mt-1 line-clamp-2">Motif batik khas Dermo terinspirasi dari kehidupan sehari-hari dan gotong royong warga.</p>
            </div>
        </a>

        <!-- Medium Card 2 (Span 5) -->
        <a href="https://kel-dermo.kedirikota.go.id/zerowaste" aria-labelledby="potensi-zero-waste" class="md:col-span-5 h-80 sm:h-96 rounded-3xl overflow-hidden relative group shadow-md bg-slate-900 bento-item anim-fade-up">
            <img src="{{ asset('images/dermo-zero-waste.jpg') }}" alt="Dokumentasi program ZeroWaste Dermo" width="1200" height="800" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/30 to-transparent p-6 sm:p-8 flex flex-col justify-end text-white">
                <span class="text-[10px] uppercase font-bold tracking-widest text-emerald-400">PEDULI LINGKUNGAN</span>
                <h3 id="potensi-zero-waste" class="font-serif-title text-xl font-bold mt-1">Inovasi ZeroWaste</h3>
                <p class="text-xs text-slate-300 mt-1 line-clamp-2">Warga mengurangi sampah lewat bank sampah, pengomposan, dan edukasi lingkungan.</p>
            </div>
        </a>

        <!-- Small Card 3 (Span 4) -->
        <a href="https://kel-dermo.kedirikota.go.id/semangat-kolaborasi-kelurahan-dermo-sambut-mahasiswa-kkn-t-unp-kediri-2026" aria-labelledby="kegiatan-kkn-dermo" class="md:col-span-4 h-72 rounded-3xl overflow-hidden relative group shadow-md bg-slate-900 bento-item anim-fade-up">
            <img src="{{ asset('images/dermo-kkn-unp.jpg') }}" alt="Penyambutan mahasiswa KKN-T UNP Kediri di Kelurahan Dermo" width="960" height="720" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/20 to-transparent p-6 flex flex-col justify-end text-white">
                <span class="text-[10px] uppercase font-bold tracking-widest text-sky-300">PEMBERDAYAAN MASYARAKAT</span>
                <h3 id="kegiatan-kkn-dermo" class="font-serif-title text-lg font-bold mt-1">Kolaborasi Mahasiswa KKN-T UNP Kediri</h3>
                <p class="text-xs text-slate-300 mt-1 line-clamp-2">Kelurahan menyambut mahasiswa untuk program ekonomi kreatif, lingkungan, dan edukasi warga.</p>
            </div>
        </a>

        <!-- Small Card 4 (Span 4) -->
        <a href="https://kel-dermo.kedirikota.go.id/semarak-hut-ri-ke-81-lurah-dermo-resmi-buka-turnamen-bola-voli-antar-rt" aria-labelledby="kegiatan-voli-dermo" class="md:col-span-4 h-72 rounded-3xl overflow-hidden relative group shadow-md bg-slate-900 bento-item anim-fade-up">
            <img src="{{ asset('images/dermo-voli-antar-rt.jpg') }}" alt="Dokumentasi pembukaan turnamen bola voli antar-RT di Dermo" width="960" height="640" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/20 to-transparent p-6 flex flex-col justify-end text-white">
                <span class="text-[10px] uppercase font-bold tracking-widest text-amber-300">SOLIDARITAS WARGA</span>
                <h3 id="kegiatan-voli-dermo" class="font-serif-title text-lg font-bold mt-1">Turnamen Bola Voli Antar-RT</h3>
                <p class="text-xs text-slate-300 mt-1 line-clamp-2">Warga Dermo menyambut HUT ke-81 RI lewat turnamen voli antar-RT.</p>
            </div>
        </a>

        <!-- Small Card 5 (Span 4) -->
        <a href="https://kel-dermo.kedirikota.go.id/memperkuat-sinergi-kelurahan-dermo-sukses-gelar-musrenbang-dan-musbangkel-2027" aria-labelledby="kegiatan-musrenbang-dermo" class="md:col-span-4 h-72 rounded-3xl overflow-hidden relative group shadow-md bg-slate-900 bento-item anim-fade-up">
            <img src="{{ asset('images/dermo-musrenbang-musbangkel.jpg') }}" alt="Dokumentasi forum Musrenbang dan Musbangkel Dermo" width="960" height="720" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/20 to-transparent p-6 flex flex-col justify-end text-white">
                <span class="text-[10px] uppercase font-bold tracking-widest text-rose-300">PEMBANGUNAN KELURAHAN</span>
                <h3 id="kegiatan-musrenbang-dermo" class="font-serif-title text-lg font-bold mt-1">Musrenbang dan Musbangkel</h3>
                <p class="text-xs text-slate-300 mt-1 line-clamp-2">Forum warga untuk mengusulkan prioritas pembangunan Dermo tahun anggaran 2027.</p>
            </div>
        </a>

    </div>
</section>

<!-- ========================================================================= -->
<!-- SECTION 7: CALL TO ACTION BANNER                                          -->
<!-- ========================================================================= -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
    <div class="bg-gradient-to-r from-[#0B2A4A] via-[#123E75] to-[#1E5AA8] rounded-[2.5rem] p-8 sm:p-14 text-white shadow-2xl relative overflow-hidden anim-scale-in">
        <!-- Background Grid Accent -->
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff_1px,transparent_1px),linear-gradient(to_bottom,#ffffff_1px,transparent_1px)] bg-[size:3rem_3rem] opacity-5 pointer-events-none"></div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">
            
            <!-- Left Info & Action (8 cols) -->
            <div class="lg:col-span-7 space-y-5">
                <span class="text-xs font-bold tracking-wider uppercase text-[#4FA3E0] bg-white/10 px-3.5 py-1.5 rounded-full border border-white/20 inline-block">
                    PEMBERDAYAAN UMKM & EKONOMI DESA
                </span>
                <h2 class="font-serif-title text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight leading-tight">
                    Miliki Usaha di Desa Dermo? Digitalisasi Toko Anda Sekarang
                </h2>
                <p class="text-sm sm:text-base text-slate-200 leading-relaxed font-normal max-w-xl">
                    Daftarkan produk dan usaha Anda ke dalam platform resmi pemetaan UMKM Desa Dermo untuk memperluas jangkauan pasar, promosi terintegrasi, dan pembinaan berkala.
                </p>
                <div class="pt-2 flex flex-wrap items-center gap-4">
                    <a href="{{ route('login') }}" class="px-7 py-3.5 rounded-full bg-white text-[#0B2A4A] font-bold text-sm shadow-lg hover:bg-slate-100 transition-all hover:-translate-y-0.5">
                        Daftarkan Usaha Anda &rarr;
                    </a>
                    <a href="{{ route('public.map') }}" class="px-7 py-3.5 rounded-full bg-transparent border border-white/40 hover:bg-white/10 text-white font-semibold text-sm transition">
                        Buka Peta Wilayah
                    </a>
                </div>
            </div>

            <!-- Right Feature Checklist (5 cols) -->
            <div class="lg:col-span-5 space-y-3">
                <div class="p-4 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 flex items-center gap-3 cta-feature-card">
                    <div class="w-8 h-8 rounded-xl bg-emerald-500/20 text-emerald-300 flex items-center justify-center font-bold flex-shrink-0">
                        ✓
                    </div>
                    <div>
                        <span class="text-sm font-bold block">Terdata di Peta GIS Resmi</span>
                        <span class="text-xs text-slate-300">Titik koordinat presisi dapat diakses publik.</span>
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 flex items-center gap-3 cta-feature-card">
                    <div class="w-8 h-8 rounded-xl bg-sky-500/20 text-sky-300 flex items-center justify-center font-bold flex-shrink-0">
                        ✓
                    </div>
                    <div>
                        <span class="text-sm font-bold block">Profil Usaha & Katalog Online</span>
                        <span class="text-xs text-slate-300">Foto karya dan kontak WhatsApp terhubung langsung.</span>
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 flex items-center gap-3 cta-feature-card">
                    <div class="w-8 h-8 rounded-xl bg-amber-500/20 text-amber-300 flex items-center justify-center font-bold flex-shrink-0">
                        ✓
                    </div>
                    <div>
                        <span class="text-sm font-bold block">Akses Pembinaan & Pasar Digital</span>
                        <span class="text-xs text-slate-300">Mendukung klasterisasi potensi ekonomi desa.</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {

        /* ============================================================
           1. LEAFLET MAP INIT
        ============================================================ */
        const dermoCenter = [-7.8038, 111.9861];
        const mapContainer = document.getElementById('gis-main-map');
        
        if (mapContainer && typeof L !== 'undefined') {
            const gisMap = L.map('gis-main-map', {
                scrollWheelZoom: false
            }).setView(dermoCenter, 15);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(gisMap);

            fetch("{{ route('api.map.data') }}")
                .then(res => res.json())
                .then(json => {
                    if (json.status === 'success' && json.data.length > 0) {
                        const bounds = [];
                        json.data.forEach(item => {
                            const marker = L.marker([item.lat, item.lng]).addTo(gisMap);
                            bounds.push([item.lat, item.lng]);
                            marker.bindPopup(`
                                <div class="p-1 min-w-[180px] text-slate-800">
                                    <span class="text-[10px] font-bold uppercase text-[#1E5AA8] tracking-wider">${item.category}</span>
                                    <h4 class="font-bold text-sm text-[#0B2A4A] mt-0.5 leading-tight">${item.name}</h4>
                                    <p class="text-xs text-slate-500 mt-1">${item.address}</p>
                                    <a href="${item.detail_url}" class="mt-2 inline-flex items-center text-xs font-bold text-[#1E5AA8] hover:underline">
                                        Rincian Usaha &rarr;
                                    </a>
                                </div>
                            `);
                        });

                        if (bounds.length > 0) {
                            gisMap.fitBounds(bounds, { padding: [30, 30] });
                        }
                    }
                })
                .catch(err => console.error("Gagal memuat titik peta GIS:", err));
        }

        /* ============================================================
           2. SCROLL-TRIGGERED ANIMATIONS (Intersection Observer)
        ============================================================ */
        const animClasses = [
            '.anim-fade-up',
            '.anim-fade-left',
            '.anim-fade-right',
            '.anim-scale-in',
            '.anim-fade-in'
        ];

        const observerOptions = {
            threshold: 0.12,
            rootMargin: '0px 0px -40px 0px'
        };

        const animObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    animObserver.unobserve(entry.target);
                }
            });
        }, observerOptions);

        document.querySelectorAll(animClasses.join(',')).forEach(el => {
            animObserver.observe(el);
        });

        /* ============================================================
           3. HERO SECTION — immediate animate on page load
        ============================================================ */
        const heroLeft  = document.getElementById('hero-left-col');
        const heroRight = document.getElementById('hero-right-col');
        if (heroLeft)  { setTimeout(() => heroLeft.classList.add('is-visible'),  80);  }
        if (heroRight) { setTimeout(() => heroRight.classList.add('is-visible'), 260); }

        /* ============================================================
           4. STAGGERED GRID CHILDREN — re-observe each child
        ============================================================ */
        const staggerIds = ['stats-grid', 'catalog-grid', 'bento-grid'];
        staggerIds.forEach(gridId => {
            const grid = document.getElementById(gridId);
            if (!grid) return;
            Array.from(grid.children).forEach((child, i) => {
                // Only observe if child has an anim class
                if ([...child.classList].some(c => c.startsWith('anim-'))) {
                    // delay each child progressively
                    child.style.animationDelay = (0.05 + i * 0.1) + 's';
                    animObserver.observe(child);
                }
            });
        });

        /* ============================================================
           5. SCROLL PROGRESS BAR (top of page)
        ============================================================ */
        // Create the progress bar element
        const progressBar = document.createElement('div');
        progressBar.id = 'scroll-progress-bar';
        progressBar.style.cssText = [
            'position: fixed',
            'top: 0',
            'left: 0',
            'width: 0%',
            'height: 3px',
            'background: linear-gradient(90deg, #1E5AA8, #4FA3E0)',
            'z-index: 9999',
            'transition: width 0.1s linear',
            'pointer-events: none',
            'border-radius: 0 2px 2px 0'
        ].join(';');
        document.body.appendChild(progressBar);

        window.addEventListener('scroll', () => {
            const scrollTop    = document.documentElement.scrollTop || document.body.scrollTop;
            const scrollHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            const progress     = scrollHeight > 0 ? (scrollTop / scrollHeight) * 100 : 0;
            progressBar.style.width = progress + '%';
        }, { passive: true });

        /* ============================================================
           6. BACK-TO-TOP BUTTON
        ============================================================ */
        const backToTop = document.createElement('button');
        backToTop.id = 'back-to-top-btn';
        backToTop.setAttribute('aria-label', 'Kembali ke atas');
        backToTop.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/></svg>`;
        backToTop.style.cssText = [
            'position: fixed',
            'bottom: 32px',
            'right: 28px',
            'z-index: 999',
            'width: 44px',
            'height: 44px',
            'border-radius: 50%',
            'background: #1E5AA8',
            'color: #fff',
            'border: none',
            'cursor: pointer',
            'display: flex',
            'align-items: center',
            'justify-content: center',
            'box-shadow: 0 8px 24px rgba(30,90,168,0.35)',
            'opacity: 0',
            'transform: translateY(12px)',
            'transition: opacity 0.3s ease, transform 0.3s ease'
        ].join(';');
        document.body.appendChild(backToTop);

        window.addEventListener('scroll', () => {
            if (window.scrollY > 400) {
                backToTop.style.opacity = '1';
                backToTop.style.transform = 'translateY(0)';
            } else {
                backToTop.style.opacity = '0';
                backToTop.style.transform = 'translateY(12px)';
            }
        }, { passive: true });

        backToTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        /* ============================================================
           7. HOVER TILT on stat cards (subtle 3D feel)
        ============================================================ */
        document.querySelectorAll('#stats-grid > div').forEach(card => {
            card.addEventListener('mousemove', (e) => {
                const rect  = card.getBoundingClientRect();
                const xRel  = (e.clientX - rect.left) / rect.width  - 0.5; // -0.5 to 0.5
                const yRel  = (e.clientY - rect.top)  / rect.height - 0.5;
                card.style.transform = `perspective(600px) rotateY(${xRel * 6}deg) rotateX(${-yRel * 6}deg) translateY(-4px)`;
            });
            card.addEventListener('mouseleave', () => {
                card.style.transform = '';
            });
        });

    });
</script>
@endpush
