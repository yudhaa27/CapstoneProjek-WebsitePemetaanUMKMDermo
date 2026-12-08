@extends('layouts.admin')

@section('title', 'Clustering K-Modes UMKM')
@section('page_title', 'Analisis & Segmentasi K-Modes UMKM')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">
    <!-- Top Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1: Total UMKM -->
        <div class="p-5 rounded-2xl bg-white border border-[#DCE7F2] shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-[#4A607A] uppercase tracking-wider block">Total UMKM</span>
                <span class="text-2xl font-extrabold text-[#0B2A4A] mt-1 block">{{ $totalCount }}</span>
                <span class="text-[11px] text-[#4A607A]">Basis data Kelurahan Dermo</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-[#EAF3FB] text-[#1E5AA8] flex items-center justify-center font-bold">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
        </div>

        <!-- Card 2: Siap Clustering -->
        <div class="p-5 rounded-2xl bg-white border border-[#DCE7F2] shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-[#4A607A] uppercase tracking-wider block">Atribut Lengkap</span>
                <span class="text-2xl font-extrabold text-emerald-600 mt-1 block">{{ $readyCount }}</span>
                <span class="text-[11px] text-emerald-700">5 atribut terisi penuh (100%)</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>

        <!-- Card 3: Klaster Aktif -->
        <div class="p-5 rounded-2xl bg-white border border-[#DCE7F2] shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-[#4A607A] uppercase tracking-wider block">Klaster Terbentuk</span>
                <span class="text-2xl font-extrabold text-[#1E5AA8] mt-1 block">
                    {{ $latestRun ? $latestRun->cluster_count . ' Klaster' : 'Belum Ada' }}
                </span>
                <span class="text-[11px] text-[#4A607A]">
                    {{ $latestRun ? 'k = ' . $latestRun->cluster_count : 'Jalankan algoritma' }}
                </span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-[#EAF3FB] text-[#1E5AA8] flex items-center justify-center font-bold">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
            </div>
        </div>

        <!-- Card 4: Cost / Heterogeneity -->
        <div class="p-5 rounded-2xl bg-white border border-[#DCE7F2] shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-[#4A607A] uppercase tracking-wider block">Nilai Cost (Jarak)</span>
                <span class="text-2xl font-extrabold text-[#0B2A4A] mt-1 block">
                    {{ $latestRun && $latestRun->cost !== null ? number_format($latestRun->cost, 2) : '-' }}
                </span>
                <span class="text-[11px] text-[#4A607A]">Dissimilarity Matching Mode</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            </div>
        </div>
    </div>

    <!-- Section Kontrol & Eksekusi K-Modes -->
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-[#DCE7F2] shadow-sm">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="max-w-2xl">
                <div class="flex items-center gap-2 mb-2">
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#EAF3FB] text-[#1E5AA8] border border-[#DCE7F2]">
                        Machine Learning K-Modes
                    </span>
                    <span class="text-xs text-[#4A607A]">Kategorikal Murni</span>
                </div>
                <h2 class="text-xl font-bold text-[#0B2A4A]">Pusat Pengelompokan Usaha Kelurahan Dermo</h2>
                <p class="text-sm text-[#4A607A] mt-1.5 leading-relaxed">
                    Algoritma K-Modes memproses kelima atribut kategorikal (<strong>Jenis Produk, Jangkauan Pemasaran, Jenis Pelayanan, Legalitas Usaha, dan Status Kepemilikan</strong>) menggunakan pencocokan ketidaksamaan frekuensi modus, menghasilkan segmentasi profil UMKM tanpa merusak skala kategori.
                </p>
            </div>

            <!-- Form Eksekusi Clustering -->
            <form action="{{ route('admin.cluster.run') }}" method="POST" class="flex flex-col sm:flex-row items-center gap-3">
                @csrf
                <div class="w-full sm:w-auto">
                    <label for="k" class="block text-[11px] font-semibold text-[#4A607A] uppercase mb-1">Jumlah Klaster (k):</label>
                    <select name="k" id="k" class="w-full sm:w-36 h-12 px-3 rounded-xl bg-slate-50 border border-[#DCE7F2] text-sm font-semibold text-[#0B2A4A] focus:outline-none focus:border-[#1E5AA8] focus:ring-4 focus:ring-[#4FA3E0]/25 transition">
                        <option value="2">2 Klaster</option>
                        <option value="3" selected>3 Klaster</option>
                        <option value="4">4 Klaster</option>
                        <option value="5">5 Klaster</option>
                    </select>
                </div>

                <div class="w-full sm:w-auto self-end">
                    <button type="submit" class="w-full sm:w-auto h-12 px-6 rounded-full bg-gradient-to-r from-[#1E5AA8] to-[#4FA3E0] hover:shadow-lg hover:shadow-blue-500/25 text-white text-sm font-bold flex items-center justify-center gap-2 transition-all transform hover:-translate-y-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Jalankan Clustering
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Hasil Klaster Terkini -->
    @if($latestRun && $latestRun->assignments->count() > 0)
        <div class="bg-white rounded-2xl border border-[#DCE7F2] shadow-sm overflow-hidden">
            <div class="p-6 border-b border-[#DCE7F2] flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-[#F5FAFF]">
                <div>
                    <h3 class="text-base font-bold text-[#0B2A4A]">Hasil Segmentasi Klaster Terkini (Run #{{ $latestRun->id }})</h3>
                    <p class="text-xs text-[#4A607A] mt-0.5">
                        Dieksekusi pada: {{ $latestRun->completed_at?->format('d M Y, H:i:s') ?? '-' }} • Algoritma: {{ $latestRun->algorithm }} (Versi {{ $latestRun->model_version }})
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                        Status: Selesai
                    </span>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#1E5AA8] text-white">
                        {{ $latestRun->assignments->count() }} UMKM Terklaster
                    </span>
                </div>
            </div>

            <!-- Tabel Hasil Assignment UMKM -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 font-semibold border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4">UMKM</th>
                            <th class="px-4 py-4">Jenis Produk</th>
                            <th class="px-4 py-4">Jangkauan</th>
                            <th class="px-4 py-4">Pelayanan</th>
                            <th class="px-4 py-4">Legalitas</th>
                            <th class="px-4 py-4">Kepemilikan</th>
                            <th class="px-6 py-4 text-right">Klaster K-Modes</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($latestRun->assignments as $assign)
                            @php $umkm = $assign->umkm; @endphp
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-900">
                                        <a href="{{ route('admin.umkm.show', $umkm->id) }}" class="hover:text-[#1E5AA8]">
                                            {{ $umkm->name }}
                                        </a>
                                    </div>
                                    <div class="text-xs text-slate-400 truncate max-w-xs">{{ $umkm->address }}</div>
                                </td>
                                <td class="px-4 py-4">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                        {{ $umkm->product_type_label ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-4 py-4">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                        {{ $umkm->market_reach_label ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-4 py-4">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        {{ $umkm->service_type_label ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-4 py-4">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $umkm->business_legality === 'memiliki_legalitas' ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                                        {{ $umkm->business_legality_label ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-4 py-4">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-purple-50 text-purple-700 border border-purple-200">
                                        {{ $umkm->ownership_status_label ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-[#EAF3FB] text-[#1E5AA8] border border-[#DCE7F2]">
                                        <span class="w-2 h-2 rounded-full bg-[#1E5AA8]"></span>
                                        {{ $assign->cluster_label }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Riwayat Eksekusi Clustering -->
    <div class="bg-white rounded-2xl border border-[#DCE7F2] shadow-sm overflow-hidden">
        <div class="p-6 border-b border-[#DCE7F2]">
            <h3 class="text-base font-bold text-[#0B2A4A]">Riwayat Eksekusi Clustering</h3>
            <p class="text-xs text-[#4A607A] mt-0.5">Catatan audit riwayat penjalanan algoritma K-Modes dari database</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 font-semibold border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3.5">ID & Waktu</th>
                        <th class="px-6 py-3.5">Algoritma</th>
                        <th class="px-6 py-3.5">Jumlah Klaster (k)</th>
                        <th class="px-6 py-3.5">Data Diproses</th>
                        <th class="px-6 py-3.5">Cost</th>
                        <th class="px-6 py-3.5">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($runs as $run)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4">
                                <span class="font-bold text-slate-800">#{{ $run->id }}</span>
                                <span class="text-xs text-slate-400 block">{{ $run->created_at->format('d M Y, H:i') }}</span>
                            </td>
                            <td class="px-6 py-4 font-mono text-xs uppercase">{{ $run->algorithm }}</td>
                            <td class="px-6 py-4 font-bold text-slate-900">{{ $run->cluster_count }}</td>
                            <td class="px-6 py-4">{{ $run->data_count }} UMKM</td>
                            <td class="px-6 py-4 font-mono text-xs">{{ $run->cost !== null ? number_format($run->cost, 2) : '-' }}</td>
                            <td class="px-6 py-4">
                                @if($run->status === 'completed')
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Selesai</span>
                                @elseif($run->status === 'running')
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">Berjalan</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-800">Gagal</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-400">
                                Belum ada riwayat clustering yang tersimpan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
