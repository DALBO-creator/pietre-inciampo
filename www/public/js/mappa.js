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
    var luoghi = {};
    punti.forEach(function (p) {
        var chiave = p.lat + ',' + p.lng;
        (luoghi[chiave] = luoghi[chiave] || []).push(p);
    });

    Object.values(luoghi).forEach(function (gruppo) {
        var popup = document.createElement('div');
        gruppo.forEach(function (p) {
            var link = document.createElement('a');
            link.href = p.url;
            link.textContent = p.titolo;
            popup.appendChild(link);
            popup.appendChild(document.createElement('br'));
        });
        var posizione = [gruppo[0].lat, gruppo[0].lng];
        var nomi = gruppo.map(function (p) { return p.titolo; }).join(', ');
        L.marker(posizione, { icon: pietra, alt: nomi }).addTo(mappa).bindPopup(popup);
        coordinate.push(posizione);
    });

    if (coordinate.length === 1) {
        mappa.setView(coordinate[0], 15);
    } else if (coordinate.length > 1) {
        mappa.fitBounds(coordinate, { padding: [30, 30], maxZoom: 16 });
    }
})();
