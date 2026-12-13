<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

// Εμφανίζει σελίδα σφάλματος 403 Forbidden Action και σταματά την εκτέλεση.

function showForbiddenAction(string $message = 'Δεν έχετε δικαίωμα πρόσβασης σε αυτή τη σελίδα.'): void
{
    http_response_code(403);
    $pageTitle = 'Forbidden Action';

    require_once __DIR__ . '/includes/header.php';
    ?>
    <section class="box">
        <h1>Forbidden Action</h1>
        <p><?= e($message) ?></p>
        <p class="back-link"><a href="index.php">Επιστροφή στην Αρχική</a></p>
    </section>
    <?php
    require_once __DIR__ . '/includes/footer.php';
    exit; // Διακόπτει την εκτέλεση
}

// Αν το αρχείο ανοιχθεί απευθείας από το URL, δείχνει κατευθείαν το μήνυμα 403
if (basename($_SERVER['PHP_SELF'] ?? '') === 'forbiden-action.php') {
    showForbiddenAction();
}