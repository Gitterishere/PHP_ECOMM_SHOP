<?php
require_once __DIR__ . '/config.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validate_csrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'register') {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $pass = $_POST['password'] ?? '';
        if (!validate_string($name,2,200) || !validate_email($email) || !validate_string($pass,6,200)) {
            $err = 'Invalid input';
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = $conn->prepare('INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)');
            $role = 'customer';
            $stmt->bind_param('ssss',$name,$email,$hash,$role);
            if ($stmt->execute()) {
                $_SESSION['user_id'] = $stmt->insert_id;
                $_SESSION['is_admin'] = false;
                harden_session();
                redirect('index.php');
            } else { $err = 'Registration failed (email maybe exists)'; }
        }
    } elseif ($action === 'login') {
        $email = trim($_POST['email'] ?? '');
        $pass = $_POST['password'] ?? '';
        if (!validate_email($email) || !validate_string($pass,1,200)) $err = 'Invalid credentials';
        else {
            $stmt = $conn->prepare('SELECT id,password,role,name FROM users WHERE email=? LIMIT 1');
            $stmt->bind_param('s',$email); $stmt->execute(); $res = $stmt->get_result();
            if ($u = $res->fetch_assoc()){
                if (password_verify($pass,$u['password'])) {
                    $_SESSION['user_id'] = $u['id'];
                    $_SESSION['is_admin'] = ($u['role']==='admin');
                    $_SESSION['user_name'] = $u['name'];
                    harden_session();
                    redirect('index.php');
                } else { $err='Invalid credentials'; }
            } else $err='Invalid credentials';
        }
    }
}
include __DIR__ . '/views/login_view.php';
