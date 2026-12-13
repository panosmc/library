<?php
declare(strict_types=1);

// Κλάση server-side validation
class Validator
{
    // Regex username: 3-30 γράμματα, αριθμοί ή κάτω παύλα
    private const USERNAME_REGEX = '/^[A-Za-z0-9_]{3,30}$/';

    // Validation τα δεδομένα της φόρμας εγγραφής και επιστρέφει πίνακα σφαλμάτων
    public static function validateRegistration(array $data): array
    {
        $errors = [];

        // Καθαρισμός και και μετατροπή στον σωστό τύπο (string / int)
        $username = trim((string) ($data['username'] ?? ''));
        $email = trim((string) ($data['email'] ?? ''));
        $password = (string) ($data['password'] ?? '');
        $roleId = (int) ($data['role_id'] ?? 0);
        $regCode = trim((string) ($data['reg_code'] ?? ''));

        // Validation username με Regex
        if (!preg_match(self::USERNAME_REGEX, $username)) {
            $errors['username'] = 'Username: 3-30 λατινικοί χαρακτήρες, αριθμοί ή _.';
        }

        // Validation εγκυρότητας και μέγιστου μήκους email
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100) {
            $errors['email'] = 'Μη έγκυρη διεύθυνση email.';
        }

        // Validation ελάχιστου μήκους κωδικού πρόσβασης
        if (mb_strlen($password) < 8) {
            $errors['password'] = 'Ο κωδικός πρέπει να περιέχει τουλάχιστον 8 χαρακτήρες.';
        }

        // Εύρεση ρόλων από το REGISTRATION_CODES με fallback σε [1, 2]
        $allowedRoleIds = defined('REGISTRATION_CODES') && is_array(REGISTRATION_CODES)
            ? array_map('intval', array_keys(REGISTRATION_CODES))
            : [1, 2];

        // Validation αν το επιλεγμένο role_id ανήκει στους επιτρεπτούς ρόλους
        if (!in_array($roleId, $allowedRoleIds, true)) {
            $errors['role_id'] = 'Επιλέξτε έγκυρο ρόλο.';
        }

        // Validation κωδικού εγγραφής
        if ($regCode === '') {
            $errors['reg_code'] = 'Εισάγετε κωδικό εγγραφής.';
        }

        return $errors;
    }

    // Validation της φόρμας σύνδεσης (email και κωδικό)
    public static function validateLogin(array $data): array
    {
        $errors = [];

        // Καθαρισμός εισόδων σύνδεσης
        $email = trim((string) ($data['email'] ?? ''));
        $password = (string) ($data['password'] ?? '');

        // Validation εγκυρότητας email
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Μη έγκυρη διεύθυνση email.';
        }

        // Validation κωδικού πρόσβασης
        if ($password === '') {
            $errors['password'] = 'Εισάγετε κωδικό πρόσβασης.';
        }

        return $errors;
    }
}