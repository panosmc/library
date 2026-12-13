<?php
declare(strict_types=1);
?>
    </main>

    <!-- Footer με δυναμικό έτος -->
    <footer class="main-footer">
        <div class="container">
            <p>&copy; <?= e(date('Y')) ?> Πλατφόρμα Δημοτικής Βιβλιοθήκης</p>
        </div>
    </footer>

    <!-- Βασικό script navigation για όλες τις σελίδες -->
    <script src="js/nav.js"></script>

    <!-- Φόρτωση script validation μόνο όταν ενεργοποιείται από τη σελίδα -->
    <?php if (!empty($loadValidation)): ?>
        <script src="js/validation.js"></script>
    <?php endif; ?>

    <!-- Φόρτωση map Leaflet και script map μόνο όταν ζητείται -->
    <?php if (!empty($loadMap)): ?>
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script src="js/map.js"></script>
    <?php endif; ?>
</body>
</html>