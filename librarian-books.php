<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/forbidden-action.php';

// Αν ο χρήστης δεν έχει τον ρόλο βιβλιοθηκονόμου (2), τότε Forbidden Action
if (Auth::roleId() !== 2) {
    showForbiddenAction();
}

$pageTitle = 'Διαχείριση Βιβλίων';

require_once __DIR__ . '/includes/header.php';
?>
        <div class="box">
            <h2>Διαχείριση Βιβλίων (Βιβλιοθηκονόμος)</h2>
            <p>Placeholder για το δεύτερο μέρος της εργασίας.</p>
            <p class="back-link"><a href="dashboard.php">Πίσω στο Dashboard</a></p>
        </div>
<?php
require_once __DIR__ . '/includes/footer.php';