import { useEffect } from 'react';

import createPublicMapPopup from '../map/publicMapPopup';

export function usePublicLeaflet(ref, { endpoint, location, profile = false }) {
    useEffect(() => {
        const L = window.L;
        if (!L || !ref.current || (!endpoint && !location)) return;

        const container = ref.current;
        const center = location ? [location.lat, location.lng] : [-7.8038, 111.9861];
        const reduced = profile && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const options = profile ? {
            scrollWheelZoom: false,
            zoomControl: false,
            zoomAnimation: !reduced,
            markerZoomAnimation: !reduced,
            fadeAnimation: !reduced,
            inertia: !reduced,
        } : endpoint ? { scrollWheelZoom: false } : {};
        const map = L.map(container, options).setView(center, endpoint ? 15 : 16);
        if (profile) L.control.zoom({ zoomInTitle: 'Perbesar peta', zoomOutTitle: 'Perkecil peta' }).addTo(map);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
        }).addTo(map);

        const request = new AbortController();
        let resizeObserver;
        if (endpoint) {
            fetch(endpoint, { signal: request.signal })
                .then(response => response.json())
                .then(({ status, data }) => {
                    if (request.signal.aborted || status !== 'success' || !data.length) return;
                    const bounds = data.map(item => {
                        const point = [item.lat, item.lng];
                        L.marker(point).addTo(map).bindPopup(createPublicMapPopup(item, true));
                        return point;
                    });
                    map.fitBounds(bounds, { padding: [30, 30] });
                })
                .catch(error => {
                    if (!request.signal.aborted) console.error('Gagal memuat titik peta GIS:', error);
                });
        } else {
            const icon = L.divIcon({
                className: 'custom-detail-pin',
                html: '<div style="background-color: #1E5AA8; width: 34px; height: 34px; border-radius: 50% 50% 50% 0; transform: rotate(-45deg); display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 14px rgba(11,42,74,0.35); border: 2.5px solid #ffffff;"><span style="transform: rotate(45deg); color: #ffffff; font-size: 11px; font-weight: 800; font-family: sans-serif;">📍</span></div>',
                iconSize: [34, 34],
                iconAnchor: [17, 34],
                popupAnchor: [0, -32],
            });
            const marker = L.marker(center, profile ? { icon, title: location.name } : { icon }).addTo(map);
            const popupOptions = profile ? { maxWidth: Math.max(100, Math.min(260, map.getSize().x - 48)), maxHeight: 140, autoPan: !reduced } : undefined;
            marker.bindPopup(createPublicMapPopup(location, false), popupOptions);
            if (profile) {
                marker.getElement()?.setAttribute('aria-label', location.name || 'Lokasi usaha');
                marker.on('popupopen', ({ popup }) => {
                    const close = popup.getElement()?.querySelector('.leaflet-popup-close-button');
                    close?.setAttribute('aria-label', 'Tutup informasi lokasi');
                    close?.setAttribute('title', 'Tutup informasi lokasi');
                });
                if (typeof ResizeObserver !== 'undefined') {
                    resizeObserver = new ResizeObserver(() => {
                        map.invalidateSize({ animate: false });
                        const popup = marker.getPopup();
                        popup.options.maxWidth = Math.max(100, Math.min(260, map.getSize().x - 48));
                        if (marker.isPopupOpen()) popup.update();
                    });
                    resizeObserver.observe(container);
                }
            }
            marker.openPopup();
        }

        return () => {
            request.abort();
            resizeObserver?.disconnect();
            map.remove();
            if (profile) L.DomEvent.off(container);
        };
    }, [ref, endpoint, location, profile]);
}
