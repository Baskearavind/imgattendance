<?php
require_once __DIR__ . '/../config/db.php';
date_default_timezone_set('Asia/Kolkata');


$days = isset($_GET['days']) ? max(1, min(30, (int)$_GET['days'])) : 7;
$stmt = $pdo->prepare('SELECT a.id, a.marked_at, u.name, u.roll FROM attendance a JOIN users u ON u.id=a.user_id WHERE a