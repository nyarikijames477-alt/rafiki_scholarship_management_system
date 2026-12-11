<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin();

// Count applications by status
$counts = $pdo->query(
    "SELECT status, COUNT(*) AS total FROM applications GROUP BY status"
)->fetchAll(PDO::FETCH_KEY_PAIR);

$total      = array_sum($counts);
$approved   = $counts['approved'] ?? 0;
$rejected   = $counts['rejected'] ?? 0;

$page_title = 'Admin Dashboard';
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
            <span style="color:#c7d4ea; font-size:.9rem;">Hi, <?= e($_SESSION['user_name']) ?></span>
            <a href="logout.php" class="btn btn-sm btn-logout">Logout</a>
        </nav>
    </div>
</header>

<main class="container page">

    <h1 style="color:var(--navy); margin-bottom:1.5rem;">Dashboard</h1>

    <div class="dashboard-grid">

        <!-- Clickable: opens the applications/review page -->
        <a href="applications.php" class="stat-card" style="text-decoration:none;">
            <h3>Applications</h3>
            <p style="font-size:2rem; color:var(--navy); font-weight:700;"><?= $total ?></p>
            <span class="coming">Click to review</span>
        </a>

        <div class="stat-card">
            <h3>Approved</h3>
            <p style="font-size:2rem; color:var(--success); font-weight:700;"><?= $approved ?></p>
        </div>

        <div class="stat-card">
            <h3>Rejected</h3>
            <p style="font-size:2rem; color:var(--danger); font-weight:700;"><?= $rejected ?></p>
        </div>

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
