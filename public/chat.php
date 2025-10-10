<?php
require_once __DIR__.'/../src/auth.php';
require_once __DIR__.'/../src/db.php';
// require_once __DIR__.'/../src/messages.php';
check_login();

$user_id = $_SESSION['user_id'];

// Lista de usuários online (excluindo o próprio usuário)
$stmt = $pdo->prepare("SELECT id, nome, foto_perfil FROM users WHERE id != ?");
$stmt->execute([$user_id]);
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat - ZzzzzzzNet</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .chat-page-container {
            display: flex;
            gap: 20px;
            padding: 20px;
        }
        .chat-sidebar {
            width: 250px;
            background: #f5f5f5;
            border: 1px solid #dbdbdb;
            border-radius: 8px;
            padding: 10px;
            height: 80vh;
            overflow-y: auto;
        }
        .chat-sidebar h2 {
            margin-top: 0;
        }
        .usuarios li {
            display: flex;
            align-items: center;
            padding: 5px;
            cursor: pointer;
            border-radius: 5px;
            transition: background 0.2s;
        }
        .usuarios li:hover {
            background: #e0e0e0;
        }
        .usuarios img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 10px;
        }
        .chat-box-container {
            flex: 2;
            display: flex;
            flex-direction: column;
            height: 80vh;
            border: 1px solid #dbdbdb;
            border-radius: 8px;
            overflow: hidden;
        }
        .chat-box {
            flex: 1;
            padding: 10px;
            overflow-y: auto;
            background: #fafafa;
        }
        .mensagem {
            margin-bottom: 10px;
        }
        .mensagem .nome {
            font-weight: bold;
        }
        .mensagem .hora {
            font-size: 11px;
            color: #999;
            margin-left: 5px;
        }
        #chatForm {
            display: flex;
            gap: 5px;
            padding: 10px;
            border-top: 1px solid #dbdbdb;
            background: #fff;
        }
        #chatForm input[type="text"] {
            flex: 1;
            padding: 10px;
            border-radius: 20px;
            border: 1px solid #dbdbdb;
        }
        #chatForm button {
            padding: 10px 20px;
            border: none;
            border-radius: 20px;
            background: #0095f6;
            color: #fff;
            cursor: pointer;
        }
    </style>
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

<div class="chat-page-container">
    <!-- Lista de usuários online -->
    <div class="chat-sidebar">
        <h2>Usuários Online</h2>
        <ul class="usuarios">
            <?php foreach($usuarios as $u): ?>
            <li class="usuario" data-id="<?= $u['id'] ?>">
                <img src="<?= $u['foto_perfil'] ? '../uploads/'.$u['foto_perfil'] : 'https://via.placeholder.com/40' ?>" alt="Foto perfil">
                <span class="user-name"><?= htmlspecialchars($u['nome'], ENT_QUOTES) ?></span>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <!-- Caixa de chat -->
    <div class="chat-box-container">
        <div class="chat-box" id="mensagens">
            <p style="color:#999;">Selecione um usuário para iniciar a conversa</p>
        </div>

        <form id="chatForm">
            <input type="hidden" id="to_user_id">
            <input type="text" id="msg" placeholder="Digite sua mensagem..." required>
            <button type="submit">Enviar</button>
        </form>
    </div>
</div>

<script src="./js/chat.js"></script>
<script src="./js/notifications.js"></script>
</body>
</html>