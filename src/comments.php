<?php
require_once 'db.php';

// Função para listar comentários de um post
function listarComentarios($post_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT c.*, u.nome FROM comentarios c JOIN users u ON c.user_id = u.id WHERE c.post_id = ? ORDER BY c.created_at ASC");
    $stmt->execute([$post_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Função para criar um novo comentário
function criarComentario($post_id, $user_id, $conteudo) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO comentarios (post_id, user_id, conteudo, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->execute([$post_id, $user_id, $conteudo]);
}

// Função para buscar o último comentário feito pelo usuário em um post
function buscarUltimoComentario($post_id, $user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT c.*, u.nome FROM comentarios c JOIN users u ON c.user_id = u.id WHERE c.post_id = ? AND c.user_id = ? ORDER BY c.created_at DESC LIMIT 1");
    $stmt->execute([$post_id, $user_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>