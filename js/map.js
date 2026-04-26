/**
 * map.js
 * Leaflet.js map initialization for Desa Plaosan
 */

document.addEventListener('DOMContentLoaded', () => {
    // Koordinat Desa Plaosan, Krucil, Probolinggo
    const plaosanCoords = [-7.9123, 113.1456];
    
    // Initialize map
    const map = L.map('map').setView(plaosanCoords, 14);

    // Add Tile Layer (OpenStreetMap)
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    // Custom Icon
    const goldIcon = L.icon({
        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
        iconSize: [25, 41],
        iconAnchor: [12, 41],
        popupAnchor: [1, -34],
        shadowSize: [41, 41]
    });

    // Add Marker
    L.marker(plaosanCoords, { icon: goldIcon })
        .addTo(map)
        .bindPopup(`
            <div class="text-center">
                <strong style="color: #16a34a;">Kantor Desa Plaosan</strong><br>
                Kecamatan Krucil, Probolinggo
            </div>
        `)
        .openPopup();
});
