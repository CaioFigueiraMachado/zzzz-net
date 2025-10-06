<?php
require_once 'auth.php';
require_once 'messages.php';
check_login();

$other = intval($_GET['user_id'] ?? 0);
$mensagens = listarMensagens($_SESSION['user_id'], $other);

$out = [];
foreach($mensagens as $m) {
    $out[] = [
        'id' => $m['id'],
        'from_user_id' => intval($m['from_user_id']),
        'to_user_id' => intval($m['to_user_id']),
        'conteudo' => $m['conteudo'],
        'data_envio' => $m['data_envio'],
        'de' => $m['de']
    ];
}

echo json_encode(['me' => $_SESSION['user_id'], 'messages' => $out]);
