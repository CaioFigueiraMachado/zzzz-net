<?php
require_once __DIR__.'/../src/auth.php';
require_once __DIR__.'/../src/db.php';
require_once __DIR__.'/../src/posts.php';
require_once __DIR__.'/../src/comments.php';
require_once __DIR__.'/../src/likes.php';
check_login();

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['conteudo'])) {
    $conteudo = $_POST['conteudo'];
    $imagem = null;
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === 0) {
        $ext = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
        $allow = ['jpg','jpeg','png','webp','gif'];
        if (in_array($ext,$allow)) {
            $nomeArquivo = uniqid().'.'.$ext;
            move_uploaded_file($_FILES['imagem']['tmp_name'], __DIR__.'/../uploads/'.$nomeArquivo);
            $imagem = $nomeArquivo;
        }
    }
    criarPost($user_id, $conteudo, $imagem);
    header('Location: index.php');
    exit;
}

$posts = listarPosts();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>ZzzzzzzNet</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>ZzzzzzzNet</h1>
    <nav>
        <a href="index.php">Feed</a>
        <a href="perfil.php">Perfil</a>
        <a href="chat.php">Chat</a>
        <a href="logout.php">Sair</a>
    </nav>

    
</div>

</header>

<div class="container">
    <form method="POST" enctype="multipart/form-data" style="margin-bottom:20px;">
        <textarea name="conteudo" placeholder="O que você quer compartilhar?" required></textarea>
        <input type="file" name="imagem" accept="image/*">
        <button type="submit">Publicar</button>
    </form>

    <?php foreach($posts as $post): ?>
    <div class="post" data-post-id="<?= $post['id'] ?>">
        <div class="post-header">
    <img src="<?= $post['foto'] ? '../uploads/'.$post['foto'] : 'https://via.placeholder.com/40' ?>" alt="Foto perfil">
    <div>
        <strong><?= htmlspecialchars($post['nome'], ENT_QUOTES) ?></strong><br>
        <small><?= date('d/m/Y H:i', strtotime($post['data_criacao'])) ?></small>
    </div>
</div>


        <?php if($post['imagem']): ?>
            <img src="../uploads/<?= $post['imagem'] ?>" class="post-imagem" alt="Postagem">
        <?php endif; ?>

        <p><?= nl2br(htmlspecialchars($post['conteudo'], ENT_QUOTES)) ?></p>

        <div class="post-actions">
            <button class="curtir-btn" data-id="<?= $post['id'] ?>">❤️</button>
            <span id="like-count-<?= $post['id'] ?>"><?= contarLikes($post['id']) ?></span> curtidas
        </div>

        <ul id="comentarios-<?= $post['id'] ?>">
            <?php 
            $comentarios = listarComentarios($post['id']);
            foreach($comentarios as $c):
            ?>
            
  <strong><?= htmlspecialchars($c['nome'], ENT_QUOTES) ?>:</strong> 
  <?= htmlspecialchars($c['conteudo'], ENT_QUOTES) ?>
  <small style="color:#999; margin-left:6px;">
    <?= date('d/m H:i', strtotime($c['data_criacao'])) ?>
  </small>


            <?php endforeach; ?>
        </ul>

        <form class="comentario-form" data-post="<?= $post['id'] ?>">
            <input type="text" name="comentario" placeholder="Comente..." required>
            <button type="submit">Enviar</button>
        </form>
    </div>
    <?php endforeach; ?>
</div>

<script src="js/feed.js"></script>
</body>
</html>
<script src="js/notifications.js"></script>
