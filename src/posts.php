<?php
require_once 'db.php';

function criarPost($user_id, $conteudo, $imagem = null) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO posts (user_id, conteudo, imagem) VALUES (?,?,?)");
    $stmt->execute([$user_id, $conteudo, $imagem]);
}

function listarPosts() {
    global $pdo;
    $stmt = $pdo->query("SELECT p.*, u.nome, u.foto_perfil 
        FROM posts p 
        JOIN users u ON p.user_id = u.id 
        ORDER BY p.created_at DESC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
