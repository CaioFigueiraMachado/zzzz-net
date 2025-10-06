<?php
require_once __DIR__.'/../src/auth.php';
require_once __DIR__.'/../src/db.php';
require_once __DIR__.'/../src/messages.php';
check_login();

$user_id = $_SESSION['user_id'];
$usuarios = listarUsuariosOnline($user_id);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Chat - ZzzzzzzNet</title>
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

<!-- chat.php (Estrutura principal) -->
<div class="chat-page-container">
    <!-- Lista de usuários -->
    <div class="chat-sidebar">
        <h2>Usuários Online</h2>
        <ul class="usuarios">
            <?php foreach($usuarios as $u): ?>
            <li class="usuario" data-id="<?= $u['id'] ?>">
                <img src="<?= $u['foto'] ? '../uploads/'.$u['foto'] : 'https://via.placeholder.com/40' ?>" alt="Foto perfil">
                <span class="user-name"><?= $u['nome'] ?></span>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <!-- Conte

    <!-- Caixa de chat -->
    <div style="flex:2; display:flex; flex-direction:column;">
        <div class="chat-box" id="mensagens" style="flex:1;"></div>
        <form id="chatForm" style="display:flex; gap:5px;">
            <input type="hidden" id="to_user_id">
            <input type="text" id="msg" placeholder="Digite sua mensagem..." required style="flex:1; padding:10px; border-radius:20px; border:1px solid #dbdbdb;">
            <button type="submit" style="padding:10px 20px; border:none; border-radius:20px; background:#0095f6; color:#fff;">Enviar</button>
        </form>
    </div>
</div>

<script src="js/chat.js"></script>
</body>
</html>
<script src="js/notifications.js"></script>
