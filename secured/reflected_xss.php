<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

requireLogin();
sendSecurityHeaders();

$query = (string)($_GET['q'] ?? '');

$pageTitle = 'Reflected XSS (Secured)';
require __DIR__ . '/../includes/header.php';
?>

<div class="card">
    <span class="badge badge-sec">Secured</span>
    <h2>Reflected XSS — Search (Fixed)</h2>
    <p>User input is encoded with <code>htmlspecialchars()</code> (UTF-8, <code>ENT_QUOTES</code>) and protected by CSP headers.</p>

    <form method="GET" action="/VulnBoard/secured/reflected_xss.php" style="margin-top: 1rem;">
        <div class="form-group">
            <label for="q">Search term</label>
            <input type="text" id="q" name="q" value="<?= e($query) ?>" placeholder="Enter search term...">
        </div>
        <button type="submit" class="btn-success">Search</button>
    </form>

    <?php if ($query !== ''): ?>
        <div class="card" style="margin-top: 1rem; background: #f9fafb;">
            <strong>Search results for:</strong>
            <?= e($query) ?>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
