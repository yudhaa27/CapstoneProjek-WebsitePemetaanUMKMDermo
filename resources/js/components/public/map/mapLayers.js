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
    for (const p of sorted) {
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

    const centerLat = coords.reduce((acc, c) => acc + c[0], 0) / coords.length;
    const centerLng = coords.reduce((acc, c) => acc + c[1], 0) / coords.length;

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
export function drawClusterZones(L, zonesLayer, items, visible) {
    zonesLayer.clearLayers();
    if (!visible) return;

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

export function getClusterTheme(label) {
    if (!label) return { bg: '#526174', tag: 'C0' };
    const number = /^Klaster\s+(\d+)\b/i.exec(label)?.[1];
    const colors = { 1: '#1E5AA8', 2: '#0B2A4A', 3: '#047857' };
    return { bg: colors[number] ?? '#935416', tag: number ? `C${number}` : 'CK' };
}

export function createPinIcon(L, clusterLabel) {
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

export function markerPopup(item) {
    const attributes = [
        ['Jenis produk', item.product_type_label],
        ['Jangkauan pasar', item.market_reach_label],
        ['Jenis layanan', item.service_type_label],
        ['Legalitas', item.business_legality_label],
        ['Kepemilikan', item.ownership_status_label],
    ].filter(([, value]) => typeof value === 'string' && value.trim());
    const { tag } = getClusterTheme(item.cluster_label);
    const url = URL.canParse(item.detail_url, window.location.href) ? new URL(item.detail_url, window.location.href) : null;
    const profile = item.detail_url && url?.origin === window.location.origin && ['http:', 'https:'].includes(url.protocol)
        ? url.href : null;

    return `
        <div class="umkm-popup-details text-slate-700" tabindex="-1" role="group" aria-label="${escapeHtml(item.name)}">
            <div class="umkm-popup-body" role="region" aria-label="Informasi usaha">
                <h3 class="pr-9 text-base leading-snug font-bold text-primary">${escapeHtml(item.name)}</h3>
                <div class="mt-1 text-xs font-semibold text-slate-700">${escapeHtml(item.category)}</div>
                <div class="mt-1.5 text-sm leading-snug">${escapeHtml(item.address)}</div>
                ${item.phone ? `<div class="mt-1.5 text-sm">${escapeHtml(item.phone)}</div>` : ''}
                <div class="mt-3 border-t border-slate-200 pt-2.5 text-xs">
                    <div class="mb-1 font-semibold text-slate-600">Kelompok usaha</div>
                    <div class="flex items-start gap-2">
                        <span class="rounded bg-neutral-bg px-1.5 py-0.5 font-bold text-primary">${tag}</span>
                        <span class="pt-0.5 font-medium">${escapeHtml(item.cluster_label || 'Belum dikelompokkan')}</span>
                    </div>
                </div>
                ${attributes.length ? `
                    <dl class="mt-2.5 space-y-1.5 text-xs leading-snug">
                        ${attributes.map(([label, value]) => `
                            <div class="grid grid-cols-2 gap-2">
                                <dt>${label}</dt>
                                <dd class="font-semibold text-primary">${escapeHtml(value)}</dd>
                            </div>`).join('')}
                    </dl>` : ''}
            </div>
            ${profile ? `<a href="${escapeHtml(profile)}" class="umkm-popup-profile mt-3 flex min-h-11 items-center justify-between gap-2 rounded-lg border border-slate-200 bg-slate-50 px-2.5 text-sm font-semibold">Lihat profil usaha <span aria-hidden="true">&rarr;</span></a>` : ''}
        </div>
    `;
}
