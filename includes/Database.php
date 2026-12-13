<?php
declare(strict_types=1);

// Class για σύνδεση στη βάση δεδομένων (Singleton)
class Database
{
    // Μοναδικό instance mysqli
    private static ?mysqli $instance = null;

    // Function που φέρνει την υπάρχουσα σύνδεση ή δημιουργεί νέα αν δεν υπάρχει
    public static function getConnection(array $config = []): mysqli
    {
        if (self::$instance instanceof mysqli) {
            return self::$instance;
        }

        // Στοιχεία σύνδεσης με προεπιλεγμένες τιμές
        $host = (string) ($config['host'] ?? 'localhost');
        $user = (string) ($config['user'] ?? 'root');
        $pass = (string) ($config['pass'] ?? '');
        $dbname = (string) ($config['dbname'] ?? 'library_db');
        $port = (int) ($config['port'] ?? 3306);
        $charset = (string) ($config['charset'] ?? 'utf8mb4');

        // Δημιουργία σύνδεσης MySQLi
        $conn = new mysqli($host, $user, $pass, $dbname, $port);
        if ($conn->connect_error) {
            die("Σφάλμα σύνδεσης στη βάση δεδομένων: " . $conn->connect_error);
        }

        // Ορισμός utf8mb4 και αποθήκευση της σύνδεσης
        $conn->set_charset($charset);
        self::$instance = $conn;
        return self::$instance;
    }
}