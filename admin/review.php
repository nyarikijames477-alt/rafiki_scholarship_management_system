<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin();

$app_id = (int)($_REQUEST['id'] ?? 0);
if ($app_id <= 0) {
    header('Location: applications.php');
    exit;
}

// ---- Fetch application + applicant ----
$stmt = $pdo->prepare(
    "SELECT a.*, u.full_name, u.email
     FROM applications a
     JOIN users u ON u.id = a.user_id
     WHERE a.id = ?"
);
$stmt->execute([$app_id]);
$app = $stmt->fetch();

if (!$app) {
    header('Location: applications.php');
    exit;
}

// ---- Fetch uploaded documents ----
$docStmt = $pdo->prepare("SELECT * FROM documents WHERE application_id = ?");
$docStmt->execute([$app_id]);
$documents = $docStmt->fetchAll();

$errors  = [];
$updated = isset($_GET['updated']);

// ============================================================
// HANDLE APPROVE / REJECT
// ============================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verify_csrf()) {
        $errors[] = 'Your session expired. Please try again.';
    }

    $decision = $_POST['decision'] ?? '';

    if (!in_array($decision, ['approve', 'reject'], true)) {
        $errors[] = 'Invalid action.';
    }
    if (in_array($app['status'], ['approved', 'rejected'], true)) {
        $errors[] = 'This application has already been decided.';
    }

    if (empty($errors)) {
        $new_status = $decision === 'approve' ? 'approved' : 'rejected';
        $decision_db = $decision === 'approve' ? 'approved' : 'rejected';
        $title = $decision === 'approve' ? 'Application Approved' : 'Application Rejected';
        $message = "Your scholarship application (#{$app_id}) has been "
                 . ($decision === 'approve' ? 'approved.' : 'rejected.');

        try {
            $pdo->beginTransaction();

            // 1. Update application status
            $pdo->prepare("UPDATE applications SET status = ? WHERE id = ?")
                ->execute([$new_status, $app_id]);

            // 2. Save review record
            $pdo->prepare(
                "INSERT INTO reviews (application_id, admin_id, decision, reviewed_at)
                 VALUES (?, ?, ?, NOW())"
            )->execute([$app_id, $_SESSION['user_id'], $decision_db]);

            // 3. Notify the applicant
            $pdo->prepare(
                "INSERT INTO notifications (user_id, application_id, title, message)
                 VALUES (?, ?, ?, ?)"
            )->execute([$app['user_id'], $app_id, $title, $message]);

            $pdo->commit();

            header("Location: review.php?id=$app_id&updated=1");
            exit;

        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = 'Something went wrong. Please try again.';
        }
    }
} else {
    // GET: mark a submitted application as under review when admin opens it
    if ($app['status'] === 'submitted') {
        $pdo->prepare("UPDATE applications SET status = 'under_review' WHERE id = ?")
            ->execute([$app_id]);
        $app['status'] = 'under_review';
    }
}

$already_decided = in_array($app['status'], ['approved', 'rejected'], true);

$page_title = 'Review Application #' . $app_id;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title) ?> | Rafiki Admin</title>
    <link rel="stylesheet" href="../css/style.css?v=21">
</head>
<body class="bg-admin-pages">

<header class="site-header">
    <div class="container nav">
        <a href="applications.php" class="logo"><img src="../images/12.png" alt="Rafiki" class="logo-img" style="height:44px;width:44px;object-fit:cover;">Rafiki <span>Admin</span></a>
        <button class="nav-toggle" id="navToggle" aria-label="Toggle menu">&#9776;</button>
        <nav class="nav-links" id="navLinks">
            <a href="index.php">Dashboard</a>
            <a href="applications.php">Applications</a>
            <span style="color:#c7d4ea; font-size:.9rem;">Hi, <?= e($_SESSION['user_name']) ?></span>
            <a href="logout.php" class="btn btn-sm btn-logout">Logout</a>
        </nav>
    </div>
</header>

