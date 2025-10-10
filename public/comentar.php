<?php
require_once __DIR__.'/../src/auth.php';
require_once __DIR__.'/../src/db.php';
require_once __DIR__.'/../src/comments.php';
check_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $post_id = intval($_POST['post_id']);
    $conteudo = trim($_POST['comentario']);
    if ($conteudo !== '') {
        criarComentario($post_id, $user_id, $conteudo);
        // Retorne o novo comentário renderizado (pode ser HTML ou JSON, como preferir)
        $coment = buscarUltimoComentario($post_id, $user_id); // faça essa função buscar o último comentário desse user no post
        echo '<li><strong>'.htmlspecialchars($coment['nome']).':</strong> '.htmlspecialchars($coment['conteudo']).' <small style="color:#999; margin-left:6px;">'.date('d/m H:i', strtotime($coment['created_at'])).'</small></li>';
    }
}
?>