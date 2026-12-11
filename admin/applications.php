<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin();

// All applications with applicant info, newest first
$stmt = $pdo->query(
    "SELECT a.*, u.full_name, u.email
     FROM applications a
     JOIN users u ON u.id = a.user_id
     ORDER BY a.created_at DESC"
);
$applications = $stmt->fetchAll();

$page_title = 'Applications';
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
        <a href="index.php" class="logo"><img src="../images/12.png" alt="Rafiki" class="logo-img" style="height:44px;width:44px;object-fit:cover;">Rafiki <span>Admin</span></a>
        <button class="nav-toggle" id="navToggle" aria-label="Toggle menu">&#9776;</button>
        <nav class="nav-links" id="navLinks">
            <a href="index.php">Dashboard</a>
            <span style="color:#c7d4ea; font-size:.9rem;">Hi, <?= e($_SESSION['user_name']) ?></span>
            <a href="logout.php" class="btn btn-sm btn-logout">Logout</a>
        </nav>
    </div>
</header>

<main class="container page">

    <p style="margin-bottom:1rem;"><a href="index.php">&larr; Back to Dashboard</a></p>
    <h1 style="color:var(--navy); margin-bottom:1.5rem;">Applications</h1>

    <div class="card wide">
        <?php if (empty($applications)): ?>
            <p style="color:var(--muted); text-align:center; padding:1rem 0;">No applications yet.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Applicant</th>
                            <th>Course</th>
                            <th>Submitted</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($applications as $app): ?>
                        <tr>
                            <td>#<?= (int)$app['id'] ?></td>
                            <td><?= e($app['full_name']) ?><br>
                                <span class="muted" style="font-size:.8rem;"><?= e($app['email']) ?></span></td>
                            <td><?= e($app['course']) ?></td>
                            <td><?= date('d M Y', strtotime($app['created_at'])) ?></td>
                            <td><span class="badge <?= status_class($app['status']) ?>"><?= e(status_label($app['status'])) ?></span></td>
                            <td><a href="review.php?id=<?= (int)$app['id'] ?>" class="btn btn-sm">Review</a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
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
