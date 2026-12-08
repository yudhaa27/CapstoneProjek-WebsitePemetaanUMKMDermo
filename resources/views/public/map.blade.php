@extends('layouts.app')

@section('title', 'Peta Persebaran Lokasi UMKM Kelurahan Dermo')

@section('content')
<section class="mx-auto max-w-7xl px-4 pt-6 sm:px-6 sm:pt-8 lg:px-8" aria-labelledby="map-title">
    <header>
        <h1 id="map-title" class="text-2xl font-bold tracking-tight text-primary sm:text-3xl">Peta Persebaran UMKM</h1>
        <p class="mt-1.5 text-sm text-slate-600">Temukan lokasi usaha di Kelurahan Dermo.</p>
    </header>

    <div id="map-toolbar" class="relative z-20 mt-5 grid grid-cols-2 gap-2 sm:grid-cols-[minmax(0,1fr)_auto_auto]">
        <div class="relative col-span-2 sm:col-span-1">
            <label for="map-search" class="sr-only">Cari nama atau alamat usaha</label>
            <svg aria-hidden="true" class="pointer-events-none absolute top-3.5 left-3.5 size-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="search" id="map-search" placeholder="Cari nama atau alamat usaha"
                class="min-h-11 w-full rounded-lg border border-slate-300 bg-white py-2 pr-3 pl-10 text-base placeholder:text-slate-500 focus:border-secondary focus:outline-2 focus:outline-secondary sm:text-sm">
        </div>

        <details name="map-controls" class="group sm:relative">
            <summary class="flex min-h-11 cursor-pointer list-none items-center justify-between gap-4 rounded-lg border border-slate-300 bg-white px-4 text-sm font-semibold text-primary hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-secondary group-open:border-secondary [&::-webkit-details-marker]:hidden">
                Filter <span id="map-filter-count" class="text-xs font-medium text-secondary" hidden></span>
                <span aria-hidden="true" class="ml-auto text-xs group-open:rotate-180">&#9662;</span>
            </summary>
            <div class="absolute inset-x-0 top-full z-10 mt-2 space-y-4 rounded-lg border border-slate-200 bg-white p-4 shadow-md sm:inset-x-auto sm:right-0 sm:w-72">
                <div>
                    <label for="map-category" class="mb-1.5 block text-sm font-semibold text-primary">Kategori usaha</label>
                    <select id="map-category" class="min-h-10 w-full rounded-md border border-slate-300 bg-white px-2.5 text-sm focus:outline-2 focus:outline-secondary">
                        <option value="">Semua kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="map-cluster" class="mb-1.5 block text-sm font-semibold text-primary">Klaster usaha</label>
                    <select id="map-cluster" class="min-h-10 w-full rounded-md border border-slate-300 bg-white px-2.5 text-sm focus:outline-2 focus:outline-secondary">
                        <option value="">Semua klaster</option>
                        @foreach($clusters as $cluster)
                            <option value="{{ $cluster }}">{{ $cluster }}</option>
                        @endforeach
                    </select>
                </div>

                <label class="flex min-h-9 cursor-pointer items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" id="toggle-cluster-zones" class="size-4 shrink-0 accent-secondary focus-visible:outline-2 focus-visible:outline-secondary">
                    Tampilkan arsiran klaster
                </label>

                <button type="button" id="btn-reset-map" class="rounded text-sm font-semibold text-secondary underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-secondary">
                    Reset pencarian dan filter
                </button>
            </div>
        </details>

        <details name="map-controls" class="group sm:relative">
            <summary class="flex min-h-11 cursor-pointer list-none items-center justify-between gap-4 rounded-lg border border-slate-300 bg-white px-4 text-sm font-semibold text-primary hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-secondary group-open:border-secondary [&::-webkit-details-marker]:hidden">
                Legenda <span aria-hidden="true" class="ml-auto text-xs group-open:rotate-180">&#9662;</span>
            </summary>
            <div class="absolute inset-x-0 top-full z-10 mt-2 rounded-lg border border-slate-200 bg-white p-4 shadow-md sm:inset-x-auto sm:right-0 sm:w-72">
                <ul id="map-legend" class="space-y-2.5 text-sm text-slate-700">
                    <li>Memuat penanda peta&hellip;</li>
                </ul>
            </div>
        </details>
    </div>

    <div class="mt-3 grid overflow-hidden rounded-xl border border-slate-200 bg-white lg:grid-cols-[minmax(0,1fr)_21rem] lg:grid-rows-[clamp(28rem,65svh,44rem)]">
        <div class="relative isolate h-[48svh] min-h-72 bg-slate-100 lg:h-auto lg:min-h-0">
            <div id="full-map" class="h-full w-full scroll-mt-24" role="region" aria-label="Peta lokasi UMKM"></div>
        </div>

        <aside class="flex min-h-0 min-w-0 flex-col border-t border-slate-200 lg:border-t-0 lg:border-l" aria-labelledby="map-results-title">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 px-4 py-4">
                <h2 id="map-results-title" class="text-sm font-bold text-primary">Daftar lokasi</h2>
                <p id="marker-count" role="status" class="text-xs text-slate-600">Memuat lokasi&hellip;</p>
            </div>
            <div id="umkm-list-container" class="max-h-96 min-h-0 flex-1 divide-y divide-slate-100 overflow-y-auto lg:max-h-none"></div>
        </aside>
    </div>
