<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

// Αν ο χρήστης είναι ήδη συνδεδεμένος, τον στέλνουμε στο dashboard
if (Auth::check()) {
    redirect('dashboard.php');
}

$errors = [];
$emailInput = '';

// Επεξεργασία υποβολής φόρμας με POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emailInput = trim((string) ($_POST['email'] ?? ''));
    $passwordInput = (string) ($_POST['password'] ?? '');

    // Βασικό validation
    $errors = Validator::validateLogin([
        'email'    => $emailInput,
        'password' => $passwordInput,
    ]);

    if (empty($errors)) {
        // Select στοιχείων χρήστη και ρόλου σύμφωνα με το email
        $stmt = $conn->prepare(
            "SELECT u.user_id, u.username, u.password_hash, u.role_id, u.is_active, r.role_name
             FROM users u
             LEFT JOIN roles r ON r.role_id = u.role_id
             WHERE u.email = ?
             LIMIT 1"
        );

        if ($stmt) {
            $stmt->bind_param("s", $emailInput);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            // Validation ύπαρξης χρήστη και κωδικού με hash
            if (!$user || !password_verify($passwordInput, (string) $user['password_hash'])) {
                $errors[] = 'Λάθος email ή κωδικός πρόσβασης.';
            } elseif ((int) $user['is_active'] !== 1) {
                // Validation αν ο λογαριασμός είναι ενεργός
                $errors[] = 'Ο λογαριασμός σας είναι ανενεργός.';
            } else {
                // Αποθήκευση session και μετάβαση στο dashboard
                Auth::login($user);
                redirect('dashboard.php');
            }
        } else {
            $errors[] = 'Σφάλμα κατά τη σύνδεση.';
        }
    }
}

$pageTitle = 'Σύνδεση';
$loadValidation = true;
require_once __DIR__ . '/includes/header.php';
?>
        <div class="auth-card">
            <h1>Σύνδεση Χρήστη</h1>

            <!-- Μηνύματα error σύνδεσης -->
            <div id="error-box" class="alert-error" <?= empty($errors) ? 'hidden' : '' ?>>
                <?php if (!empty($errors)): ?>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= e($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>

            <form id="login-form" method="post" action="login.php" novalidate>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?= e($emailInput) ?>" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button type="submit" class="btn">Σύνδεση</button>
            </form>
        </div>
<?php
require_once __DIR__ . '/includes/footer.php';