<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

require_login();

// Same list as apply.php — used to warn about missing documents
$required_docs = [
    'birth_certificate'    => 'Birth Certificate',
    'academic_certificate' => 'Academic Certificate / Transcript',
    'national_id'          => 'National ID or Passport',
    'passport_photo'       => 'Passport Size Photo',
];

$stmt = $pdo->prepare(
    "SELECT * FROM applications WHERE user_id = ? ORDER BY created_at DESC"
);
$stmt->execute([$_SESSION['user_id']]);
$applications = $stmt->fetchAll();

// Fetch uploaded document types for each application
$docStmt = $pdo->prepare(
    "SELECT document_type FROM documents WHERE application_id = ?"
);
$docs_by_app = [];
foreach ($applications as $app) {
    $docStmt->execute([$app['id']]);
    $docs_by_app[$app['id']] = array_column($docStmt->fetchAll(), 'document_type');
}

$body_class = 'bg-dashboard';
$page_title = 'My Applications';
include __DIR__ . '/includes/header.php';
?>

<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; margin-bottom:1.5rem;">
    <div>
        <h1 style="color:var(--navy); margin-bottom:.3rem;">My Applications</h1>
        <p style="color:var(--muted);">Track the status of your scholarship applications.</p>
    </div>
    <a href="apply.php" class="btn">+ New Application</a>
</div>

<?php if (isset($_GET['submitted'])): ?>
    <div class="alert alert-success">Your application was submitted successfully. You will be notified when it is reviewed.</div>
<?php endif; ?>

<?php if (empty($applications)): ?>
    <div class="card">
        <p style="color:var(--muted); text-align:center; padding:1rem 0;">
            You have not submitted any applications yet.
        </p>
        <a href="apply.php" class="btn btn-block">Start Your Application</a>
    </div>
<?php else: ?>
    <?php foreach ($applications as $app): ?>
        <?php
            $uploaded_types = $docs_by_app[$app['id']] ?? [];
            $missing = array_diff(array_keys($required_docs), $uploaded_types);
        ?>
        <div class="card wide app-card">
            <div class="app-card-head">
                <div>
                    <strong>Application #<?= (int)$app['id'] ?></strong>
                    <span class="muted"> &middot; <?= e($app['scholarship_cycle']) ?> cycle</span><br>
                    <span class="muted" style="font-size:.85rem;">
                        Submitted <?= date('d M Y', strtotime($app['created_at'])) ?>
                    </span>
                </div>
                <span class="badge <?= status_class($app['status']) ?>">
                    <?= e(status_label($app['status'])) ?>
                </span>
            </div>

            <div class="app-card-body">
                <p><strong>Course:</strong> <?= e($app['course']) ?></p>
                <p><strong>School:</strong> <?= e($app['school']) ?></p>
                <p><strong>Documents:</strong>
                    <?= count($uploaded_types) ?>/<?= count($required_docs) ?> uploaded
                </p>
            </div>

            <?php if (!empty($missing)): ?>
                <div class="alert alert-error" style="margin:0;">
                    Missing documents:
                    <?php foreach ($missing as $type): ?>
                        <?= e($required_docs[$type]) ?><?= $type !== end($missing) ? ', ' : '' ?>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-info" style="margin:0;">All required documents received.</div>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
