<?php
require_once 'auth.php';
require_once 'db.php';
check_login();
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $fotoNome = null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $allow = ['jpg','jpeg','png','webp','gif'];
        if (in_array($ext,$allow)) {
            $fotoNome = uniqid().'.'.$ext;
            move_uploaded_file($_FILES['foto']['tmp_name'], __DIR__.'/../uploads/'.$fotoNome);
        }
    }
    if ($fotoNome) {
        $stmt = $pdo->prepare("UPDATE users SET nome=?, foto=? WHERE id=?");
        $stmt->execute([$nome, $fotoNome, $user_id]);
        $_SESSION['foto'] = $fotoNome;
    } else {
        $stmt = $pdo->prepare("UPDATE users SET nome=? WHERE id=?");
        $stmt->execute([$nome, $user_id]);
    }
    $_SESSION['nome'] = $nome;
    header('Location: ../public/perfil.php');
}
