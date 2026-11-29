<?php
if (!isset($pageTitle)) {
    $pageTitle = 'VulnBoard';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> — VulnBoard</title>
    <link rel="stylesheet" href="/VulnBoard/assets/style.css">
</head>
<body>
<nav class="navbar">
    <a class="brand" href="/VulnBoard/index.php">VulnBoard</a>
    <div>
        <?php if (isLoggedIn()): ?>
            <a href="/VulnBoard/index.php">Dashboard</a>
            <a href="/VulnBoard/profile.php">Profile</a>
            <a href="/VulnBoard/logout.php">Logout (<?= e((string)($_SESSION['username'] ?? '')) ?>)</a>
        <?php else: ?>
            <a href="/VulnBoard/login.php">Login</a>
            <a href="/VulnBoard/register.php">Register</a>
        <?php endif; ?>
    </div>
</nav>
<main class="container">
