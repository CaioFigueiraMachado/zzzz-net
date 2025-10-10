<?php
require_once 'db.php';

// Lista todos os usuários online, exceto o usuário logado
function listarUsuariosOnline($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT id, nome, foto_perfil 
        FROM users 
        WHERE id != ? 
          AND last_online >= NOW() - INTERVAL 5 MINUTE
    ");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
