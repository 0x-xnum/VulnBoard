<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

requireLogin();
sendSecurityHeaders();

$pageTitle = 'DOM-Based XSS (Secured)';
require __DIR__ . '/../includes/header.php';
?>

<div class="card">
    <span class="badge badge-sec">Secured</span>
    <h2>DOM-Based XSS — Client-Side Greeting (Fixed)</h2>
    <p>Reads the <code>name</code> URL parameter (source) and writes it via <code>textContent</code> (safe sink) from an external script under a strict CSP.</p>

    <form method="GET" action="/VulnBoard/secured/dom_xss.php" style="margin-top: 1rem;">
        <div class="form-group">
            <label for="name">Display Name</label>
            <input type="text" id="name" name="name" placeholder="Enter your name...">
        </div>
        <button type="submit" class="btn-success">Update Greeting</button>
    </form>

    <div class="card" style="margin-top: 1rem; background: #f9fafb;">
        <p id="secured-greeting-output">Hello, Guest</p>
    </div>
</div>

<script src="/VulnBoard/assets/script.js"></script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
