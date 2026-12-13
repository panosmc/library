<?php
declare(strict_types=1);

// Settings για τη βάση δεδομένων
$dbConfig = [
    'host'    => 'localhost',
    'user'    => 'root',
    'pass'    => '',
    'dbname'  => 'library_db',
    'port'    => 3306,
    'charset' => 'utf8mb4',
];

// Συντεταγμένες και τίτλος βιβλιοθήκης για τον χάρτη leaflet
$libraryLocation = [
    'lat'   => 38.0215,
    'lng'   => 23.8458,
    'title' => 'Δημοτική Βιβλιοθήκη',
];

// Ειδικοί κωδικοί εγγραφής ανά ρόλο (server-side validation)
const REGISTRATION_CODES = [
    1 => 'MEMB2026', // Μέλος
    2 => 'LIBR2026', // Βιβλιοθηκονόμος
];