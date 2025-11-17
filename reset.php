<?php
require_once __DIR__ . '/config.php';
$token = $_GET['token'] ?? '';
$err=''; $ok=false;
if ($_SERVER['REQUEST_METHOD']==='POST'){
    validate_csrf();
    $token = $_POST['token'] ?? '';
    $password = $_POST['password'] ?? '';
    if (!validate_string($password,6,200)) $err='Password too short';
    else {
        $stmt = $conn->prepare('SELECT id,reset_expires FROM users WHERE reset_token=? LIMIT 1'); $stmt->bind_param('s',$token); $stmt->execute(); $res=$stmt->get_result();
        if ($u = $res->fetch_assoc()){
            if (strtotime($u['reset_expires']) < time()) $err='Token expired';
            else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt2 = $conn->prepare('UPDATE users SET password=?, reset_token=NULL, reset_expires=NULL WHERE id=?'); $stmt2->bind_param('si',$hash,$u['id']); $stmt2->execute();
                $ok=true;
            }
        } else $err='Invalid token';
    }
}
require __DIR__ . '/views/reset_view.php';
