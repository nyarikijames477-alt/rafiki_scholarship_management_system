<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

require_login();

// Quick counts for the dashboard cards
$appCount = $pdo->prepare("SELECT COUNT(*) FROM applications WHERE user_id = ?");
$appCount->execute([$_SESSION['user_id']]);
$applications_count = (int)$appCount->fetchColumn();

$notifCount = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
$notifCount->execute([$_SESSION['user_id']]);
$unread_notifications = (int)$notifCount->fetchColumn();

$body_class = 'bg-dashboard';
$page_title = 'My Dashboard';
include __DIR__ . '/includes/header.php';
?>

<h1 style="color:var(--navy); margin-bottom:.3rem;">Welcome, <?= e($_SESSION['user_name']) ?> 👋</h1>
<p style="color:var(--muted);">This is your scholarship applicant dashboard.</p>

<div class="dashboard-grid">
    <a href="applications.php" class="stat-card" style="text-decoration:none;">
        <h3>My Applications</h3>
        <p>You have submitted <strong><?= $applications_count ?></strong> application(s).</p>
        <span class="coming">View status</span>
    </a>
    <a href="apply.php" class="stat-card" style="text-decoration:none;">
        <h3>New Application</h3>
        <p>Start a new scholarship application form and upload documents.</p>
        <span class="coming">Apply now</span>
    </a>
    <a href="notifications.php" class="stat-card" style="text-decoration:none;">
        <h3>Notifications</h3>
        <p>
            <?php if ($unread_notifications > 0): ?>
                <strong><?= $unread_notifications ?></strong> unread update(s).
            <?php else: ?>
                No unread updates.
            <?php endif; ?>
        </p>
        <span class="coming">View alerts</span>
    </a>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
