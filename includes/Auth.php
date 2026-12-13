<?php
declare(strict_types=1);

// Κλάση διαχείρισης σύνδεσης χρήστη, session και δικαιωμάτων πρόσβασης
class Auth
{
    // Ελέγχει αν υπάρχει συνδεδεμένος χρήστης στο session
    public static function check(): bool
    {
        return !empty($_SESSION['user_id']);
    }

    // Επιστρέφει το ID του συνδεδεμένου user ή null αν δεν είναι συνδεδεμένος
    public static function id(): ?int
    {
        return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
    }

    // Επιστρέφει το ID ρόλου του συνδεδεμένου user ή null
    public static function roleId(): ?int
    {
        return isset($_SESSION['role_id']) ? (int) $_SESSION['role_id'] : null;
    }

    // Ανακατευθύνει στη σελίδα login αν ο user δεν είναι συνδεδεμένος
    public static function requireLogin(): void
    {
        if (!self::check()) {
            redirect('login.php');
        }
    }

    // Απαιτεί σύνδεση και συγκεκριμένο ρόλο· αλλιώς επιστρέφει 403 και Forbidden Action Page
    public static function requireRole(int $requiredRoleId): void
    {
        self::requireLogin();
        if (self::roleId() !== $requiredRoleId) {
            http_response_code(403);
            redirect('forbidden-action.php');
        }
    }

    // Ελέγχει αν ο κωδικός εγγραφής ταιριάζει με τον ρόλο
    public static function verifyRegistrationCode(int $roleId, string $regCode): bool
    {
        if (!defined('REGISTRATION_CODES') || !is_array(REGISTRATION_CODES)) {
            return false;
        }

        if (!isset(REGISTRATION_CODES[$roleId]) || !is_string(REGISTRATION_CODES[$roleId])) {
            return false;
        }

        return hash_equals(REGISTRATION_CODES[$roleId], trim($regCode));
    }

    // Ανανεώνει το session ID και αποθηκεύει τα βασικά στοιχεία του user
    public static function login(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['user_id'];
        $_SESSION['username'] = (string) $user['username'];
        $_SESSION['role_id'] = (int) $user['role_id'];
        $_SESSION['role_name'] = (string) ($user['role_name'] ?? '');
    }

    // Καθαρίζει και καταστρέφει το session κατά την αποσύνδεση
    public static function logout(): void
    {
        session_unset();
        session_destroy();
    }
}