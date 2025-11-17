<?php
require_once __DIR__ . '/config.php';
$sent=false; $err='';
if ($_SERVER['REQUEST_METHOD']==='POST'){
    validate_csrf();
    $email = trim($_POST['email'] ?? '');
    if (!validate_email($email)) $err='Enter valid email';
    else {
        $stmt = $conn->prepare('SELECT id FROM users WHERE email=? LIMIT 1'); $stmt->bind_param('s',$email); $stmt->execute(); $res=$stmt->get_result();
        if ($u=$res->fetch_assoc()){
            $token = bin2hex(random_bytes(24));
            $expires = date('Y-m-d H:i:s', time()+3600);
            $stmt2 = $conn->prepare('UPDATE users SET reset_token=?, reset_expires=? WHERE id=?'); $stmt2->bind_param('ssi',$token,$expires,$u['id']); $stmt2->execute();
            // TODO: send email with reset link - for dev print link:
            $link = (isset($_SERVER['HTTPS'])?'https':'http').'://'.$_SERVER['HTTP_HOST'].dirname($_SERVER['REQUEST_URI']).'/reset.php?token='.$token;
            $sent = $link;
        } else $err='No account with that email';
    }
}
require __DIR__ . '/views/reset_view.php';
