<?php
require_once 'db.php';

function enviarMensagem($from_user_id, $to_user_id, $conteudo) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO messages (from_user_id, to_user_id, conteudo) VALUES (?,?,?)");
    $stmt->execute([$from_user_id, $to_user_id, $conteudo]);
}

function listarMensagens($user1, $user2) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT messages.*, u1.nome as de, u2.nome as para 
        FROM messages 
        JOIN users u1 ON messages.from_user_id = u1.id 
        JOIN users u2 ON messages.to_user_id = u2.id
        WHERE (from_user_id=? AND to_user_id=?) OR (from_user_id=? AND to_user_id=?) 
        ORDER BY data_envio ASC");
    $stmt->execute([$user1, $user2, $user2, $user1]);
    return $stmt->fetchAll();
}

function listarUsuariosOnline($user_id) {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM users WHERE id != $user_id");
    return $stmt->fetchAll();
}
