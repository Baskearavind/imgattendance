<?php
// public/mark.php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../lib/image_hash.php';


date_default_timezone_set('Asia/Kolkata');


$threshold = isset($_POST['threshold']) ? max(0, min(64, (int)$_POST['threshold'])) : 10;


if (empty($_FILES['probe']) || $_FILES['probe']['error'] !== UPLOAD_ERR_OK) {
exit('No image uploaded.');
}


$up = $_FILES['probe'];
$ext = strtolower(pathinfo($up['name'], PATHINFO_EXTENSION));
$allowed = ['jpg','jpeg','png','webp'];
if (!in_array($ext, $allowed, true)) {
exit('Unsupported file type.');
}


$dir = __DIR__ . '/uploads/probes/';
if (!is_dir($dir)) mkdir($dir, 0775, true);
$fname = 'probe_' . time() . '.' . $ext;
$dest = $dir . $fname;
if (!move_uploaded_file($up['tmp_name'], $dest)) {
exit('Failed to move upload.');
}


try {
$probeHash = compute_aHash($dest);
} catch (Throwable $e) {
@unlink($dest);
exit('Image processing error: ' . htmlspecialchars($e->getMessage()));
}


// Fetch all users and compute distances
$users = $pdo->query('SELECT id, name, roll, img_hash FROM users')->fetchAll();
if (!$users) {
exit('No registered users.');
}


$best = null; $bestDist = PHP_INT_MAX;
foreach ($users as $u) {
$d = hamming_distance($probeHash, $u['img_hash']);
if ($d < $bestDist) { $bestDist = $d; $best = $u; }
}


if ($bestDist <= $threshold) {
// Mark attendance (unique per day)
$stmt = $pdo->prepare('INSERT IGNORE INTO attendance (user_id, marked_at) VALUES (?, NOW())');
$stmt->execute([$best['id']]);


echo '<link rel="stylesheet" href="assets/style.css" />';
echo '<div class="result ok">Matched: <b>' . htmlspecialchars($best['name']) . '</b> (' . htmlspecialchars($best['roll']) . '), Distance: ' . $bestDist . '. Attendance marked for today.</div>';
echo '<p><a href="index.php#mark">Back</a> · <a href="history.php">View History</a></p>';
} else {
echo '<link rel="stylesheet" href="assets/style.css" />';
echo '<div class="result err">No confident match. Best distance = ' . $bestDist . ' (threshold ' . $threshold . '). Try a clearer, frontal photo or increase the threshold carefully.</div>';
}