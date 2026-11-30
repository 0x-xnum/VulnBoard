<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

requireLogin();
sendSecurityHeaders();

$pdo = getDbConnection();
$csrfToken = getCsrfToken();
$status = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifySameOrigin()) {
        http_response_code(403);
        exit('403 Forbidden: Cross-origin request blocked.');
    }

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit('403 Forbidden: Invalid or missing CSRF token.');
    }

    $email = trim((string)($_POST['email'] ?? ''));
    $bio = trim((string)($_POST['bio'] ?? ''));

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($bio) > 255) {
        $error = 'Bio must be 255 characters or less.';
    } else {
        $stmt = $pdo->prepare('UPDATE users SET email = :email, bio = :bio WHERE id = :id');
        $stmt->execute([
            ':email' => $email,
            ':bio' => $bio,
            ':id' => $_SESSION['user_id'],
        ]);
        $status = 'Account settings updated safely.';
    }
}

$userStmt = $pdo->prepare('SELECT email, bio FROM users WHERE id = :id LIMIT 1');
$userStmt->execute([':id' => $_SESSION['user_id']]);
$user = $userStmt->fetch();

$pageTitle = 'CSRF (Secured)';
require __DIR__ . '/../includes/header.php';
?>

<div class="card">
    <span class="badge badge-sec">Secured</span>
    <h2>CSRF — Account Settings (Fixed)</h2>
    <p>Protected by a session-bound synchronizer CSRF token, <code>Origin</code>/<code>Referer</code> validation, and <code>SameSite=Lax</code> cookies.</p>

    <?php if ($status !== ''): ?>
        <div class="alert alert-success"><?= e($status) ?></div>
    <?php endif; ?>
    <?php if ($error !== ''): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="/VulnBoard/secured/csrf.php" style="margin-top: 1rem;">
        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" value="<?= e((string)($user['email'] ?? '')) ?>" required>
        </div>

        <div class="form-group">
            <label for="bio">Bio</label>
            <input type="text" id="bio" name="bio" value="<?= e((string)($user['bio'] ?? '')) ?>" maxlength="255">
        </div>

        <button type="submit" class="btn-success">Save Changes</button>
    </form>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
