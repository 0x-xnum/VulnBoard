<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

requireLogin();

$pageTitle = 'DOM-Based XSS (Vulnerable)';
require __DIR__ . '/../includes/header.php';
?>

<div class="card">
    <span class="badge badge-vuln">Vulnerable</span>
    <h2>DOM-Based XSS — Client-Side Greeting</h2>
    <p>JavaScript reads the <code>name</code> URL parameter (source) and writes it directly to <code>innerHTML</code> (sink).</p>

    <form method="GET" action="/VulnBoard/vulnerable/dom_xss.php" style="margin-top: 1rem;">
        <div class="form-group">
            <label for="name">Display Name</label>
            <input type="text" id="name" name="name" placeholder="Enter your name...">
        </div>
        <button type="submit">Update Greeting</button>
    </form>

    <div class="card" style="margin-top: 1rem; background: #f9fafb;">
        <p id="greeting-output">Hello, Guest</p>
    </div>
</div>

<script>
    const params = new URLSearchParams(window.location.search);
    const userName = params.get('name');

    if (userName) {
        // Vulnerable: untrusted URL parameter written directly to innerHTML sink
        document.getElementById('greeting-output').innerHTML = 'Hello, ' + userName;
    }
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
