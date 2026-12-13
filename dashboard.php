<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

// Μόνο ενεργός χρήστης έχει πρόσβαση στο dashboard
Auth::requireLogin();

// Ανάκτηση username και role_name του session
$username = (string) ($_SESSION['username'] ?? '');
$roleId = Auth::roleId();
$roleName = (string) ($_SESSION['role_name'] ?? '');
$pageTitle = 'Dashboard';

require_once __DIR__ . '/includes/header.php';
?>
        <!-- Welcome και εμφάνιση του ρόλου -->
        <section class="welcome">
            <h1>Καλώς ήρθες, <?= e($username) ?></h1>
            <p>Ρόλος: <strong><?= e($roleName) ?></strong></p>
        </section>

        <!-- Links ανάλογα με τον ρόλο του χρήστη -->
        <section class="links-grid">
            <?php if ($roleId === 1): ?>
                <!-- Μενού για Μέλος -->
                <a href="member-books.php" class="link-card">
                    <h2>Κατάλογος Βιβλίων</h2>
                    <p>Placeholder για το δεύτερο μέρος της εργασίας.</p>
                </a>
                <a href="member-reservations.php" class="link-card">
                    <h2>Οι Κρατήσεις μου</h2>
                    <p>Placeholder για το δεύτερο μέρος της εργασίας.</p>
                </a>
                <a href="member-loans.php" class="link-card">
                    <h2>Οι Δανεισμοί μου</h2>
                    <p>Placeholder για το δεύτερο μέρος της εργασίας.</p>
                </a>
            <?php elseif ($roleId === 2): ?>
                <!-- Μενού για Βιβλιοθηκονόμο -->
                <a href="librarian-books.php" class="link-card">
                    <h2>Διαχείριση Βιβλίων</h2>
                    <p>Placeholder για το δεύτερο μέρος της εργασίας.</p>
                </a>
                <a href="librarian-reservations.php" class="link-card">
                    <h2>Διαχείριση Κρατήσεων</h2>
                    <p>Placeholder για το δεύτερο μέρος της εργασίας.</p>
                </a>
                <a href="librarian-loans.php" class="link-card">
                    <h2>Διαχείριση Δανεισμών</h2>
                    <p>Placeholder για το δεύτερο μέρος της εργασίας.</p>
                </a>
            <?php endif; ?>
        </section>
<?php
require_once __DIR__ . '/includes/footer.php';