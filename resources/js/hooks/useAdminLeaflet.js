import { useEffect, useRef } from 'react';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import iconUrl from 'leaflet/dist/images/marker-icon.png';
import iconRetinaUrl from 'leaflet/dist/images/marker-icon-2x.png';
import shadowUrl from 'leaflet/dist/images/marker-shadow.png';

const icon = L.icon({
    iconUrl, iconRetinaUrl, shadowUrl,
    iconSize: [25, 41], iconAnchor: [12, 41],
    popupAnchor: [1, -34], tooltipAnchor: [16, -28],
    shadowSize: [41, 41],
});

export default function useAdminLeaflet(containerRef, { latitude, longitude, zoom, onCoordinates, name, address, selectedPoint }) {
    const instance = useRef(null);
    const onCoordinatesRef = useRef(onCoordinates);
    onCoordinatesRef.current = onCoordinates;
    const draggable = Boolean(onCoordinates);

    useEffect(() => {
        const container = containerRef.current;
        if (!container) return;

        const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const map = L.map(container, {
            zoomAnimation: !reduced,
            fadeAnimation: !reduced,
            markerZoomAnimation: !reduced,
            inertia: !reduced,
        }).setView([latitude, longitude], zoom);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
        }).addTo(map);

        const marker = L.marker([latitude, longitude], { draggable, icon });
        instance.current = { map, marker };
        const select = ({ lat, lng }) => onCoordinatesRef.current?.(lat, lng);
        const onClick = ({ latlng }) => {
            marker.setLatLng(latlng);
            select(latlng);
        };
        const onDrag = () => select(marker.getLatLng());
        if (draggable) {
            map.on('click', onClick);
            marker.on('dragend', onDrag);
        } else {
            marker.addTo(map);
            const popup = document.createElement('div');
            const label = document.createElement('b');
            label.textContent = name;
            popup.append(label, document.createElement('br'), document.createTextNode(address ?? ''));
            marker.bindPopup(popup).openPopup();
        }

        const observer = new ResizeObserver(() => map.invalidateSize());
        observer.observe(container);
        return () => {
            instance.current = null;
            observer.disconnect();
            marker.off('dragend', onDrag).unbindPopup();
            map.off('click', onClick).remove();
            L.DomEvent.off(container);
        };
    }, [address, containerRef, draggable, latitude, longitude, name, zoom]);

    const selectedLat = selectedPoint?.[0];
    const selectedLng = selectedPoint?.[1];
    useEffect(() => {
        if (!draggable || !instance.current) return;
        const { map, marker } = instance.current;
        if (selectedLat === undefined || selectedLng === undefined) marker.remove();
        else marker.setLatLng([selectedLat, selectedLng]).addTo(map);
    }, [draggable, selectedLat, selectedLng, latitude, longitude, zoom]);

    return (point, targetZoom) => {
        instance.current?.map.setView(point, targetZoom, { animate: false });
    };
}
