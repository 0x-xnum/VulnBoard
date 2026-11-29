<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

requireLogin();

$pdo = getDbConnection();
$stmt = $pdo->prepare('SELECT username, email, bio, created_at FROM users WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) {
    header('Location: /VulnBoard/logout.php');
    exit;
}

$pageTitle = 'Profile';
require __DIR__ . '/includes/header.php';
?>

<div class="card">
    <h2>User Profile</h2>
    <p><strong>Username:</strong> <?= e($user['username']) ?></p>
    <p><strong>Email:</strong> <?= e($user['email']) ?></p>
    <p><strong>Bio:</strong> <?= $user['bio'] !== '' ? e($user['bio']) : '<em>No bio set</em>' ?></p>
    <p><strong>Member since:</strong> <?= e($user['created_at']) ?></p>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
