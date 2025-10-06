<?php
require_once 'db.php';

function curtirPost($post_id, $user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM likes WHERE post_id=? AND user_id=?");
    $stmt->execute([$post_id, $user_id]);
    if (!$stmt->fetch()) {
        $stmt = $pdo->prepare("INSERT INTO likes (post_id,user_id) VALUES (?,?)");
        $stmt->execute([$post_id, $user_id]);
    }
}

function contarLikes($post_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM likes WHERE post_id=?");
    $stmt->execute([$post_id]);
    return $stmt->fetch()['total'];
}
