@extends('layouts.admin')

@section('title', 'Edit UMKM: ' . $umkm->name)
@section('page_title', 'Perbarui Data UMKM')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200/80 shadow-sm">
        <div class="border-b border-slate-100 pb-4 mb-6 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900">Perbarui Profil UMKM</h2>
                <p class="text-xs text-slate-500">Ubah data profil, status publikasi, atau perbarui titik koordinat lokasi</p>
            </div>
            <a href="{{ route('admin.umkm.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800 transition">
                &larr; Kembali ke Daftar
            </a>
        </div>

        <form action="{{ route('admin.umkm.update', $umkm->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Baris 1: Nama Usaha & Kategori -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Nama Usaha / Merk <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" id="name" value="{{ old('name', $umkm->name) }}" required
                        class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition">
                </div>

                <div>
                    <label for="category_id" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Kategori Usaha <span class="text-red-500">*</span>
                    </label>
                    <select name="category_id" id="category_id" required
                        class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $umkm->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Baris 2: Deskripsi Usaha -->
            <div>
                <label for="description" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                    Deskripsi Usaha
                </label>
                <textarea name="description" id="description" rows="3"
                    class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition">{{ old('description', $umkm->description) }}</textarea>
            </div>

            <!-- Baris 3: Alamat Lengkap -->
            <div>
                <label for="address" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                    Alamat Lengkap <span class="text-red-500">*</span>
                </label>
                <textarea name="address" id="address" rows="2" required
                    class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition">{{ old('address', $umkm->address) }}</textarea>
            </div>

            <!-- Baris 4: 5 Atribut Clustering K-Modes (Kategori Baku) -->
            <div class="p-6 rounded-2xl bg-[#F5FAFF] border border-[#DCE7F2] shadow-sm space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-[#DCE7F2] pb-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-[#1E5AA8] text-white text-xs font-bold">5</span>
                            <h3 class="text-sm font-bold text-[#0B2A4A] tracking-tight">
                                Atribut Kategorikal Clustering K-Modes
                            </h3>
                        </div>
                        <p class="text-xs text-[#4A607A] mt-0.5">
                            Pilihan baku bertipe kategorikal untuk analisis klaster K-Modes. Dropdown menjamin konsistensi kategori di database.
                        </p>
                    </div>
                    @if($umkm->latestClusterAssignment)
                        <span class="self-start sm:self-auto inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#EAF3FB] text-[#1E5AA8] border border-[#DCE7F2]">
                            Klaster Saat Ini: {{ $umkm->latestClusterAssignment->cluster_label }}
                        </span>
                    @else
                        <span class="self-start sm:self-auto inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                            Belum Terklaster
                        </span>
                    @endif
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    <!-- 1. Jenis Produk -->
                    <div>
                        <label for="product_type" class="block text-xs font-semibold text-[#0B2A4A] uppercase tracking-wider mb-1.5">
                            1. Jenis Produk <span class="text-red-500">*</span>
                        </label>
                        <select name="product_type" id="product_type" required
                            class="w-full h-12 px-4 rounded-xl bg-white border border-[#DCE7F2] text-sm text-slate-800 focus:outline-none focus:border-[#1E5AA8] focus:ring-4 focus:ring-[#4FA3E0]/25 transition">
                            <option value="">-- Pilih Jenis Produk --</option>
                            @foreach($productTypes as $val => $lbl)
                                <option value="{{ $val }}" {{ old('product_type', $umkm->product_type) === $val ? 'selected' : '' }}>
                                    {{ $lbl }}
                                </option>
                            @endforeach
                        </select>
                        <span class="text-[11px] text-[#4A607A] mt-1 block">Contoh: Makanan, Kerajinan, Pakaian/Batik</span>
                    </div>

                    <!-- 2. Jangkauan Pemasaran -->
                    <div>
                        <label for="market_reach" class="block text-xs font-semibold text-[#0B2A4A] uppercase tracking-wider mb-1.5">
                            2. Jangkauan Pemasaran <span class="text-red-500">*</span>
                        </label>
                        <select name="market_reach" id="market_reach" required
                            class="w-full h-12 px-4 rounded-xl bg-white border border-[#DCE7F2] text-sm text-slate-800 focus:outline-none focus:border-[#1E5AA8] focus:ring-4 focus:ring-[#4FA3E0]/25 transition">
                            <option value="">-- Pilih Jangkauan Pemasaran --</option>
                            @foreach($marketReaches as $val => $lbl)
                                <option value="{{ $val }}" {{ old('market_reach', $umkm->market_reach) === $val ? 'selected' : '' }}>
                                    {{ $lbl }}
                                </option>
                            @endforeach
                        </select>
                        <span class="text-[11px] text-[#4A607A] mt-1 block">Cakupan distribusi produk/jasa</span>
                    </div>

                    <!-- 3. Jenis Pelayanan -->
                    <div>
                        <label for="service_type" class="block text-xs font-semibold text-[#0B2A4A] uppercase tracking-wider mb-1.5">
                            3. Jenis Pelayanan <span class="text-red-500">*</span>
                        </label>
                        <select name="service_type" id="service_type" required
                            class="w-full h-12 px-4 rounded-xl bg-white border border-[#DCE7F2] text-sm text-slate-800 focus:outline-none focus:border-[#1E5AA8] focus:ring-4 focus:ring-[#4FA3E0]/25 transition">
                            <option value="">-- Pilih Jenis Pelayanan --</option>
                            @foreach($serviceTypes as $val => $lbl)
                                <option value="{{ $val }}" {{ old('service_type', $umkm->service_type) === $val ? 'selected' : '' }}>
                                    {{ $lbl }}
                                </option>
                            @endforeach
                        </select>
                        <span class="text-[11px] text-[#4A607A] mt-1 block">Layanan offline, online, atau keduanya</span>
                    </div>

                    <!-- 4. Legalitas Usaha -->
                    <div>
                        <label for="business_legality" class="block text-xs font-semibold text-[#0B2A4A] uppercase tracking-wider mb-1.5">
                            4. Legalitas Usaha <span class="text-red-500">*</span>
                        </label>
                        <select name="business_legality" id="business_legality" required
                            class="w-full h-12 px-4 rounded-xl bg-white border border-[#DCE7F2] text-sm text-slate-800 focus:outline-none focus:border-[#1E5AA8] focus:ring-4 focus:ring-[#4FA3E0]/25 transition">
                            <option value="">-- Pilih Status Legalitas --</option>
                            @foreach($legalityStatuses as $val => $lbl)
                                <option value="{{ $val }}" {{ old('business_legality', $umkm->business_legality) === $val ? 'selected' : '' }}>
                                    {{ $lbl }}
                                </option>
                            @endforeach
                        </select>
                        <span class="text-[11px] text-[#4A607A] mt-1 block">Kepemilikan izin resmi (NIB/PIRT/Halal)</span>
                    </div>

                    <!-- 5. Status Kepemilikan -->
                    <div>
                        <label for="ownership_status" class="block text-xs font-semibold text-[#0B2A4A] uppercase tracking-wider mb-1.5">
                            5. Status Kepemilikan <span class="text-red-500">*</span>
                        </label>
                        <select name="ownership_status" id="ownership_status" required
                            class="w-full h-12 px-4 rounded-xl bg-white border border-[#DCE7F2] text-sm text-slate-800 focus:outline-none focus:border-[#1E5AA8] focus:ring-4 focus:ring-[#4FA3E0]/25 transition">
                            <option value="">-- Pilih Status Kepemilikan --</option>
                            @foreach($ownershipStatuses as $val => $lbl)
                                <option value="{{ $val }}" {{ old('ownership_status', $umkm->ownership_status) === $val ? 'selected' : '' }}>
                                    {{ $lbl }}
                                </option>
                            @endforeach
                        </select>
                        <span class="text-[11px] text-[#4A607A] mt-1 block">Status tempat operasional usaha</span>
                    </div>

                    <!-- Skala Usaha (Profil Tambahan) -->
                    <div>
                        <label for="business_scale" class="block text-xs font-semibold text-[#0B2A4A] uppercase tracking-wider mb-1.5">
                            Skala Usaha <span class="text-red-500">*</span>
                        </label>
                        <select name="business_scale" id="business_scale" required
                            class="w-full h-12 px-4 rounded-xl bg-white border border-[#DCE7F2] text-sm text-slate-800 focus:outline-none focus:border-[#1E5AA8] focus:ring-4 focus:ring-[#4FA3E0]/25 transition">
                            <option value="mikro" {{ old('business_scale', $umkm->business_scale) === 'mikro' ? 'selected' : '' }}>Usaha Mikro</option>
                            <option value="kecil" {{ old('business_scale', $umkm->business_scale) === 'kecil' ? 'selected' : '' }}>Usaha Kecil</option>
                            <option value="menengah" {{ old('business_scale', $umkm->business_scale) === 'menengah' ? 'selected' : '' }}>Usaha Menengah</option>
                        </select>
                        <span class="text-[11px] text-[#4A607A] mt-1 block">Estimasi modal kerja & omzet</span>
                    </div>
                </div>

                <!-- Hidden sales_channel for backwards compatibility -->
                <input type="hidden" name="sales_channel" id="sales_channel" value="{{ old('sales_channel', $umkm->sales_channel ?? 'gabungan') }}">
            </div>

            <!-- Baris 5: Kontak, Status, Foto -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div>
                    <label for="public_phone" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        No. Telepon / WhatsApp
                    </label>
                    <input type="text" name="public_phone" id="public_phone" value="{{ old('public_phone', $umkm->public_phone) }}"
                        class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition">
                </div>

                <div>
                    <label for="status" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Status Publikasi <span class="text-red-500">*</span>
                    </label>
                    <select name="status" id="status" required
                        class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition">
                        <option value="published" {{ old('status', $umkm->status) == 'published' ? 'selected' : '' }}>Terpublikasi</option>
                        <option value="draft" {{ old('status', $umkm->status) == 'draft' ? 'selected' : '' }}>Draf</option>
                        <option value="archived" {{ old('status', $umkm->status) == 'archived' ? 'selected' : '' }}>Arsip</option>
                    </select>
                </div>

                <div>
                    <label for="photo" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Ganti Foto Usaha (Opsional)
                    </label>
                    <input type="file" name="photo" id="photo" accept="image/jpeg,image/png,image/webp"
                        class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                    @if($umkm->photo_path)
                        <div class="mt-2 flex items-center gap-2">
                            <img src="{{ asset('storage/' . $umkm->photo_path) }}" alt="{{ $umkm->name }}" class="w-10 h-10 object-cover rounded-lg border">
                            <span class="text-[11px] text-slate-500">Foto saat ini</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Baris 6: Peta Titik Koordinat -->
            <div class="border-t border-slate-100 pt-6">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Perbarui Titik Lokasi Peta</h3>
                        <p class="text-xs text-slate-500">Perbarui lokasi menggunakan link sharelock, GPS perangkat, atau geser penanda di peta.</p>
                    </div>
                </div>

                <!-- Smart Location Helper Card (Sharelock & GPS) -->
                <div class="mb-4 p-4 rounded-2xl bg-gradient-to-br from-[#F0F7FD] via-white to-[#F8FAFC] border border-[#DCE7F2] shadow-xs space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                        <span class="text-xs font-bold text-[#0B2A4A] flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-[#1E5AA8]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                            Tempel Link Sharelock / Google Maps Baru
                        </span>
                        <span class="text-[11px] text-slate-500">Mendukung link share WhatsApp, Google Maps, atau koordinat angka</span>
                    </div>

                    <!-- Input Sharelock + Tombol Ekstrak -->
                    <div class="flex flex-col sm:flex-row items-stretch gap-2">
                        <div class="relative flex-1">
                            <input type="text" id="sharelock-input" placeholder="Tempel link Google Maps atau sharelock di sini... (contoh: https://maps.app.goo.gl/...)"
                                class="w-full h-11 pl-10 pr-3 rounded-xl bg-white border border-[#DCE7F2] text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1E5AA8] transition">
                            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <button type="button" id="btn-parse-sharelock" class="h-11 px-4 rounded-xl bg-[#1E5AA8] hover:bg-[#164785] text-white text-xs font-bold flex items-center justify-center gap-1.5 shadow-sm transition whitespace-nowrap">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Terapkan Lokasi</span>
                        </button>
                    </div>

                    <!-- Feedback Alert Message -->
                    <div id="sharelock-feedback" class="text-xs px-3 py-2 rounded-xl hidden"></div>

                    <!-- Quick Action Buttons -->
                    <div class="flex flex-wrap items-center gap-2 pt-2 border-t border-[#E2EDF9]">
                        <button type="button" id="btn-get-current-location" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-bold transition">
                            <svg class="w-3.5 h-3.5 text-emerald-600 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>📍 Ambil Titik GPS Saya Saat Ini</span>
                        </button>
                        <button type="button" id="btn-use-kelurahan" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium transition">
                            <span>🏛️ Pusatkan ke Dermo</span>
                        </button>
                        <span class="text-[11px] text-slate-400 ml-auto hidden sm:inline">
                            Atau klik/geser penanda langsung pada peta
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="latitude" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Latitude</label>
                        <input type="number" step="any" name="latitude" id="latitude" value="{{ old('latitude', $umkm->latitude ?? -7.8034) }}"
                            class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-[#1E5AA8] transition">
                    </div>
                    <div>
                        <label for="longitude" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Longitude</label>
                        <input type="number" step="any" name="longitude" id="longitude" value="{{ old('longitude', $umkm->longitude ?? 111.9861) }}"
                            class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-[#1E5AA8] transition">
                    </div>
                </div>

                <div id="picker-map" class="w-full h-80 rounded-2xl border border-slate-200 overflow-hidden shadow-inner"></div>
            </div>

            <!-- Submit Button Bar -->
            <div class="border-t border-slate-100 pt-6 flex items-center justify-end gap-3">
                <a href="{{ route('admin.umkm.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-md shadow-emerald-500/20 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const defaultLat = parseFloat(document.getElementById('latitude').value) || -7.8034;
        const defaultLng = parseFloat(document.getElementById('longitude').value) || 111.9861;

        const map = L.map('picker-map').setView([defaultLat, defaultLng], 16);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        let marker = L.marker([defaultLat, defaultLng], { draggable: true }).addTo(map);

        function updateInputs(lat, lng) {
            document.getElementById('latitude').value = lat.toFixed(6);
            document.getElementById('longitude').value = lng.toFixed(6);
        }

        map.on('click', function (e) {
            marker.setLatLng(e.latlng);
            updateInputs(e.latlng.lat, e.latlng.lng);
        });

        marker.on('dragend', function (e) {
            const pos = marker.getLatLng();
            updateInputs(pos.lat, pos.lng);
        });

        // Reset to center
        document.getElementById('btn-use-kelurahan').addEventListener('click', function () {
            const dermoCenter = [-7.80345, 111.98612];
            map.setView(dermoCenter, 16);
            marker.setLatLng(dermoCenter);
            updateInputs(dermoCenter[0], dermoCenter[1]);
            showFeedback('Peta berhasil dipusatkan kembali ke wilayah Kelurahan Dermo.', 'success');
        });

        function showFeedback(message, type = 'success') {
            const fb = document.getElementById('sharelock-feedback');
            fb.classList.remove('hidden', 'bg-emerald-50', 'text-emerald-700', 'border-emerald-200', 'bg-rose-50', 'text-rose-700', 'border-rose-200', 'bg-blue-50', 'text-blue-700', 'border-blue-200');
            
            const title = document.createElement('b');
            if (type === 'success') {
                fb.classList.add('bg-emerald-50', 'text-emerald-700', 'border', 'border-emerald-200');
                fb.replaceChildren("✓ ", title, ' ', message);
                title.textContent = "Berhasil:";
            } else if (type === 'loading') {
                fb.classList.add('bg-blue-50', 'text-blue-700', 'border', 'border-blue-200');
                fb.replaceChildren("⏳ ", title, ' ', message);
                title.textContent = "Memproses:";
            } else {
                fb.classList.add('bg-rose-50', 'text-rose-700', 'border', 'border-rose-200');
                fb.replaceChildren("✕ ", title, ' ', message);
                title.textContent = "Perhatian:";
            }
        }

        function applyCoordinates(lat, lng, sourceLabel = 'Link Sharelock') {
            const numLat = parseFloat(lat);
            const numLng = parseFloat(lng);
            if (isNaN(numLat) || isNaN(numLng)) return;

            updateInputs(numLat, numLng);
            marker.setLatLng([numLat, numLng]);
            map.setView([numLat, numLng], 17);
            showFeedback(`Titik lokasi berhasil diterapkan dari ${sourceLabel} (${numLat.toFixed(6)}, ${numLng.toFixed(6)}).`, 'success');
        }

        // Parse Sharelock URL / Text
        document.getElementById('btn-parse-sharelock').addEventListener('click', function () {
            const input = document.getElementById('sharelock-input').value.trim();
            if (!input) {
                showFeedback('Silakan tempel link Google Maps atau koordinat terlebih dahulu.', 'error');
                return;
            }

            // Client-side regex parsing first: matches -7.8034, 111.9861 or @-7.8034,111.9861 or ?q=-7.8034,111.9861
            const coordRegex = /(-?\d{1,2}\.\d{3,})[,\s]+(\d{1,3}\.\d{3,})/;
            const match = input.match(coordRegex);

            if (match) {
                applyCoordinates(match[1], match[2], 'link/koordinat');
                return;
            }

            // If it's a shortened link (maps.app.goo.gl or goo.gl/maps), call backend resolver
            if (input.includes('goo.gl') || input.includes('maps.app') || input.includes('http')) {
                showFeedback('Menghubungkan dan mengekstrak koordinat dari link...', 'loading');

                fetch("{{ route('admin.umkm.resolve-location') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ url: input })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        applyCoordinates(data.lat, data.lng, 'Google Maps');
                    } else {
                        showFeedback(data.message || 'Link tidak dapat dibedah koordinatnya.', 'error');
                    }
                })
                .catch(err => {
                    showFeedback('Gagal menghubungi server untuk membedah link.', 'error');
                });
            } else {
                showFeedback('Format tidak dikenali. Pastikan link Google Maps atau koordinat angka valid.', 'error');
            }
        });

        // Current GPS Location
        document.getElementById('btn-get-current-location').addEventListener('click', function () {
            if (!navigator.geolocation) {
                showFeedback('Perangkat atau browser Anda tidak mendukung fitur GPS Geolocation.', 'error');
                return;
            }

            showFeedback('Mengambil koordinat GPS dari perangkat Anda...', 'loading');

            navigator.geolocation.getCurrentPosition(
                function (position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    const accuracy = Math.round(position.coords.accuracy || 0);
                    applyCoordinates(lat, lng, `GPS Perangkat (Akurasi: ±${accuracy}m)`);
                },
                function (error) {
                    let errMsg = 'Tidak dapat mengambil lokasi GPS.';
                    if (error.code === error.PERMISSION_DENIED) errMsg = 'Izin akses lokasi ditolak oleh browser.';
                    else if (error.code === error.POSITION_UNAVAILABLE) errMsg = 'Informasi lokasi tidak tersedia pada perangkat.';
                    else if (error.code === error.TIMEOUT) errMsg = 'Waktu permintaan lokasi habis.';
                    showFeedback(errMsg, 'error');
                },
                { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
            );
        });
    });
</script>
@endpush
