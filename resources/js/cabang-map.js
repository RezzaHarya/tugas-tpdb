import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

document.addEventListener('DOMContentLoaded', () => {
    const mapElement = document.getElementById('branch-map');
    const pickerElement = document.getElementById('branch-picker');
    if (!mapElement || !pickerElement) return;

    const defaultCenter = [-2.5, 118];
    const icon = L.divIcon({
        className: 'branch-pin',
        html: '<svg width="28" height="36" viewBox="0 0 28 36" aria-hidden="true"><path fill="#7c3aed" stroke="white" stroke-width="2" d="M14 1C6.8 1 1 6.8 1 14c0 9 13 20 13 20s13-11 13-20C27 6.8 21.2 1 14 1Z"/><circle cx="14" cy="13" r="4.5" fill="white"/></svg>',
        iconSize: [28, 36], iconAnchor: [14, 35], popupAnchor: [0, -34],
    });
    const createMap = (element) => {
        const map = L.map(element).setView(defaultCenter, 5);
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        }).addTo(map);
        return map;
    };
    const coordinates = (lat, lng) => {
        if (lat === null || lng === null || lat === '' || lng === '' || lat === undefined || lng === undefined) return null;
        const a = Number(lat), b = Number(lng);
        return Number.isFinite(a) && Number.isFinite(b) && Math.abs(a) <= 90 && Math.abs(b) <= 180 ? [a, b] : null;
    };

    const map = createMap(mapElement);
    const markers = new Map();
    const points = [];
    (window.branchLocations || []).forEach((branch) => {
        const point = coordinates(branch.latitude, branch.longitude);
        if (!point) return;
        const popup = document.createElement('div');
        const name = document.createElement('strong');
        name.textContent = branch.nama_cabang;
        const address = document.createElement('p');
        address.textContent = branch.alamat;
        popup.append(name, address);
        const marker = L.marker(point, { icon, title: branch.nama_cabang }).addTo(map).bindPopup(popup);
        markers.set(String(branch.id_cabang), marker);
        points.push(point);
    });
    if (points.length === 1) map.setView(points[0], 14);
    else if (points.length > 1) map.fitBounds(points, { padding: [32, 32], maxZoom: 15 });
    document.querySelectorAll('[data-map-branch]').forEach((button) => {
        button.addEventListener('click', () => {
            const marker = markers.get(button.dataset.mapBranch);
            if (marker) {
                map.setView(marker.getLatLng(), 15);
                marker.openPopup();
            }
        });
    });

    const latInput = document.getElementById('c-latitude');
    const lngInput = document.getElementById('c-longitude');
    const addressInput = document.getElementById('c-alamat');
    const addressLink = document.getElementById('branch-address-link');
    let picker = null, pin = null;
    function writePoint(point) {
        latInput.value = point[0].toFixed(7);
        lngInput.value = point[1].toFixed(7);
    }
    function showPin(point) {
        if (!point) {
            if (pin) picker.removeLayer(pin);
            pin = null;
        } else if (pin) {
            pin.setLatLng(point);
        } else {
            pin = L.marker(point, { icon, draggable: true, title: 'Titik cabang' }).addTo(picker);
            pin.on('dragend', () => {
                const p = pin.getLatLng().wrap();
                writePoint([p.lat, p.lng]);
            });
        }
    }
    function updateAddressLink() {
        const url = new URL('https://www.google.com/maps/search/');
        url.searchParams.set('api', '1');
        url.searchParams.set('query', addressInput.value.trim() || 'Indonesia');
        addressLink.href = url.toString();
    }
    addressInput.addEventListener('input', updateAddressLink);
    [latInput, lngInput].forEach((input) => input.addEventListener('change', () => {
        if (!picker) return;
        const point = coordinates(latInput.value, lngInput.value);
        showPin(point);
        if (point) picker.setView(point, 15);
    }));
    window.branchMap = {
        openPicker(lat, lng) {
            const point = coordinates(lat, lng);
            latInput.value = point ? String(point[0]) : '';
            lngInput.value = point ? String(point[1]) : '';
            updateAddressLink();
            if (!picker) {
                picker = createMap(pickerElement);
                picker.on('click', (event) => {
                    const p = event.latlng.wrap();
                    const point = [p.lat, p.lng];
                    writePoint(point);
                    showPin(point);
                });
            }
            requestAnimationFrame(() => {
                picker.invalidateSize();
                picker.setView(point || defaultCenter, point ? 15 : 5);
                showPin(point);
            });
        },
        clearPin() {
            latInput.value = '';
            lngInput.value = '';
            if (picker) showPin(null);
        },
    };
});
