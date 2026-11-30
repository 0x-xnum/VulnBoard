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
    if (!verifySameOrigin() || !verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit('403 Forbidden: Invalid CSRF token or origin.');
    }

    $content = trim((string)($_POST['content'] ?? ''));
    if ($content === '') {
        $error = 'Comment cannot be empty.';
    } elseif (strlen($content) > 1000) {
        $error = 'Comment must be 1000 characters or less.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO comments (user_id, content) VALUES (:user_id, :content)');
        $stmt->execute([
            ':user_id' => $_SESSION['user_id'],
            ':content' => $content,
        ]);
        $status = 'Comment saved safely.';
    }
}

$comments = $pdo->query(
    'SELECT c.content, c.created_at, u.username
     FROM comments c
     JOIN users u ON u.id = c.user_id
     ORDER BY c.id DESC'
)->fetchAll();

$pageTitle = 'Stored XSS (Secured)';
require __DIR__ . '/../includes/header.php';
?>

<div class="card">
    <span class="badge badge-sec">Secured</span>
    <h2>Stored XSS — Comments Board (Fixed)</h2>
    <p>Persisted comments are encoded with <code>htmlspecialchars()</code> before rendering, and submissions require a valid CSRF token.</p>

    <?php if ($status !== ''): ?>
        <div class="alert alert-success"><?= e($status) ?></div>
    <?php endif; ?>
    <?php if ($error !== ''): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="/VulnBoard/secured/stored_xss.php" style="margin-top: 1rem;">
        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
        <div class="form-group">
            <label for="content">New Comment</label>
            <textarea id="content" name="content" rows="3" maxlength="1000" placeholder="Write a comment..."></textarea>
        </div>
        <button type="submit" class="btn-success">Post Comment</button>
    </form>
</div>

<div class="card">
    <h3>Recent Comments</h3>
    <?php if (empty($comments)): ?>
        <p>No comments yet.</p>
    <?php else: ?>
        <?php foreach ($comments as $row): ?>
            <div style="border-bottom: 1px solid #e5e7eb; padding: 0.75rem 0;">
                <small><strong><?= e($row['username']) ?></strong> &middot; <?= e($row['created_at']) ?></small>
                <div><?= e($row['content']) ?></div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
