<?php
// One-time script: creates the single admin account.
// Run once, then DELETE this file.
require_once __DIR__ . '/config/database.php';

$email = 'admin@rafiki.org';
$password = 'Admin@123'; // CHANGE THIS after first login

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare(
    "INSERT INTO users (full_name, email, password, role)
     VALUES ('Rafiki Admin', ?, ?, 'admin')
     ON DUPLICATE KEY UPDATE password = VALUES(password)"
);
$stmt->execute([$email, $hash]);

echo "Admin account ready: $email\n";
