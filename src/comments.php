<?php
require_once 'db.php';

function criarComentario($post_id, $user_id, $conteudo) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO comments (post_id, user_id, conteudo) VALUES (?,?,?)");
    $stmt->execute([$post_id, $user_id, $conteudo]);
}

function listarComentarios($post_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT comments.*, users.nome FROM comments JOIN users ON comments.user_id = users.id WHERE post_id = ? ORDER BY data_criacao ASC");
    $stmt->execute([$post_id]);
    return $stmt->fetchAll();
}
