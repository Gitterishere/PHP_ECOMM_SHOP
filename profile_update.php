<?php
require_once __DIR__ . '/config.php';
if (!is_logged_in()) redirect('auth.php');
$uid = (int)$_SESSION['user_id'];
$err=''; $ok='';
if ($_SERVER['REQUEST_METHOD']==='POST'){
    validate_csrf();
    if (isset($_POST['update_profile'])){
        $name = trim($_POST['name']); $email = trim($_POST['email']);
        if (!validate_string($name,2,200) || !validate_email($email)) $err='Invalid input';
        else {
            $stmt = $conn->prepare('UPDATE users SET name=?, email=? WHERE id=?'); $stmt->bind_param('ssi',$name,$email,$uid); $stmt->execute();
            $ok='Profile updated';
        }
    } elseif (isset($_POST['change_password'])){
        $old = $_POST['old_password'] ?? ''; $new = $_POST['new_password'] ?? '';
        $stmt = $conn->prepare('SELECT password FROM users WHERE id=?'); $stmt->bind_param('i',$uid); $stmt->execute(); $h = $stmt->get_result()->fetch_assoc();
        if (!password_verify($old,$h['password'])) $err='Old password incorrect';
        elseif (!validate_string($new,6,200)) $err='New password too short';
        else { $nh = password_hash($new,PASSWORD_DEFAULT); $stmt2=$conn->prepare('UPDATE users SET password=? WHERE id=?'); $stmt2->bind_param('si',$nh,$uid); $stmt2->execute(); $ok='Password updated'; }
    }
}
require __DIR__ . '/views/profile.php';
?>
