<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

// Αν ο χρήστης είναι ήδη συνδεδεμένος, τον στέλνουμε στο dashboard
if (Auth::check()) {
    redirect('dashboard.php');
}

$errors = [];
$successMessage = '';
$username = '';
$email = '';
$roleId = 1;

// Επεξεργασία υποβολής φόρμας εγγραφής
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $roleId = (int) ($_POST['role_id'] ?? 1);
    $regCode = trim((string) ($_POST['reg_code'] ?? ''));

    // Βασικός έλεγχος πεδίων
    $errors = Validator::validateRegistration([
        'username' => $username,
        'email'    => $email,
        'password' => $password,
        'role_id'  => $roleId,
        'reg_code' => $regCode,
    ]);

    // Έλεγχος κωδικού εγγραφής για τον επιλεγμένο ρόλο
    if (empty($errors) && !Auth::verifyRegistrationCode($roleId, $regCode)) {
        $errors['reg_code'] = 'Μη έγκυρος κωδικός εγγραφής για τον επιλεγμένο ρόλο.';
    }

    if (empty($errors)) {
        // Έλεγχος αν υπάρχει ήδη χρήστης με ίδιο username ή email
        $stmt = $conn->prepare("SELECT user_id FROM users WHERE username = ? OR email = ? LIMIT 1");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        $exist = ($row !== null);

        if ($exist) {
            $errors[] = 'Το όνομα χρήστη ή το email χρησιμοποιείται ήδη.';
        } else {
            // Δημιουργία hash κωδικού και εισαγωγή νέου χρήστη
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $active = 1;
            $insert = $conn->prepare(
                "INSERT INTO users (username, email, password_hash, role_id, is_active) VALUES (?, ?, ?, ?, ?)"
            );
            $insert->bind_param("sssii", $username, $email, $hash, $roleId, $active);

            if ($insert->execute()) {
                $insert->close();
                $successMessage = 'Η εγγραφή ολοκληρώθηκε με επιτυχία!';
                // Καθαρισμός πεδίων φόρμας μετά την επιτυχή εγγραφή
                $username = '';
                $email = '';
                $roleId = 1;
            } else {
                $errors[] = 'Αποτυχία δημιουργίας λογαριασμού.';
                $insert->close();
            }
        }
    }
}

$pageTitle = 'Εγγραφή';
$loadValidation = true;
require_once __DIR__ . '/includes/header.php';
?>
        <div class="auth-card">
            <h1>Εγγραφή Χρήστη</h1>

            <!-- Μηνύματα error -->
            <div id="error-box" class="alert-error" <?= empty($errors) ? 'hidden' : '' ?>>
                <?php if (!empty($errors)): ?>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= e($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>

            <!-- Μήνυμα success και αυτόματη μετάβαση στο login μετά από 5 δευτερόλεπτα -->
            <?php if ($successMessage !== ''): ?>
                <div class="alert-success">
                    <?= e($successMessage) ?>
                </div>
                <script>
                    setTimeout(function () {
                        window.location.href = 'login.php';
                    }, 5000);
                </script>
            <?php endif; ?>

            <form id="register-form" method="post" action="register.php" novalidate>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="<?= e($username) ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?= e($email) ?>" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="form-group">
                    <label for="role_id">Ρόλος</label>
                    <select id="role_id" name="role_id">
                        <option value="1" <?= $roleId === 1 ? 'selected' : '' ?>>Μέλος</option>
                        <option value="2" <?= $roleId === 2 ? 'selected' : '' ?>>Βιβλιοθηκονόμος</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="reg_code">Ειδικός κωδικός εγγραφής</label>
                    <input type="password" id="reg_code" name="reg_code" autocomplete="off" required>
                </div>

                <button type="submit" class="btn">Εγγραφή</button>
            </form>
        </div>
<?php
require_once __DIR__ . '/includes/footer.php';