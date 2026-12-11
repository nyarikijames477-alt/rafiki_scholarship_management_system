<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

require_login();

// Mark all of this user's notifications as read when they open the page
$pdo->prepare(
    "UPDATE notifications SET is_read = 1 WHERE user_id = ? AND is_read = 0"
)->execute([$_SESSION['user_id']]);

$stmt = $pdo->prepare(
    "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 50"
);
$stmt->execute([$_SESSION['user_id']]);
$notifications = $stmt->fetchAll();

$body_class = 'bg-dashboard';
$page_title = 'Notifications';
include __DIR__ . '/includes/header.php';
?>

<h1 style="color:var(--navy); margin-bottom:.3rem;">Notifications</h1>
<p style="color:var(--muted); margin-bottom:1.5rem;">Updates about your applications.</p>

<?php if (empty($notifications)): ?>
    <div class="card">
        <p style="color:var(--muted); text-align:center; padding:1rem 0;">No notifications yet.</p>
    </div>
<?php else: ?>
    <?php foreach ($notifications as $n): ?>
        <div class="card notif-item">
            <strong style="color:var(--navy);"><?= e($n['title']) ?></strong>
            <span class="muted" style="float:right; font-size:.8rem;">
                <?= date('d M Y, H:i', strtotime($n['created_at'])) ?>
            </span>
            <p style="margin-top:.4rem;"><?= e($n['message']) ?></p>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
