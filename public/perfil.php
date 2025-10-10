<?php
require_once __DIR__.'/../src/auth.php';
require_once __DIR__.'/../src/db.php';
require_once __DIR__.'/../src/posts.php';
require_once __DIR__.'/../src/comments.php';
require_once __DIR__.'/../src/likes.php';
check_login();

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action']=='update_profile') {
    $nome = $_POST['nome'] ?? $user['nome'];
    $fotoNome = $user['foto_perfil'];
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $allow = ['jpg','jpeg','png','webp','gif'];
        if (in_array($ext,$allow)) {
            $fotoNome = uniqid().'.'.$ext;
            move_uploaded_file($_FILES['foto']['tmp_name'], __DIR__.'/../uploads/'.$fotoNome);
        }
    }
    $stmt = $pdo->prepare("UPDATE users SET nome=?, foto_perfil=? WHERE id=?");
    $stmt->execute([$nome, $fotoNome, $user_id]);
    $_SESSION['nome'] = $nome;
    $_SESSION['foto_perfil'] = $fotoNome;
    header('Location: perfil.php');
    exit;
}

$stmt2 = $pdo->prepare("SELECT * FROM posts WHERE user_id=? ORDER BY created_at DESC");
$stmt2->execute([$user_id]);
$posts = $stmt2->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Perfil de <?= htmlspecialchars($user['nome'], ENT_QUOTES) ?></title>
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
    <div class="profile-header">
        <img src="<?= $user['foto_perfil'] ? '../uploads/'.$user['foto_perfil'] : 'https://via.placeholder.com/80' ?>" alt="Foto perfil">
        <div>
            <h2><?= htmlspecialchars($user['nome'], ENT_QUOTES) ?></h2>
            <p><?= count($posts) ?> postagens</p>
            <form method="POST" enctype="multipart/form-data" style="margin-top:10px;">
                <input type="hidden" name="action" value="update_profile">
                <input type="text" name="nome" value="<?= htmlspecialchars($user['nome'], ENT_QUOTES) ?>" style="margin-bottom:8px;">
                <input type="file" name="foto" accept="image/*" style="margin-bottom:8px;">
                <button type="submit">Atualizar perfil</button>
            </form>
        </div>
    </div>

    <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:10px; margin-top:20px;">
        <?php foreach($posts as $post): ?>
            <?php if($post['imagem']): ?>
                <div style="background:#fff; border:1px solid #dbdbdb; border-radius:6px; overflow:hidden;">
                    <img src="../uploads/<?= $post['imagem'] ?>" style="width:100%; display:block;">
                </div>
            <?php else: ?>
                <div style="padding:10px; background:#fff; border:1px solid #dbdbdb; border-radius:6px;">
                    <p style="font-size:13px;"><?= htmlspecialchars($post['conteudo'], ENT_QUOTES) ?></p>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>

</div>

<script src="js/feed.js"></script>
</body>
</html>
