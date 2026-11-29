<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

startSecureSession();

if (isLoggedIn()) {
    header('Location: /VulnBoard/index.php');
    exit;
}

$error = '';
$loginInput = '';
$registered = isset($_GET['registered']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $loginInput = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if ($loginInput === '' || $password === '') {
        $error = 'Please enter both username/email and password.';
    } else {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare(
            'SELECT id, username, password_hash FROM users WHERE username = :username OR email = :email LIMIT 1'
        );
        $stmt->execute([
            ':username' => $loginInput,
            ':email' => $loginInput,
        ]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['username'] = $user['username'];

            header('Location: /VulnBoard/index.php');
            exit;
        }

        $error = 'Invalid credentials.';
    }
}

$pageTitle = 'Login';
require __DIR__ . '/includes/header.php';
?>

<div class="card auth-card">
    <h2>Sign In</h2>

    <?php if ($registered): ?>
        <div class="alert alert-success">Account created. You can now log in.</div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="/VulnBoard/login.php">
        <div class="form-group">
            <label for="username">Username or Email</label>
            <input type="text" id="username" name="username" value="<?= e($loginInput) ?>" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>

        <button type="submit">Login</button>
    </form>

    <p style="margin-top: 1rem;">Need an account? <a href="/VulnBoard/register.php">Register here</a>.</p>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
