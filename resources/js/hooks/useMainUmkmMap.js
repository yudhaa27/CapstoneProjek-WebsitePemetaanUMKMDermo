import { useEffect, useRef, useState } from 'react';
import { createPinIcon, drawClusterZones, markerPopup } from '../components/public/map/mapLayers';
import { DERMO_CENTER } from '../map/dermoCenter';

const initialFilters = { search: '', category: '', cluster: '', zones: false };

function hasValidCoordinates(item) {
    return Number.isFinite(item?.lat) && Math.abs(item.lat) <= 90
        && Number.isFinite(item?.lng) && Math.abs(item.lng) <= 180;
}

function popupSize(map) {
    const { x, y } = map.getSize();
    // Reserve space for the zoom controls, attribution, and popup framing.
    const width = Math.max(100, Math.min(272, x - 104));
    return { minWidth: width, maxWidth: width, maxHeight: Math.max(100, y - 104) };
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

        const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
        // Leaflet's default controls and popup auto-pan call the map without animation options.
        const MainMap = L.Map.extend({
            setView(latLng, zoom, options) {
                return L.Map.prototype.setView.call(this, latLng, zoom, motion.matches ? { reset: true } : options);
            },
            panBy(offset, options) {
                return L.Map.prototype.panBy.call(this, offset, motion.matches ? { ...options, animate: false } : options);
            },
        });
        let map = new MainMap(container, {
            scrollWheelZoom: false,
            zoomControl: false,
            zoomAnimation: !motion.matches,
            fadeAnimation: !motion.matches,
            markerZoomAnimation: !motion.matches,
            inertia: !motion.matches,
        }).setView(DERMO_CENTER.coordinates, DERMO_CENTER.zoom);
        L.control.zoom({ zoomInTitle: 'Perbesar peta', zoomOutTitle: 'Perkecil peta' }).addTo(map);
        function updateInertia() {
            map.options.inertia = !motion.matches;
        }
        motion.addEventListener('change', updateInertia);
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
        let selectedMarker;
        let activePopup;
        let popupMarker;

        function updatePopupTabStop(body) {
            body.tabIndex = body.scrollHeight > body.clientHeight ? 0 : -1;
        }

        const resizeObserver = new ResizeObserver(() => {
            cancelAnimationFrame(resizeFrame);
            resizeFrame = requestAnimationFrame(() => {
                map.invalidateSize();
                const size = popupSize(map);
                markersById.forEach(marker => Object.assign(marker.getPopup().options, size));
                if (activePopup) {
                    const element = activePopup.getElement();
                    const body = element.querySelector('.umkm-popup-body');
                    const scrollTop = body.scrollTop;
                    const focused = document.activeElement;
                    const focusSelector = ['.umkm-popup-body', '.umkm-popup-profile', '.umkm-popup-details']
                        .find(selector => element.contains(focused) && focused.matches(selector));
                    activePopup.update();
                    const resizedBody = element.querySelector('.umkm-popup-body');
                    updatePopupTabStop(resizedBody);
                    resizedBody.scrollTop = scrollTop;
                    if (focusSelector) element.querySelector(focusSelector)?.focus({ preventScroll: true });
                }
            });
        });
        resizeObserver.observe(container);

        function closePopupAndRestoreFocus(event) {
            event.preventDefault();
            event.stopPropagation();
            const marker = popupMarker;
            activePopup.close();
            marker?.getElement()?.focus({ preventScroll: true });
        }

        function handlePopupKeyboard(event) {
            if (!activePopup) return;
            if (event.key === 'Escape') {
                closePopupAndRestoreFocus(event);
                return;
            }
            if (!activePopup.getElement().contains(event.target)) return;
            const close = event.target.closest('.leaflet-popup-close-button');
            if (close && (event.key === 'Enter' || event.key === ' ')) {
                closePopupAndRestoreFocus(event);
            }
        }

        function handlePopupClick(event) {
            if (event.target.closest('.leaflet-popup-close-button') && activePopup?.getElement().contains(document.activeElement)) {
                closePopupAndRestoreFocus(event);
            }
        }

        container.addEventListener('keydown', handlePopupKeyboard);
        container.addEventListener('click', handlePopupClick, true);

        function clearMarkers() {
            activePopup?.close();
            markersById.forEach(marker => marker.off('popupopen popupclose').unbindPopup());
            markers.clearLayers();
            markersById.clear();
            selectedMarker = null;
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
                const popupOptions = {
                    ...popupSize(map),
                    className: 'umkm-map-popup',
                    autoPanPaddingTopLeft: [64, 12],
                    autoPanPaddingBottomRight: [12, 30],
                };
                results.forEach(item => {
                    const marker = L.marker([item.lat, item.lng], {
                        icon: createPinIcon(L, item.cluster_label),
                        title: item.name,
                    }).addTo(markers).bindPopup(() => markerPopup(item), popupOptions)
                        .on('popupopen', ({ popup }) => {
                            selectedMarker?.setZIndexOffset(0).getElement()?.removeAttribute('aria-current');
                            const icon = marker.setZIndexOffset(1200).getElement();
                            icon.setAttribute('aria-current', 'location');
                            selectedMarker = marker;
                            activePopup = popup;
                            popupMarker = marker;
                            const element = popup.getElement();
                            const close = element.querySelector('.leaflet-popup-close-button');
                            close.setAttribute('aria-label', 'Tutup popup usaha');
                            close.title = 'Tutup popup usaha';
                            updatePopupTabStop(element.querySelector('.umkm-popup-body'));
                            if (document.activeElement === icon && icon.matches(':focus-visible')) {
                                element.querySelector('.umkm-popup-details').focus({ preventScroll: true });
                            }
                            setSelection({ id: item.id });
                        })
                        .on('popupclose', () => {
                            activePopup = null;
                            popupMarker = null;
                        });
                    marker.getElement().setAttribute('aria-label', item.name);
                    markersById.set(item.id, marker);
                });
                setSelection(null);
                setItems(results);
                setStatus('ready');
                drawClusterZones(L, zones, results, zonesVisible);
                if (results.length && (keyword || category || cluster)) {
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
                map.setView(DERMO_CENTER.coordinates, DERMO_CENTER.zoom);
                load(initialFilters);
            },
            select(item) {
                const marker = markersById.get(item.id);
                if (!marker) return;
                map.setView([item.lat, item.lng], 17);
                marker.openPopup();

                if (container.getBoundingClientRect().top < 80) {
                    container.scrollIntoView({ block: 'start', behavior: motion.matches ? 'instant' : 'auto' });
                    container.focus({ preventScroll: true });
                }
            },
        };
        load(initialFilters);

        return () => {
            controls.current = null;
            clearTimeout(searchTimer);
            activeRequest?.abort();
            motion.removeEventListener('change', updateInertia);
            container.removeEventListener('keydown', handlePopupKeyboard);
            container.removeEventListener('click', handlePopupClick, true);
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
