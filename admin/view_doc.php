<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin();

$doc_id = (int)($_GET['id'] ?? 0);
if ($doc_id <= 0) {
    http_response_code(404);
    exit('Document not found.');
}

// Fetch the document record
$stmt = $pdo->prepare(
    "SELECT d.*, a.user_id
     FROM documents d
     JOIN applications a ON a.id = d.application_id
     WHERE d.id = ?"
);
$stmt->execute([$doc_id]);
$doc = $stmt->fetch();

$path = __DIR__ . '/../uploads/' . ($doc['stored_name'] ?? '');

if (!$doc || !is_file($path)) {
    http_response_code(404);
    exit('Document file not found.');
}

// Detect real MIME type from file contents (safe)
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime  = finfo_file($finfo, $path) ?: 'application/octet-stream';
finfo_close($finfo);

// Only allow viewing common document types inline
$allowed = ['application/pdf', 'image/jpeg', 'image/png', 'image/gif'];
if (!in_array($mime, $allowed, true)) {
    $mime = 'application/octet-stream';
}

header('Content-Type: ' . $mime);
header('Content-Disposition: inline; filename="' . preg_replace('/[^A-Za-z0-9._-]/', '_', $doc['original_name']) . '"');
header('Content-Length: ' . filesize($path));
header('X-Content-Type-Options: nosniff');
readfile($path);
exit;