</section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const dermoCenter = [-7.8038, 111.9861];
        const mapContainer = document.getElementById('full-map');
        const list = document.getElementById('umkm-list-container');
        const resultCount = document.getElementById('marker-count');
        const searchField = document.getElementById('map-search');
        const categoryField = document.getElementById('map-category');
        const clusterField = document.getElementById('map-cluster');
        const zonesToggle = document.getElementById('toggle-cluster-zones');
        const filterCount = document.getElementById('map-filter-count');
        const legend = document.getElementById('map-legend');
        if (!window.L) {
            mapContainer.textContent = 'Peta belum bisa dimuat. Coba muat ulang halaman.';
            mapContainer.classList.add('grid', 'place-items-center', 'p-4', 'text-center', 'text-sm', 'text-slate-600');
            resultCount.textContent = 'Peta tidak tersedia';
            legend.textContent = 'Belum ada penanda untuk ditampilkan.';
            return;
        }
        const map = L.map(mapContainer, { scrollWheelZoom: false }).setView(dermoCenter, 15);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        const markersLayer = L.layerGroup().addTo(map);
        const zonesLayer = L.layerGroup().addTo(map);
        let allMarkersData = [];
        let leafletMarkers = [];
        let activeRequest;

        function escapeHtml(value) {
            const entities = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' };
            return String(value ?? '').replace(/[&<>"']/g, character => entities[character]);
        }

        // Convex Hull calculation function (Monotone Chain)
        function getConvexHull(points) {
            if (points.length < 3) return points;
            const sorted = points.slice().sort((a, b) => a[0] === b[0] ? a[1] - b[1] : a[0] - b[0]);
            const crossProduct = (o, a, b) => (a[0] - o[0]) * (b[1] - o[1]) - (a[1] - o[1]) * (b[0] - o[0]);

            const lower = [];
            for (let p of sorted) {
                while (lower.length >= 2 && crossProduct(lower[lower.length - 2], lower[lower.length - 1], p) <= 0) {
                    lower.pop();
                }
                lower.push(p);
            }

            const upper = [];
            for (let i = sorted.length - 1; i >= 0; i--) {
                const p = sorted[i];
                while (upper.length >= 2 && crossProduct(upper[upper.length - 2], upper[upper.length - 1], p) <= 0) {
                    upper.pop();
                }
                upper.push(p);
            }

            lower.pop();
            upper.pop();
            return lower.concat(upper);
        }

        // Expand convex hull slightly outward so markers sit comfortably inside
        function expandPolygon(coords, paddingMeters = 80) {
            if (coords.length < 3) return coords;
            const latOffset = paddingMeters / 111320;
            const lngOffset = paddingMeters / (111320 * Math.cos(-7.8038 * Math.PI / 180));

            let centerLat = coords.reduce((acc, c) => acc + c[0], 0) / coords.length;
            let centerLng = coords.reduce((acc, c) => acc + c[1], 0) / coords.length;

            return coords.map(c => {
                const dLat = c[0] - centerLat;
                const dLng = c[1] - centerLng;
                const dist = Math.sqrt(dLat * dLat + dLng * dLng) || 1;
                return [
                    c[0] + (dLat / dist) * latOffset,
                    c[1] + (dLng / dist) * lngOffset
                ];
            });
        }

        // Render visual cluster sectors / ranges
        function drawClusterZones(items) {
            zonesLayer.clearLayers();
            if (!zonesToggle.checked) return;

            const groups = new Map();
            items.forEach(item => {
                if (!item.cluster_label) return;
                if (!groups.has(item.cluster_label)) {
                    groups.set(item.cluster_label, []);
                }
                groups.get(item.cluster_label).push(item);
            });

            groups.forEach((clusterItems, label) => {
                const theme = getClusterTheme(label);
                const points = clusterItems.map(it => [it.lat, it.lng]);

                if (points.length >= 3) {
                    const hull = getConvexHull(points);
                    const paddedHull = expandPolygon(hull, 90);

                    const polygon = L.polygon(paddedHull, {
                        color: theme.bg,
                        weight: 2,
                        dashArray: '6, 6',
                        fillColor: theme.bg,
                        fillOpacity: 0.16,
                        smoothFactor: 1.5
                    }).addTo(zonesLayer);

                    polygon.bindTooltip(`
                        <div class="px-2 py-1 text-xs">
                            <span class="font-bold text-slate-900 block">${escapeHtml(label)}</span>
                            <span class="text-[10px] text-slate-500 block">Sebaran ${clusterItems.length} lokasi</span>
                        </div>
                    `, { sticky: true, opacity: 0.95 });

                    // Add soft circle buffer around individual points
                    clusterItems.forEach(it => {
                        L.circle([it.lat, it.lng], {
                            radius: 120,
                            color: theme.bg,
                            weight: 1,
                            fillColor: theme.bg,
                            fillOpacity: 0.1
                        }).addTo(zonesLayer);
                    });
                } else {
                    // For 1 or 2 points, draw circle buffer range
                    clusterItems.forEach(it => {
                        const circle = L.circle([it.lat, it.lng], {
                            radius: 200,
                            color: theme.bg,
                            weight: 2,
                            dashArray: '4, 4',
                            fillColor: theme.bg,
                            fillOpacity: 0.15
                        }).addTo(zonesLayer);

                        circle.bindTooltip(`
                            <div class="px-2 py-1 text-xs">
                                <span class="font-bold text-slate-900 block">${escapeHtml(label)}</span>
                            </div>
                        `, { sticky: true, opacity: 0.95 });
                    });

                    // If 2 points, connect them with a corridor line
                    if (points.length === 2) {
                        L.polyline(points, {
                            color: theme.bg,
                            weight: 2,
                            dashArray: '6, 6',
                            opacity: 0.6
                        }).addTo(zonesLayer);
                    }
                }
            });
        }

        function getClusterTheme(label) {
            if (!label) return { bg: '#526174', tag: 'C0' };
            const number = /^Klaster\s+(\d+)\b/i.exec(label)?.[1];
            const colors = { 1: '#1E5AA8', 2: '#0B2A4A', 3: '#047857' };
            return { bg: colors[number] ?? '#935416', tag: number ? `C${number}` : 'CK' };
        }

        function createPinIcon(clusterLabel) {
            const theme = getClusterTheme(clusterLabel);
            return L.divIcon({
                className: 'custom-cluster-pin',
                html: `
                    <span class="grid size-7 place-items-center rounded-full border-2 border-white text-[10px] font-bold text-white shadow-sm" style="background-color: ${theme.bg}">${theme.tag}</span>
                `,
                iconSize: [28, 28],
                iconAnchor: [14, 14],
                popupAnchor: [0, -12]
            });
        }

        function renderLegend(items) {
            const labels = [...new Set(items.map(item => item.cluster_label || ''))];
            labels.sort((a, b) => {
                if (!a) return 1;
                if (!b) return -1;
                return a.localeCompare(b, 'id', { numeric: true });
            });
            legend.innerHTML = labels.map(label => {
                const theme = getClusterTheme(label);
                return `
                    <li class="flex items-start gap-2.5">
                        <span aria-hidden="true" class="grid size-7 shrink-0 place-items-center rounded-full text-[10px] font-bold text-white" style="background-color: ${theme.bg}">${theme.tag}</span>
                        <span class="pt-0.5"><span class="sr-only">${theme.tag}: </span>${escapeHtml(label || 'Belum dikelompokkan')}</span>
                    </li>
                `;
            }).join('') || '<li>Belum ada penanda untuk ditampilkan.</li>';
        }

        function renderList(items) {
            resultCount.textContent = `${items.length} lokasi`;
            if (items.length === 0) {
                list.innerHTML = '<p class="p-4 text-sm text-slate-600">Tidak ada lokasi yang cocok. Ubah pencarian atau filter.</p>';
                return;
            }

            list.innerHTML = items.map((item, index) => {
                const theme = getClusterTheme(item.cluster_label);
                return `
                    <button type="button" data-marker-index="${index}" class="flex w-full items-start gap-3 px-4 py-3.5 text-left hover:bg-slate-50 focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-secondary aria-[current=location]:bg-neutral-bg">
                        <span aria-hidden="true" class="mt-0.5 grid size-7 shrink-0 place-items-center rounded-full text-[10px] font-bold text-white" style="background-color: ${theme.bg}">${theme.tag}</span>
                        <span class="min-w-0 flex-1">
                            <span class="block text-sm font-bold text-primary">${escapeHtml(item.name)}</span>
                            <span class="mt-0.5 block text-xs text-slate-600">${escapeHtml(item.category)}</span>
                            <span class="mt-1 block text-xs leading-relaxed text-slate-600">${escapeHtml(item.address)}</span>
                        </span>
                        <span aria-hidden="true" class="mt-1 text-sm text-secondary">&rarr;</span>
                    </button>
                `;
            }).join('');
        }

        function markerPopup(item) {
            return `
                <div class="w-52 max-w-full px-1 text-slate-700">
                    <div class="text-xs text-slate-600">${escapeHtml(item.category)}</div>
                    <h3 class="mt-1 text-base leading-tight font-bold text-primary">${escapeHtml(item.name)}</h3>
                    <div class="mt-1.5 text-xs leading-relaxed">${escapeHtml(item.address)}</div>
                    <dl class="mt-3 space-y-1 border-t border-slate-200 pt-2 text-xs">
                        <div class="flex justify-between gap-2"><dt>Klaster</dt><dd class="text-right font-semibold">${escapeHtml(item.cluster_label || 'Belum dikelompokkan')}</dd></div>
                        <div class="flex justify-between gap-2"><dt>Pasar</dt><dd class="text-right font-semibold">${escapeHtml(item.market_reach_label || '—')}</dd></div>
                        <div class="flex justify-between gap-2"><dt>Layanan</dt><dd class="text-right font-semibold">${escapeHtml(item.service_type_label || '—')}</dd></div>
                        <div class="flex justify-between gap-2"><dt>Legalitas</dt><dd class="text-right font-semibold">${escapeHtml(item.business_legality_label || '—')}</dd></div>
                    </dl>
                    ${item.phone ? `<div class="mt-2 text-xs">${escapeHtml(item.phone)}</div>` : ''}
                    <a href="${escapeHtml(item.detail_url)}" class="mt-2 inline-flex min-h-9 items-center font-semibold text-secondary underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-secondary">Detail UMKM &rarr;</a>
                </div>
            `;
        }

        function updateFilterCount() {
            const count = Number(Boolean(categoryField.value)) + Number(Boolean(clusterField.value)) + Number(zonesToggle.checked);
            filterCount.hidden = count === 0;
            filterCount.textContent = count ? `(${count})` : '';
        }

        async function loadMapData() {
            activeRequest?.abort();
            const request = new AbortController();
            activeRequest = request;
            const url = new URL("{{ route('api.map.data') }}", window.location.origin);
            const search = searchField.value.trim();
            if (search) url.searchParams.set('search', search);
            if (categoryField.value) url.searchParams.set('category', categoryField.value);
            if (clusterField.value) url.searchParams.set('cluster', clusterField.value);
            resultCount.textContent = 'Memuat lokasi…';

            try {
                const response = await fetch(url, { signal: request.signal });
                if (!response.ok) throw new Error('Map data request failed');
                const payload = await response.json();
                if (!Array.isArray(payload.data)) throw new Error('Invalid map data');
                if (request.signal.aborted) return;

                markersLayer.clearLayers();
                allMarkersData = payload.data;
                leafletMarkers = allMarkersData.map((item, index) => L.marker([item.lat, item.lng], {
                    icon: createPinIcon(item.cluster_label),
                    title: item.name,
                }).addTo(markersLayer).bindPopup(markerPopup(item)).on('popupopen', () => {
                    list.querySelector('[aria-current]')?.removeAttribute('aria-current');
                    list.querySelector(`[data-marker-index="${index}"]`)?.setAttribute('aria-current', 'location');
                }));

                renderList(allMarkersData);
                renderLegend(allMarkersData);
                drawClusterZones(allMarkersData);
                if (allMarkersData.length) {
                    map.fitBounds(allMarkersData.map(item => [item.lat, item.lng]), {
                        padding: [32, 32],
                        maxZoom: 17,
                        animate: false
                    });
                }
            } catch (error) {
                if (request.signal.aborted) return;
                markersLayer.clearLayers();
                zonesLayer.clearLayers();
                allMarkersData = [];
                leafletMarkers = [];
                resultCount.textContent = 'Gagal memuat lokasi';
                list.innerHTML = '<p class="p-4 text-sm text-slate-600">Data lokasi belum bisa dimuat. Coba lagi lewat menu Filter.</p>';
                renderLegend([]);
            }
        }

        list.addEventListener('click', event => {
            const row = event.target.closest('[data-marker-index]');
            if (!row) return;

            const index = Number(row.dataset.markerIndex);
            const item = allMarkersData[index];
            map.setView([item.lat, item.lng], 17);
            leafletMarkers[index].openPopup();

            if (mapContainer.getBoundingClientRect().top < 80) {
                mapContainer.scrollIntoView({ block: 'start' });
                mapContainer.focus({ preventScroll: true });
            }
        });

        document.getElementById('map-toolbar').addEventListener('keydown', event => {
            if (event.key !== 'Escape') return;
            const panel = event.target.closest('details[open]');
            if (panel) {
                panel.open = false;
                panel.querySelector('summary').focus();
            }
        });

        let debounceTimer;
        searchField.addEventListener('input', () => {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(loadMapData, 300);
        });

        [categoryField, clusterField].forEach(field => {
            field.addEventListener('change', () => {
                clearTimeout(debounceTimer);
                updateFilterCount();
                loadMapData();
            });
        });
        zonesToggle.addEventListener('change', () => {
            updateFilterCount();
            drawClusterZones(allMarkersData);
        });

        document.getElementById('btn-reset-map').addEventListener('click', () => {
            clearTimeout(debounceTimer);
            searchField.value = '';
            categoryField.value = '';
            clusterField.value = '';
            zonesToggle.checked = false;
            updateFilterCount();
            map.setView(dermoCenter, 15);
            loadMapData();
        });

        loadMapData();
    });
</script>
@endpush
