import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

const initializeMeetingMap = () => {
    const mapElement = document.getElementById('meeting-point-map');

    if (!mapElement) {
        return;
    }

    const panel = document.getElementById('cod-meeting-point');
    const locationInput = document.getElementById('lokasi-penyerahan');
    const latitudeInput = document.getElementById('latitude-penyerahan');
    const longitudeInput = document.getElementById('longitude-penyerahan');
    const coordinatesText = document.getElementById('meeting-point-coordinates');
    const codInput = document.querySelector('input[name="metode_pembayaran"][value="cod"]');
    const campusInput = document.querySelector('input[name="metode_penyerahan"][value="kampus"]');
    const shippingInput = document.querySelector('input[name="metode_penyerahan"][value="pengiriman"]');
    const shippingOption = document.querySelector('[data-delivery-option="pengiriman"]');

    if (!panel || !locationInput || !latitudeInput || !longitudeInput || !coordinatesText || !campusInput || !shippingInput) {
        return;
    }

    const bounds = L.latLngBounds(
        [3.55, 98.65],
        [3.575, 98.661]
    );
    const campuses = {
        polmed: {
            name: 'POLMED',
            center: [3.5632759, 98.6535839],
        },
        usu: {
            name: 'USU',
            center: [3.5613218, 98.6568033],
        },
    };
    const map = L.map(mapElement, {
        maxBounds: bounds,
        maxBoundsViscosity: 1,
        scrollWheelZoom: false,
    }).setView([3.5623, 98.6552], 15);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap contributors</a>',
        maxZoom: 19,
    }).addTo(map);

    Object.values(campuses).forEach((campus) => {
        L.circleMarker(campus.center, {
            color: '#ffffff',
            fillColor: '#0284c7',
            fillOpacity: 1,
            radius: 7,
            weight: 2,
        }).addTo(map).bindTooltip(campus.name);
    });

    const selectedIcon = L.divIcon({
        className: '',
        html: '<span style="display:block;width:20px;height:20px;border:3px solid #fff;border-radius:50%;background:#e11d48;box-shadow:0 1px 6px #334155"></span>',
        iconAnchor: [10, 10],
        iconSize: [20, 20],
    });
    let selectedMarker = null;

    const updateSelection = (point) => {
        const latitude = point.lat.toFixed(7);
        const longitude = point.lng.toFixed(7);

        latitudeInput.value = latitude;
        longitudeInput.value = longitude;
        coordinatesText.textContent = `Titik dipilih: ${latitude}, ${longitude}`;

        if (selectedMarker) {
            selectedMarker.setLatLng(point);
        } else {
            selectedMarker = L.marker(point, {
                draggable: true,
                icon: selectedIcon,
            }).addTo(map);
            selectedMarker.on('dragend', () => updateSelection(selectedMarker.getLatLng()));
        }
    };

    map.on('click', (event) => updateSelection(event.latlng));

    if (latitudeInput.value && longitudeInput.value) {
        updateSelection(L.latLng(Number(latitudeInput.value), Number(longitudeInput.value)));
    } else {
        coordinatesText.textContent = 'Klik peta untuk menentukan titik temu yang tepat.';
    }

    document.querySelectorAll('[data-map-focus]').forEach((button) => {
        button.addEventListener('click', () => {
            const campus = campuses[button.dataset.mapFocus];
            if (campus) {
                map.flyTo(campus.center, 17, { duration: 0.5 });
            }
        });
    });

    document.querySelectorAll('[data-meeting-suggestion]').forEach((button) => {
        button.addEventListener('click', () => {
            locationInput.value = button.dataset.meetingSuggestion;
        });
    });

    const updateCheckoutOptions = () => {
        const isCod = Boolean(codInput && codInput.checked);

        shippingInput.disabled = isCod;
        if (shippingOption) {
            shippingOption.classList.toggle('cursor-not-allowed', isCod);
            shippingOption.classList.toggle('opacity-50', isCod);
            shippingOption.classList.toggle('cursor-pointer', !isCod);
        }

        if (isCod && shippingInput.checked) {
            campusInput.checked = true;
        }

        const showMeetingPoint = isCod && campusInput.checked;
        panel.classList.toggle('hidden', !showMeetingPoint);
        locationInput.required = showMeetingPoint;

        if (showMeetingPoint) {
            window.requestAnimationFrame(() => map.invalidateSize());
        } else if (!isCod) {
            locationInput.value = '';
            latitudeInput.value = '';
            longitudeInput.value = '';
            coordinatesText.textContent = 'Klik peta untuk menentukan titik temu yang tepat.';
            if (selectedMarker) {
                selectedMarker.remove();
                selectedMarker = null;
            }
        }
    };

    document.querySelectorAll('input[name="metode_pembayaran"], input[name="metode_penyerahan"]').forEach((input) => {
        input.addEventListener('change', updateCheckoutOptions);
    });

    updateCheckoutOptions();
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeMeetingMap, { once: true });
} else {
    initializeMeetingMap();
}
