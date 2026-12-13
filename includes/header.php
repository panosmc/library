<?php
declare(strict_types=1);

// Settings σελίδας
$loadMap = $loadMap ?? false;
$loadValidation = $loadValidation ?? false;
$roleId = Auth::roleId();
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="css/style.css">
    <!-- Φόρτωση Leaflet CSS -->
    <?php if ($loadMap): ?>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <?php endif; ?>
</head>
<body>
    <!-- Header και links -->
    <header class="main-header">
        <div class="container header-inner">
            <a href="index.php" class="brand">ΒΙΒΛΙΟΘΗΚΗ</a>
            <!-- Κουμπί hamburger μενού σε μικρές οθόνες -->
            <button type="button" id="nav-toggle" class="nav-toggle" aria-label="Μενού">☰</button>
            <nav id="main-nav" class="nav-links">
                <a href="index.php">Αρχική</a>
                <?php if (Auth::check()): ?>
                    <!-- Links για συνδεδεμένο χρήστη -->
                    <a href="dashboard.php">Dashboard</a>
                    <?php if ($roleId === 1): ?>
                        <!-- Links ρόλου Μέλους -->
                        <a href="member-books.php">Βιβλία Μέλους</a>
                        <a href="member-reservations.php">Κρατήσεις μου</a>
                        <a href="member-loans.php">Δανεισμοί μου</a>
                    <?php elseif ($roleId === 2): ?>
                        <!-- Links ρόλου Βιβλιοθηκονόμου -->
                        <a href="librarian-books.php">Διαχείριση Βιβλίων</a>
                        <a href="librarian-reservations.php">Κρατήσεις</a>
                        <a href="librarian-loans.php">Δανεισμοί</a>
                    <?php endif; ?>
                    <a href="logout.php" onclick="return confirm('Θέλετε να αποσυνδεθείτε;');">Αποσύνδεση</a>
                <?php else: ?>
                    <!-- Links για επισκέπτη -->
                    <a href="login.php">Σύνδεση</a>
                    <a href="register.php">Εγγραφή</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <!-- Κύριο container σελίδας -->
    <main class="container page-content">