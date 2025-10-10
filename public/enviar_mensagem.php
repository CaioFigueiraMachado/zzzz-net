<?php
require_once __DIR__.'/../src/db.php';
session_start();
$from = $_SESSION['user_id'];
$to = $_POST['to'];
$msg = $_POST['msg'];

$stmt = $pdo->prepare("INSERT INTO mensagens (remetente_id, destinatario_id, conteudo, created_at) VALUES (?, ?, ?, NOW())");
$stmt->execute([$from, $to, $msg]);
echo "OK";
?>