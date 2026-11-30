<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

requireLogin();

$pdo = getDbConnection();
$status = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $content = trim((string)($_POST['content'] ?? ''));
    if ($content === '') {
        $error = 'Comment cannot be empty.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO comments (user_id, content) VALUES (:user_id, :content)');
        $stmt->execute([
            ':user_id' => $_SESSION['user_id'],
            ':content' => $content,
        ]);
        $status = 'Comment saved.';
    }
}

$comments = $pdo->query(
    'SELECT c.content, c.created_at, u.username
     FROM comments c
     JOIN users u ON u.id = c.user_id
     ORDER BY c.id DESC'
)->fetchAll();

$pageTitle = 'Stored XSS (Vulnerable)';
require __DIR__ . '/../includes/header.php';
?>

<div class="card">
    <span class="badge badge-vuln">Vulnerable</span>
    <h2>Stored XSS — Comments Board</h2>
    <p>Comments are stored in MySQL and rendered without output encoding.</p>

    <?php if ($status !== ''): ?>
        <div class="alert alert-success"><?= e($status) ?></div>
    <?php endif; ?>
    <?php if ($error !== ''): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="/VulnBoard/vulnerable/stored_xss.php" style="margin-top: 1rem;">
        <div class="form-group">
            <label for="content">New Comment</label>
            <textarea id="content" name="content" rows="3" placeholder="Write a comment..."></textarea>
        </div>
        <button type="submit">Post Comment</button>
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
                <div>
                    <?php
                    // Vulnerable: persisted DB content rendered raw into HTML
                    echo $row['content'];
                    ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
