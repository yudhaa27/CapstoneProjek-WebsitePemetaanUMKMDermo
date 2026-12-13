import { useEffect, useRef, useState } from 'react';
import { createPinIcon, drawClusterZones, markerPopup } from '../components/public/map/mapLayers';

const center = [-7.8038, 111.9861];
const initialFilters = { search: '', category: '', cluster: '', zones: false };

function hasValidCoordinates(item) {
    return Number.isFinite(item?.lat) && Math.abs(item.lat) <= 90
        && Number.isFinite(item?.lng) && Math.abs(item.lng) <= 180;
}

export default function useMainUmkmMap(containerRef, endpoint) {
    const [filters, setFilters] = useState(initialFilters);
    const [items, setItems] = useState([]);
    const [selection, setSelection] = useState(null);
    const [status, setStatus] = useState('initial');
    const [isLoading, setIsLoading] = useState(false);
    const controls = useRef(null);

    useEffect(() => {
        const L = window.L;
        const container = containerRef.current;
        if (!L || !container) {
            setStatus('unavailable');
            return;
        }

        let map = L.map(container, { scrollWheelZoom: false }).setView(center, 15);
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        }).addTo(map);

        const markers = L.layerGroup().addTo(map);
        const zones = L.layerGroup().addTo(map);
        const markersById = new Map();
        let results = [];
        let zonesVisible = false;
        let activeRequest;
        let searchTimer;
        let resizeFrame;

        const resizeObserver = new ResizeObserver(() => {
            cancelAnimationFrame(resizeFrame);
            resizeFrame = requestAnimationFrame(() => map?.invalidateSize());
        });
        resizeObserver.observe(container);

        function clearMarkers() {
            markersById.forEach(marker => marker.off('popupopen').unbindPopup());
            markers.clearLayers();
            markersById.clear();
        }

        async function load({ search, category, cluster }) {
            activeRequest?.abort();
            const request = new AbortController();
            activeRequest = request;
            const url = new URL(endpoint, window.location.origin);
            const keyword = search.trim();
            if (keyword) url.searchParams.set('search', keyword);
            if (category) url.searchParams.set('category', category);
            if (cluster) url.searchParams.set('cluster', cluster);
            setIsLoading(true);

            try {
                const response = await fetch(url, { signal: request.signal });
                if (!response.ok) throw new Error('Map data request failed');
                const payload = await response.json();
                if (!Array.isArray(payload.data)) throw new Error('Invalid map data');
                if (request.signal.aborted) return;

                clearMarkers();
                results = Array.from(new Map(payload.data.filter(hasValidCoordinates).map(item => [item.id, item])).values());
                results.forEach(item => {
                    const marker = L.marker([item.lat, item.lng], {
                        icon: createPinIcon(L, item.cluster_label),
                        title: item.name,
                    }).addTo(markers).bindPopup(markerPopup(item))
                        .on('popupopen', () => setSelection({ id: item.id }));
                    markersById.set(item.id, marker);
                });
                setSelection(null);
                setItems(results);
                setStatus('ready');
                drawClusterZones(L, zones, results, zonesVisible);
                if (results.length) {
                    map.fitBounds(results.map(item => [item.lat, item.lng]), {
                        padding: [32, 32],
                        maxZoom: 17,
                        animate: false,
                    });
                }
            } catch {
                if (request.signal.aborted) return;
                clearMarkers();
                zones.clearLayers();
                results = [];
                setSelection(null);
                setItems(results);
                setStatus('error');
            } finally {
                if (!request.signal.aborted) setIsLoading(false);
            }
        }

        controls.current = {
            search(nextFilters) {
                clearTimeout(searchTimer);
                activeRequest?.abort();
                setIsLoading(true);
                searchTimer = setTimeout(() => load(nextFilters), 300);
            },
            filter(nextFilters) {
                clearTimeout(searchTimer);
                load(nextFilters);
            },
            zones(visible) {
                zonesVisible = visible;
                drawClusterZones(L, zones, results, zonesVisible);
            },
            reset() {
                clearTimeout(searchTimer);
                zonesVisible = false;
                map.setView(center, 15);
                load(initialFilters);
            },
            select(item) {
                const marker = markersById.get(item.id);
                if (!marker) return;
                map.setView([item.lat, item.lng], 17);
                marker.openPopup();

                if (container.getBoundingClientRect().top < 80) {
                    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                    container.scrollIntoView({ block: 'start', behavior: reduceMotion ? 'instant' : 'auto' });
                    container.focus({ preventScroll: true });
                }
            },
        };
        load(initialFilters);

        return () => {
            controls.current = null;
            clearTimeout(searchTimer);
            activeRequest?.abort();
            resizeObserver.disconnect();
            cancelAnimationFrame(resizeFrame);
            clearMarkers();
            zones.clearLayers();
            map.remove();
            // Leaflet 1.9.4 leaves its scroll handler attached to the container after remove().
            L.DomEvent.off(container);
            map = null;
        };
    }, [containerRef, endpoint]);

    return {
        items, status, isLoading, selection, filters,
        onSearch(search) {
            const next = { ...filters, search };
            setFilters(next);
            controls.current?.search(next);
        },
        onFilter(key, value) {
            const next = { ...filters, [key]: value };
            setFilters(next);
            controls.current?.filter(next);
        },
        onZones(zones) {
            setFilters({ ...filters, zones });
            controls.current?.zones(zones);
        },
        onReset() {
            setFilters(initialFilters);
            controls.current?.reset();
        },
        onRetry() {
            controls.current?.filter(filters);
        },
        onSelect(item) {
            controls.current?.select(item);
        },
    };
}
