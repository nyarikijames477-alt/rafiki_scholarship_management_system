<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

// If an admin is already logged in, skip the login page
if (is_logged_in() && ($_SESSION['user_role'] ?? '') === 'admin') {
    header('Location: index.php');
    exit;
}

$errors = [];
$email  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verify_csrf()) {
        $errors[] = 'Your session expired. Please try again.';
    }

    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $errors[] = 'Please enter your email and password.';
    } else {

        // Look up the account by email
        $stmt = $pdo->prepare("SELECT id, full_name, password, role FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // Must be a valid password AND an admin account
        if ($user && $user['role'] === 'admin' && password_verify($password, $user['password'])) {

            // Successful login — store admin in the session
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_role'] = 'admin';

            header('Location: index.php');
            exit;

        } else {
            // Same message for wrong email, wrong password, or non-admin account
            $errors[] = 'Invalid email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Rafiki Foundation</title>
    <link rel="stylesheet" href="../css/style.css?v=21">
</head>
<body class="bg-admin">

<header class="site-header">
    <div class="container nav">
        <a href="index.php" class="logo"><img src="../images/12.png" alt="Rafiki" class="logo-img" style="height:44px;width:44px;object-fit:cover;">Rafiki <span>Admin</span></a>
        <nav class="nav-links">
            <a href="../index.php">&larr; Back to Site</a>
        </nav>
    </div>
</header>

<main class="container page" style="display:flex; align-items:flex-start; justify-content:center;">

    <div class="card">
        <h2>Admin Login</h2>
        <p class="subtitle">Enter your admin credentials to continue.</p>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $error): ?>
                    <?= e($error) ?><br>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email"
                       value="<?= e($email) ?>" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="password-wrap">
                    <input type="password" id="password" name="password" required>
                    <button type="button" class="eye-toggle" data-target="password" aria-label="Show password">
                        <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        <svg class="icon-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-block">Log In</button>
        </form>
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
