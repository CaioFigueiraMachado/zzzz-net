<?php
require_once 'auth.php';
require_once 'comments.php';
require_once 'notifications.php';
check_login();

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $post_id = $_POST['post_id'];
    $conteudo = $_POST['conteudo'];
    criarComentario($post_id, $_SESSION['user_id'], $conteudo);

    // Notificação para o dono da postagem
    require_once 'posts.php';
    $stmt = $pdo->prepare("SELECT user_id FROM posts WHERE id=?");
    $stmt->execute([$post_id]);
    $postOwner = $stmt->fetch()['user_id'];
    if($postOwner != $_SESSION['user_id']){
        criarNotificacao($postOwner, 'resposta', $post_id);
    }


$stmtPost = $pdo->prepare("SELECT user_id FROM posts WHERE id=?");
$stmtPost->execute([$post_id]);
$postOwner = $stmtPost->fetchColumn();

if ($postOwner && $postOwner != $_SESSION['user_id']) {
    criarNotificacao($postOwner, 'comentario', $post_id);
}
