<?php
require_once 'db.php';
require_once 'auth.php';
check_login();

$user_id = $_SESSION['user_id'];
$action = $_GET['action'] ?? $_POST['action'] ?? '';

header('Content-Type: application/json');

if ($action === 'load') {
    $to_user_id = $_GET['to_user_id'] ?? null;
    if (!$to_user_id) exit(json_encode([]));

    $stmt = $pdo->prepare("
        SELECT m.*, u.nome 
        FROM mensagens m
        JOIN users u ON m.from_user_id = u.id
        WHERE (m.from_user_id = ? AND m.to_user_id = ?)
           OR (m.from_user_id = ? AND m.to_user_id = ?)
        ORDER BY m.created_at ASC
    ");
    $stmt->execute([$user_id, $to_user_id, $to_user_id, $user_id]);
    $msgs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $result = [];
    foreach ($msgs as $m) {
        $result[] = [
            'id' => $m['id'],
            'nome' => htmlspecialchars($m['nome'], ENT_QUOTES),
            'conteudo' => htmlspecialchars($m['conteudo'], ENT_QUOTES),
            'hora' => date('H:i', strtotime($m['created_at']))
        ];
    }
    echo json_encode($result);
    exit;
}

if ($action === 'send') {
    $to_user_id = $_POST['to_user_id'] ?? null;
    $conteudo = trim($_POST['mensagem'] ?? '');

    if (!$to_user_id || !$conteudo) {
        echo json_encode(['success' => false]);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO mensagens (from_user_id, to_user_id, conteudo) VALUES (?,?,?)");
    if ($stmt->execute([$user_id, $to_user_id, $conteudo])) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }
    exit;
}

// Retorno padrão
echo json_encode([]);