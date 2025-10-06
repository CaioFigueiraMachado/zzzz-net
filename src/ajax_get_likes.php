<?php
require_once 'auth.php';
require_once 'db.php';
check_login();

$post_ids = $_GET['post_ids'] ?? '';
$ids = array_filter(array_map('intval', explode(',', $post_ids)));

if (empty($ids)) {
    echo json_encode([]);
    exit;
}

$placeholders = implode(',', array_fill(0, count($ids), '?'));
$stmt = $pdo->prepare("SELECT post_id, COUNT(*) AS total FROM likes WHERE post_id IN ($placeholders) GROUP BY post_id");
$stmt->execute($ids);
$res = $stmt->fetchAll();

$out = [];
foreach($res as $r) $out[$r['post_id']] = intval($r['total']);
echo json_encode($out);
