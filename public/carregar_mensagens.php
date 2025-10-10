<?php
require_once __DIR__.'/../src/db.php';
session_start();
$from = $_SESSION['user_id'];
$to = $_GET['to'];

$stmt = $pdo->prepare("
    SELECT m.*, u.nome AS nome_remetente
    FROM mensagens m
    JOIN users u ON m.remetente_id = u.id
    WHERE (remetente_id = ? AND destinatario_id = ?)
       OR (remetente_id = ? AND destinatario_id = ?)
    ORDER BY m.created_at ASC
");
$stmt->execute([$from, $to, $to, $from]);
$msgs = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach($msgs as $m){
    echo '<div class="mensagem"><span class="nome">'.htmlspecialchars($m['nome_remetente']).'</span>: '.htmlspecialchars($m['conteudo']).' <span class="hora">'.date('H:i', strtotime($m['created_at'])).'</span></div>';
}
?>