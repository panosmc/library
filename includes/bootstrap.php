<?php
declare(strict_types=1);

// Βασικά Settings, Functions, Classes
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Validator.php';
require_once __DIR__ . '/Auth.php';

// Ρύθμιση cookie παραμέτρων και εκκίνηση session αν δεν έχει ήδη ξεκινήσει
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Δημιουργία και αποθήκευση της σύνδεσης στη βάση δεδομένων
$conn = Database::getConnection($dbConfig);