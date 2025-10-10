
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
</header>

<div class="container">
    <form method="POST" enctype="multipart/form-data" style="margin-bottom:20px;">
        <textarea name="conteudo" placeholder="O que você quer compartilhar?" required></textarea>
        <input type="file" name="imagem" accept="image/*">
        <button type="submit">Publicar</button>
    </form>

        <div class="post" data-post-id="1">
        <div class="post-header">
            <img src="../uploads/68e8f7219c4a5.jpg" alt="Foto perfil">
            <div>
                <strong>Caio</strong><br>
                <small>10/10/2025 09:08</small>
            </div>
        </div>

                    <img src="../uploads/68e8f728a6ba9.jpg" class="post-imagem" alt="Postagem">
        
        <p>olá</p>

        <div class="post-actions">
            <button class="curtir-btn" data-id="1">❤️</button>
            <span id="like-count-1">0</span> curtidas
        </div>

        <ul id="comentarios-1">
                    </ul>

        <form class="comentario-form" data-post="1">
            <input type="text" name="comentario" placeholder="Comente..." required>
            <button type="submit">Enviar</button>
        </form>
    </div>
    </div>

<script src="js/feed.js"></script>
<script src="js/notifications.js"></script>
</body>
</html>