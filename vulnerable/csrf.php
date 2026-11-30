<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

requireLogin();

$pdo = getDbConnection();
$status = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string)($_POST['email'] ?? ''));
    $bio = trim((string)($_POST['bio'] ?? ''));

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($bio) > 255) {
        $error = 'Bio must be 255 characters or less.';
    } else {
        // Vulnerable: state-changing POST accepted without CSRF token or Origin check
        $stmt = $pdo->prepare('UPDATE users SET email = :email, bio = :bio WHERE id = :id');
        $stmt->execute([
            ':email' => $email,
            ':bio' => $bio,
            ':id' => $_SESSION['user_id'],
        ]);
        $status = 'Account settings updated.';
    }
}

$userStmt = $pdo->prepare('SELECT email, bio FROM users WHERE id = :id LIMIT 1');
$userStmt->execute([':id' => $_SESSION['user_id']]);
$user = $userStmt->fetch();

$pageTitle = 'CSRF (Vulnerable)';
require __DIR__ . '/../includes/header.php';
?>

<div class="card">
    <span class="badge badge-vuln">Vulnerable</span>
    <h2>CSRF — Account Settings</h2>
    <p>This form updates your email and bio using only the session cookie, without a CSRF token or origin validation.</p>

    <?php if ($status !== ''): ?>
        <div class="alert alert-success"><?= e($status) ?></div>
    <?php endif; ?>
    <?php if ($error !== ''): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="/VulnBoard/vulnerable/csrf.php" style="margin-top: 1rem;">
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" value="<?= e((string)($user['email'] ?? '')) ?>" required>
        </div>

        <div class="form-group">
            <label for="bio">Bio</label>
            <input type="text" id="bio" name="bio" value="<?= e((string)($user['bio'] ?? '')) ?>" maxlength="255">
        </div>

        <button type="submit" class="btn-danger">Save Changes</button>
    </form>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