<main class="container page">

    <p style="margin-bottom:1rem;"><a href="applications.php">&larr; Back to Applications</a></p>

    <?php if ($updated): ?>
        <div class="alert alert-success">Decision saved. The applicant has been notified.</div>
    <?php endif; ?>
    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $error): ?><?= e($error) ?><br><?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- ================= APPLICATION DETAILS ================= -->
    <div class="card wide">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; margin-bottom:1.2rem;">
            <h2 style="color:var(--navy); margin:0;">Application #<?= (int)$app_id ?></h2>
            <span class="badge <?= status_class($app['status']) ?>"><?= e(status_label($app['status'])) ?></span>
        </div>

        <h3 style="color:var(--navy); margin-bottom:.6rem;">Applicant</h3>
        <dl class="detail-grid" style="margin-bottom:1.4rem;">
            <dt>Full Name</dt><dd><?= e($app['full_name']) ?></dd>
            <dt>Email</dt><dd><?= e($app['email']) ?></dd>
            <dt>Cycle</dt><dd><?= e($app['scholarship_cycle']) ?></dd>
            <dt>Submitted</dt><dd><?= date('d M Y, H:i', strtotime($app['created_at'])) ?></dd>
        </dl>

        <h3 style="color:var(--navy); margin-bottom:.6rem;">Personal Information</h3>
        <dl class="detail-grid" style="margin-bottom:1.4rem;">
            <dt>Phone</dt><dd><?= e($app['phone']) ?></dd>
            <dt>Date of Birth</dt><dd><?= e($app['date_of_birth']) ?></dd>
            <dt>Gender</dt><dd><?= e($app['gender']) ?></dd>
            <dt>Nationality</dt><dd><?= e($app['nationality']) ?></dd>
            <dt>Address</dt><dd><?= e($app['address']) ?></dd>
        </dl>

        <h3 style="color:var(--navy); margin-bottom:.6rem;">Education</h3>
        <dl class="detail-grid" style="margin-bottom:1.4rem;">
            <dt>School</dt><dd><?= e($app['school']) ?></dd>
            <dt>Level</dt><dd><?= e($app['education_level']) ?></dd>
            <dt>Year of Study</dt><dd><?= e($app['year_of_study']) ?></dd>
            <dt>GPA / Grade</dt><dd><?= e($app['gpa']) ?></dd>
            <dt>Course</dt><dd><?= e($app['course']) ?></dd>
        </dl>

        <h3 style="color:var(--navy); margin-bottom:.6rem;">Statement of Purpose</h3>
        <p style="white-space:pre-wrap; margin-bottom:1.4rem;"><?= e($app['statement']) ?></p>

        <h3 style="color:var(--navy); margin-bottom:.6rem;">Parent / Guardian</h3>
        <dl class="detail-grid" style="margin-bottom:1.4rem;">
            <dt>Name</dt><dd><?= e($app['guardian_name']) ?></dd>
            <dt>Phone</dt><dd><?= e($app['guardian_phone']) ?></dd>
            <dt>Relationship</dt><dd><?= e($app['guardian_relationship']) ?></dd>
        </dl>

        <h3 style="color:var(--navy); margin-bottom:.6rem;">Documents</h3>
        <?php if (empty($documents)): ?>
            <p class="muted">No documents uploaded.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Document</th><th>File</th><th></th></tr></thead>
                    <tbody>
                    <?php foreach ($documents as $doc): ?>
                        <tr>
                            <td><?= e(ucwords(str_replace('_', ' ', $doc['document_type']))) ?></td>
                            <td><?= e($doc['original_name']) ?></td>
                            <td><a href="view_doc.php?id=<?= (int)$doc['id'] ?>" target="_blank" class="btn btn-sm btn-gray">View</a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- ================= DECISION BUTTONS ================= -->
    <div class="card wide" style="margin-top:1.5rem; text-align:center;">
        <h2 style="color:var(--navy); margin-top:0;">Decision</h2>

        <?php if ($already_decided): ?>
            <p class="muted">This application has already been
                <strong><?= e(status_label($app['status'])) ?></strong>.</p>
        <?php else: ?>
            <form method="POST" action="review.php?id=<?= (int)$app_id ?>"
                  onsubmit="return confirm('Are you sure? The applicant will be notified immediately.');">
                <?= csrf_field() ?>
                <input type="hidden" name="application_id" value="<?= (int)$app_id ?>">

                <div style="display:flex; gap:1rem; justify-content:center; flex-wrap:wrap;">
                    <button type="submit" name="decision" value="approve" class="btn btn-approve">
                        &#10003; Approve
                    </button>
                    <button type="submit" name="decision" value="reject" class="btn btn-reject">
                        &#10007; Reject
                    </button>
                </div>
            </form>
        <?php endif; ?>
    </div>

</main>

<footer class="site-footer">
    <div class="container">
        &copy; <?= date('Y') ?> Rafiki Foundation — Admin Portal
    </div>
</footer>
<script src="../js/main.js?v=21"></script>
</body>
</html>
