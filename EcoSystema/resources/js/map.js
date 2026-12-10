import L from 'leaflet';

// Inisialisasi peta Leaflet untuk menampilkan titik pengumpulan, laporan sampah, dan picker koordinat
window.initEcoMap = function initEcoMap(containerId, points = [], reports = [], options = {}) {
    const el = document.getElementById(containerId);
    if (!el) return null;

    const centerLat = options.lat ?? -6.5971;
    const centerLng = options.lng ?? 106.8060; // Bogor default
    const zoom = options.zoom ?? 12;

    const map = L.map(el).setView([centerLat, centerLng], zoom);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19,
    }).addTo(map);

    const markers = [];

    const createPinIcon = (color) => L.divIcon({
        className: 'eco-map-pin',
        html: `<div style="width:26px;height:26px;border-radius:9999px;background:${color};border:3px solid #fff;box-shadow:0 4px 10px rgba(0,0,0,0.3);"></div>`,
        iconSize: [26, 26],
        iconAnchor: [13, 13],
    });

    // Pin hijau untuk titik pengumpulan dan oranye untuk laporan sampah
    const emeraldIcon = createPinIcon('#10B981');
    const coralIcon = createPinIcon('#F97316');

    points.forEach((point) => {
        if (!point.latitude || !point.longitude) return;
        const marker = L.marker([parseFloat(point.latitude), parseFloat(point.longitude)], { icon: emeraldIcon }).addTo(map);
        const dirUrl = `https://www.google.com/maps/dir/?api=1&destination=${point.latitude},${point.longitude}`;
        const depositBtn = options.depositUrl
            ? `<a href="${options.depositUrl}?point=${point.id}" class="btn btn-sm btn-primary text-white mt-2 w-100">Setor di sini</a>`
            : '';

        marker.bindPopup(`
            <div style="min-width:210px">
                <span class="badge bg-success mb-1">Titik Pengumpulan</span>
                <h6 class="fw-bold mb-1">${point.name}</h6>
                <p class="small text-muted mb-1">${point.address ?? ''}</p>
                <p class="small mb-2"><i class="bi bi-clock"></i> ${point.operating_hours ?? '-'}</p>
                <a href="${dirUrl}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-success w-100">Get Directions</a>
                ${depositBtn}
            </div>
        `);
        markers.push({ type: 'point', data: point, marker });
    });

    reports.forEach((report) => {
        if (!report.latitude || !report.longitude) return;
        const marker = L.marker([parseFloat(report.latitude), parseFloat(report.longitude)], { icon: coralIcon }).addTo(map);
        const dirUrl = `https://www.google.com/maps/dir/?api=1&destination=${report.latitude},${report.longitude}`;

        marker.bindPopup(`
            <div style="min-width:210px">
                <span class="badge" style="background:#F97316;color:#fff">Laporan Sampah</span>
                <h6 class="fw-bold mt-1 mb-1">${report.title ?? 'Laporan Lokasi'}</h6>
                <p class="small text-muted mb-1">${report.address ?? ''}</p>
                <p class="small mb-2">Kategori: <strong>${report.category_name ?? '-'}</strong></p>
                <a href="${dirUrl}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary w-100">Get Directions</a>
            </div>
        `);
        markers.push({ type: 'report', data: report, marker });
    });

    // Mode picker: klik peta untuk mengisi input koordinat latitude & longitude otomatis
    if (options.picker && options.latInput && options.lngInput) {
        const latField = document.getElementById(options.latInput);
        const lngField = document.getElementById(options.lngInput);
        let pickMarker = null;

        if (latField?.value && lngField?.value) {
            pickMarker = L.marker([parseFloat(latField.value), parseFloat(lngField.value)], { icon: emeraldIcon }).addTo(map);
        }

        map.on('click', (e) => {
            const { lat, lng } = e.latlng;
            if (latField) latField.value = lat.toFixed(7);
            if (lngField) lngField.value = lng.toFixed(7);
            if (pickMarker) {
                pickMarker.setLatLng(e.latlng);
            } else {
                pickMarker = L.marker(e.latlng, { icon: emeraldIcon }).addTo(map);
            }
        });
    }

    return { map, markers };
};
