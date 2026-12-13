// Εκτέλεση αφού φορτωθεί πλήρως το DOM της σελίδας
document.addEventListener('DOMContentLoaded', function () {
    // Εντοπισμός container map και έλεγχος αν υπάρχει η βιβλιοθήκη Leaflet (L)
    const el = document.getElementById('map');
    if (!el || typeof L === 'undefined') return;

    // Ανάγνωση συντεταγμένων από τα data-lat και data-lng attributes
    const pos = [parseFloat(el.dataset.lat), parseFloat(el.dataset.lng)];
    if (Number.isNaN(pos[0]) || Number.isNaN(pos[1])) return;

    // Αρχικοποίηση map με zoom 16
    const map = L.map(el).setView(pos, 16);

    // Φόρτωση map από το OpenStreetMap
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);

    // Προσθήκη marker και άνοιγμα popup με τον τίτλο της βιβλιοθήκης
    const popupText = el.dataset.popup || 'Δημοτική Βιβλιοθήκη';
    L.marker(pos).addTo(map)
        .bindPopup('<strong>' + popupText + '</strong>')
        .openPopup();
});