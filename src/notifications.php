<?php
require_once 'db.php';

function criarNotificacao($user_id, $tipo, $ref_id) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO notifications (user_id, tipo, ref_id) VALUES (?,?,?)");
    $stmt->execute([$user_id, $tipo, $ref_id]);
}

function listarNotificacoesNaoLidas($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? AND lido = 0 ORDER BY data_criacao DESC");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

function marcarNotificacoesLidas($user_id) {
    global $pdo;
    $pdo->prepare("UPDATE notifications SET lido = 1 WHERE user_id = ?")->execute([$user_id]);
}
