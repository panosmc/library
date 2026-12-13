<?php
declare(strict_types=1);

// Function για αποφυγή XSS
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Ανακατεύθυνση σε άλλη σελίδα PHP και τερματισμός εκτέλεσης
function redirect(string $path): void
{
    header("Location: $path");
    exit;
}