<?php
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title ?? 'Rafiki Scholarship') ?> | Rafiki Foundation</title>
    <link rel="stylesheet" href="css/style.css?v=21">
</head>
<body class="<?= e($body_class ?? '') ?>">
<header class="site-header">
    <div class="container nav">
        <a href="index.php" class="logo"><img src="images/12.png" alt="Rafiki" class="logo-img" style="height:44px;width:44px;object-fit:cover;">Rafiki <span>Scholarship</span></a>
        <button class="nav-toggle" id="navToggle" aria-label="Toggle menu">&#9776;</button>
        <nav class="nav-links" id="navLinks">
            <?php if (is_logged_in()): ?>
                <a href="dashboard.php">Dashboard</a>
                <a href="applications.php">My Applications</a>
                <a href="notifications.php" class="nav-bell" title="Notifications" aria-label="Notifications">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.7 21a2 2 0 0 1-3.4 0"/></svg>
                </a>
                <a href="logout.php" class="btn btn-sm btn-logout">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container page">
