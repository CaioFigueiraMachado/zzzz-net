<?php
require_once 'db.php';

function contarLikes($post_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM curtidas WHERE post_id = ?");
    $stmt->execute([$post_id]);
    return $stmt->fetchColumn();
}

function jaCurtiu($post_id, $user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM curtidas WHERE post_id = ? AND user_id = ?");
    $stmt->execute([$post_id, $user_id]);
    return $stmt->fetchColumn() > 0;
}

function curtir($post_id, $user_id) {
    global $pdo;
    if (!jaCurtiu($post_id, $user_id)) {
        $stmt = $pdo->prepare("INSERT INTO curtidas (post_id, user_id) VALUES (?, ?)");
        $stmt->execute([$post_id, $user_id]);
    }
}

function descurtir($post_id, $user_id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM curtidas WHERE post_id = ? AND user_id = ?");
    $stmt->execute([$post_id, $user_id]);
}
