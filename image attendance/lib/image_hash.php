<?php
// lib/image_hash.php
// Simple average hash (aHash) using PHP GD


function loadImageResource(string $path) {
$info = getimagesize($path);
if ($info === false) {
throw new RuntimeException('Invalid image.');
}
$mime = $info['mime'] ?? '';
return match ($mime) {
'image/jpeg' => imagecreatefromjpeg($path),
'image/png' => imagecreatefrompng($path),
'image/webp' => function_exists('imagecreatefromwebp') ? imagecreatefromwebp($path) : null,
default => null,
} ?: throw new RuntimeException('Unsupported image type: ' . $mime);
}


function compute_aHash(string $path, int $size = 8): string {
$src = loadImageResource($path);
$dst = imagecreatetruecolor($size, $size);


// Resize
imagecopyresampled($dst, $src, 0, 0, 0, 0, $size, $size, imagesx($src), imagesy($src));


// Grayscale & collect values
$sum = 0; $pixels = [];
for ($y = 0; $y < $size; $y++) {
for ($x = 0; $x < $size; $x++) {
$rgb = imagecolorat($dst, $x, $y);
$r = ($rgb >> 16) & 0xFF; $g = ($rgb >> 8) & 0xFF; $b = $rgb & 0xFF;
$gray = (int) round(0.299*$r + 0.587*$g + 0.114*$b);
$pixels[] = $gray;
$sum += $gray;
}
}
$avg = $sum / ($size * $size);


// Build 64-bit string of bits (0/1)
$bits = '';
foreach ($pixels as $px) {
$bits .= ($px >= $avg) ? '1' : '0';
}


imagedestroy($src); imagedestroy($dst);
return $bits; // 64 characters
}


function hamming_distance(string $a, string $b): int {
if (strlen($a) !== strlen($b)) {
throw new InvalidArgumentException('Hash length mismatch');
}
$dist = 0; $len = strlen($a);
for ($i = 0; $i < $len; $i++) {
if ($a[$i] !== $b[$i]) $dist++;
}
return $dist;
}