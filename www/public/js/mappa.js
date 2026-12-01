// Mostra sulla mappa i punti passati in data-punti (lat, lng, titolo, url)
(function () {
    var el = document.getElementById('mappa');
    if (!el) return;

    var punti = JSON.parse(el.dataset.punti || '[]');
    var mappa = L.map(el).setView([45.5416, 10.2118], 10);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(mappa);

    var pietra = L.divIcon({ className: 'segnaposto', iconSize: [20, 20] });
    var coordinate = [];
    punti.forEach(function (p) {
        var popup = document.createElement('a');
        popup.href = p.url;
        popup.textContent = p.titolo;
        L.marker([p.lat, p.lng], { icon: pietra, alt: p.titolo }).addTo(mappa).bindPopup(popup);
        coordinate.push([p.lat, p.lng]);
    });

    if (coordinate.length === 1) {
        mappa.setView(coordinate[0], 15);
    } else if (coordinate.length > 1) {
        mappa.fitBounds(coordinate, { padding: [30, 30] });
    }
})();
