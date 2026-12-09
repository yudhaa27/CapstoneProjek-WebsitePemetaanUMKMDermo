@extends('layouts.admin')

@section('title', 'Detail UMKM: ' . $umkm->name)
@section('page_title', 'Profil Rinci UMKM')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <!-- Header Banner with Status & Actions -->
        <div class="p-6 bg-slate-900 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 mb-2">
                    {{ $umkm->category?->name ?? 'Tanpa Kategori' }}
                </span>
                <h2 class="text-xl sm:text-2xl font-bold tracking-tight">{{ $umkm->name }}</h2>
                <p class="text-xs text-slate-400 mt-1">ID Sistem: #{{ $umkm->id }} • Ditambahkan: {{ $umkm->created_at->format('d M Y, H:i') }}</p>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('admin.umkm.edit', $umkm->id) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Edit Data
                </a>
                <a href="{{ route('public.detail', $umkm->slug) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    Halaman Publik
                </a>
            </div>
        </div>

        <div class="p-6 sm:p-8 space-y-6">
            <!-- Grid Foto & Ringkasan -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Foto -->
                <div class="md:col-span-1">
                    @if($umkm->photo_path)
                        <img src="{{ asset('storage/' . $umkm->photo_path) }}" alt="{{ $umkm->name }}" class="w-full h-56 object-cover rounded-2xl border border-slate-200 shadow-sm">
                    @else
                        <div class="w-full h-56 rounded-2xl bg-slate-100 border border-slate-200 flex flex-col items-center justify-center text-slate-400">
                            <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span class="text-xs">Foto belum diunggah</span>
                        </div>
                    @endif
                </div>

                <!-- Info Pokok -->
                <div class="md:col-span-2 space-y-4">
                    <div>
                        <h3 class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Deskripsi Usaha</h3>
                        <p class="text-sm text-slate-700 mt-1 leading-relaxed">{{ $umkm->description ?? 'Belum ada deskripsi yang ditambahkan.' }}</p>
                    </div>

                    <div>
                        <h3 class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Alamat Usaha</h3>
                        <p class="text-sm text-slate-800 font-medium mt-1">{{ $umkm->address }}</p>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 pt-2">
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="text-[11px] font-semibold text-slate-400 uppercase block">Skala Usaha</span>
                            <span class="text-sm font-bold text-slate-800 capitalize">{{ $umkm->business_scale }}</span>
                        </div>

                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="text-[11px] font-semibold text-slate-400 uppercase block">Metode Penjualan</span>
                            <span class="text-sm font-bold text-slate-800 capitalize">{{ $umkm->sales_channel }}</span>
                        </div>

                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="text-[11px] font-semibold text-slate-400 uppercase block">Kontak / Telepon</span>
                            <span class="text-sm font-bold text-slate-800">{{ $umkm->public_phone ?? '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kartu Khusus 5 Atribut Clustering K-Modes -->
            <div class="p-6 rounded-2xl bg-[#F5FAFF] border border-[#DCE7F2] shadow-sm space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#DCE7F2] pb-3">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-[#1E5AA8] text-white flex items-center justify-center font-bold text-sm shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-[#0B2A4A]">Atribut Clustering K-Modes (Kategori Baku)</h3>
                            <p class="text-xs text-[#4A607A]">5 Variabel kategorikal yang digunakan dalam segmentasi machine learning K-Modes</p>
                        </div>
                    </div>

                    @if($umkm->latestClusterAssignment)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold bg-[#1E5AA8] text-white shadow-sm">
                            <span class="w-2 h-2 rounded-full bg-[#4FA3E0] animate-pulse"></span>
                            {{ $umkm->latestClusterAssignment->cluster_label }}
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                            Belum Terklaster
                        </span>
                    @endif
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 pt-1">
                    <!-- 1. Jenis Produk -->
                    <div class="p-3.5 rounded-xl bg-white border border-[#DCE7F2]">
                        <span class="text-[10px] font-bold text-[#4A607A] uppercase tracking-wider block">1. Jenis Produk</span>
                        <span class="inline-block mt-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                            {{ $umkm->product_type_label ?? 'Belum diisi' }}
                        </span>
                    </div>

                    <!-- 2. Jangkauan Pemasaran -->
                    <div class="p-3.5 rounded-xl bg-white border border-[#DCE7F2]">
                        <span class="text-[10px] font-bold text-[#4A607A] uppercase tracking-wider block">2. Jangkauan</span>
                        <span class="inline-block mt-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                            {{ $umkm->market_reach_label ?? 'Belum diisi' }}
                        </span>
                    </div>

                    <!-- 3. Jenis Pelayanan -->
                    <div class="p-3.5 rounded-xl bg-white border border-[#DCE7F2]">
                        <span class="text-[10px] font-bold text-[#4A607A] uppercase tracking-wider block">3. Pelayanan</span>
                        <span class="inline-block mt-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            {{ $umkm->service_type_label ?? 'Belum diisi' }}
                        </span>
                    </div>

                    <!-- 4. Legalitas Usaha -->
                    <div class="p-3.5 rounded-xl bg-white border border-[#DCE7F2]">
                        <span class="text-[10px] font-bold text-[#4A607A] uppercase tracking-wider block">4. Legalitas</span>
                        <span class="inline-block mt-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $umkm->business_legality === 'memiliki_legalitas' ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                            {{ $umkm->business_legality_label ?? 'Belum diisi' }}
                        </span>
                    </div>

                    <!-- 5. Status Kepemilikan -->
                    <div class="p-3.5 rounded-xl bg-white border border-[#DCE7F2]">
                        <span class="text-[10px] font-bold text-[#4A607A] uppercase tracking-wider block">5. Kepemilikan</span>
                        <span class="inline-block mt-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-purple-50 text-purple-700 border border-purple-200">
                            {{ $umkm->ownership_status_label ?? 'Belum diisi' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Mini Map Titik Lokasi -->
            @if($umkm->latitude && $umkm->longitude)
                <div class="border-t border-slate-100 pt-6">
                    <h3 class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">
                        Titik Koordinat Geografis ({{ $umkm->latitude }}, {{ $umkm->longitude }})
                    </h3>
                    <div id="detail-map" class="w-full h-64 rounded-2xl border border-slate-200 overflow-hidden shadow-inner"></div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@if($umkm->latitude && $umkm->longitude)
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const lat = {{ $umkm->latitude }};
            const lng = {{ $umkm->longitude }};
            const map = L.map('detail-map').setView([lat, lng], 16);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            const popup = document.createElement('div');
            const name = document.createElement('b');
            name.textContent = @js($umkm->name);
            popup.append(name, document.createElement('br'), document.createTextNode(@js($umkm->address ?? '')));

            L.marker([lat, lng])
                .addTo(map)
                .bindPopup(popup)
                .openPopup();
        });
    </script>
    @endpush
@endif
