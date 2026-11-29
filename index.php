<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

requireLogin();

$pageTitle = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>

<div class="card">
    <h1>Welcome, <?= e((string)$_SESSION['username']) ?></h1>
    <p>Use the sections below to compare vulnerable implementations with their secured counterparts.</p>
</div>

<div class="grid">
    <div class="card">
        <h3>1. Reflected XSS</h3>
        <p>Search page reflecting query parameters in the response.</p>
        <p style="margin-top: 0.75rem;">
            <span class="badge badge-vuln">Vulnerable</span>
            <a href="/VulnBoard/vulnerable/reflected_xss.php">Open</a>
            &nbsp;|&nbsp;
            <span class="badge badge-sec">Secured</span>
            <a href="/VulnBoard/secured/reflected_xss.php">Open</a>
        </p>
    </div>

    <div class="card">
        <h3>2. Stored XSS</h3>
        <p>Comments board persisting user input in MySQL.</p>
        <p style="margin-top: 0.75rem;">
            <span class="badge badge-vuln">Vulnerable</span>
            <a href="/VulnBoard/vulnerable/stored_xss.php">Open</a>
            &nbsp;|&nbsp;
            <span class="badge badge-sec">Secured</span>
            <a href="/VulnBoard/secured/stored_xss.php">Open</a>
        </p>
    </div>

    <div class="card">
        <h3>3. DOM-Based XSS</h3>
        <p>Client-side JavaScript reading URL input into the DOM.</p>
        <p style="margin-top: 0.75rem;">
            <span class="badge badge-vuln">Vulnerable</span>
            <a href="/VulnBoard/vulnerable/dom_xss.php">Open</a>
            &nbsp;|&nbsp;
            <span class="badge badge-sec">Secured</span>
            <a href="/VulnBoard/secured/dom_xss.php">Open</a>
        </p>
    </div>

    <div class="card">
        <h3>4. Cross-Site Request Forgery</h3>
        <p>Account settings update demonstrating CSRF and defenses.</p>
        <p style="margin-top: 0.75rem;">
            <span class="badge badge-vuln">Vulnerable</span>
            <a href="/VulnBoard/vulnerable/csrf.php">Open</a>
            &nbsp;|&nbsp;
            <span class="badge badge-sec">Secured</span>
            <a href="/VulnBoard/secured/csrf.php">Open</a>
        </p>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
