<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

// Αρχική σελίδα και ενεργοποίηση φόρτωσης χάρτη leaflet 
$pageTitle = 'Βιβλιοθήκη';
$loadMap = true;

// Συντεταγμένες και τίτλος τοποθεσίας
$lat = (float) ($libraryLocation['lat'] ?? 38.0215);
$lng = (float) ($libraryLocation['lng'] ?? 23.8458);
$popupTitle = (string) ($libraryLocation['title'] ?? 'Δημοτική Βιβλιοθήκη');

require_once __DIR__ . '/includes/header.php';
?>
        <!-- Κεντρικο section καλωσορίσματος και εικόνα βιβλιοθήκης -->
        <section class="hero-card">
            <h1>Δημοτική Βιβλιοθήκη</h1>
            <p>
                Καλώς ήρθατε στη δημοτική βιβλιοθήκης μας. Περιηγηθείτε μέσα στην πλατφόρμα για 
                να εγγραφείτε ως μέλος ή ως βιβλιοθηκονόμος, καθώς και για τη διαχείριση των κρατήσεων και των δανεισμών σας.
            </p>
            <img src="pictures/library.jpg" alt="Εικόνα βιβλιοθήκης" class="hero-image">
        </section>

        <!-- Χάρτης τοποθεσίας με πέρασμα συντεταγμένων -->
        <div class="box">
            <h3>Βρείτε μας στον χάρτη</h3>
            <div id="map"
                 data-lat="<?= e((string) $lat) ?>"
                 data-lng="<?= e((string) $lng) ?>"
                 data-popup="<?= e($popupTitle) ?>"></div>
        </div>
<?php
require_once __DIR__ . '/includes/footer.php';