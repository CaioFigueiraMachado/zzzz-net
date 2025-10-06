<?php
require_once 'auth.php';
require_once 'likes.php';
check_login();

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $post_id = $_POST['post_id'];
    curtirPost($post_id, $_SESSION['user_id']);
}
