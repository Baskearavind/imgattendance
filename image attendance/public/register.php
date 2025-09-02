<?php
// public/register.php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../lib/image_hash.php';


date_default_timezone_set('Asia/Kolkata');


// Validate inputs
$name = trim($_POST['name'] ?? '');
$roll = trim($_POST['roll'] ?? '');
if ($name === '' || $roll === '' || empty($_FILES['photo'])) {
http_response_code(400);
exit('Missing fields.');
}


// Check roll uniqueness
$stmt = $pdo->prepare('SELECT id FROM users WHERE roll = ?');
$stmt->execute([$roll]);
if ($stmt->fetch()) {
exit('Roll number already exists.');
}


// Handle upload
$up = $_FILES['photo'];
if ($up['error'] !== UPLOAD_ERR_OK) {
exit('Upload failed.');
}


$ext = strtolower(pathinfo($up['name'], PATHINFO_EXTENSION));
$allowed = ['jpg','jpeg','png','webp'];
if (!in_array($ext, $allowed, true)) {
exit('Unsupported file type.');
}


$dir = __DIR__ . '/uploads/reference/';
if (!is_dir($dir)) {
mkdir($dir, 0775, true);
}
$fname = preg_replace('/[^a-zA-Z0-9_-]/','_', $roll) . '_' . time() . '.' . $ext;
$dest = $dir . $fname;
if (!move_uploaded_file($up['tmp_name'], $dest)) {
exit('Failed to move upload.');
}


// Compute aHash
try {
$hash = compute_aHash($dest);
} catch (Throwable $e) {
@unlink($dest);
exit('Image processing error: ' . htmlspecialchars($e->getMessage()));
}


// Store
$stmt = $pdo->prepare('INSERT INTO users (name, roll, img_path, img_hash) VALUES (?, ?, ?, ?)');
$stmt->execute([$name, $roll, 'uploads/reference/'.$fname, $hash]);


header('Location: index.php?ok=1#register');