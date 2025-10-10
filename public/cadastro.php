<?php
require_once __DIR__.'/../src/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    // Verifica se o e-mail já existe
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetchColumn() > 0) {
        $erro = "Este e-mail já está cadastrado!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO users (nome,email,senha) VALUES (?,?,?)");
        if ($stmt->execute([$nome,$email,$senha])) {
            header('Location: login.php');
            exit;
        } else {
            $erro = "Erro ao cadastrar usuário.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth-container">
    <h1>Cadastro</h1>
    <?php if(isset($erro)) echo "<p class='erro'>$erro</p>"; ?>
    <form method="POST">
        <label>Nome</label>
        <input type="text" name="nome" required>
        <label>E-mail</label>
        <input type="email" name="email" required>
        <label>Senha</label>
        <input type="password" name="senha" required>
        <button type="submit">Cadastrar</button>
    </form>
    <p>Já tem conta? <a href="login.php">Entrar</a></p>
</div>
</body>
</html>
