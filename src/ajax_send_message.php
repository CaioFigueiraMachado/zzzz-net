<?php
require_once 'auth.php';
require_once 'messages.php';
check_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $to = $_POST['to_user_id'];
    $conteudo = $_POST['conteudo'];
    enviarMensagem($_SESSION['user_id'], $to, $conteudo);
}
