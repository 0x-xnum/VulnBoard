<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

requireLogin();

$query = (string)($_GET['q'] ?? '');

$pageTitle = 'Reflected XSS (Vulnerable)';
require __DIR__ . '/../includes/header.php';
?>

<div class="card">
    <span class="badge badge-vuln">Vulnerable</span>
    <h2>Reflected XSS — Search</h2>
    <p>This page reflects the <code>q</code> query parameter directly into the HTML response without encoding.</p>

    <form method="GET" action="/VulnBoard/vulnerable/reflected_xss.php" style="margin-top: 1rem;">
        <div class="form-group">
            <label for="q">Search term</label>
            <input type="text" id="q" name="q" value="<?= e($query) ?>" placeholder="Enter search term...">
        </div>
        <button type="submit">Search</button>
    </form>

    <?php if ($query !== ''): ?>
        <div class="card" style="margin-top: 1rem; background: #f9fafb;">
            <strong>Search results for:</strong>
            <?php
            // Vulnerable: raw user input echoed directly into HTML context
            echo $query;
            ?>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
