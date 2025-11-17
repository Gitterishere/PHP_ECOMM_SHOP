<?php
require_once __DIR__ . '/../config.php';
if (!is_logged_in() || !is_admin()){
    // admin login form
    $err='';
    if ($_SERVER['REQUEST_METHOD']==='POST'){
        validate_csrf();
        $email = $_POST['email'] ?? ''; $pass = $_POST['password'] ?? '';
        $stmt = $conn->prepare('SELECT id,password,role FROM users WHERE email=? LIMIT 1'); $stmt->bind_param('s',$email); $stmt->execute();
        if ($u = $stmt->get_result()->fetch_assoc()){
            if ($u['role'] === 'admin' && password_verify($pass,$u['password'])){
                $_SESSION['user_id'] = $u['id']; $_SESSION['is_admin']=true; harden_session(); header('Location: index.php'); exit;
            } else $err='Invalid credentials';
        } else $err='Invalid credentials';
    }
    ?>
    <!doctype html><html><head><title>Admin Login</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head><body><div class="container mt-5"><h3>Admin Login</h3><?php if($err) echo '<div class="alert alert-danger">'.e($err).'</div>'; ?><form method="post"><?php echo csrf_input(); ?><input class="form-control mb-2" name="email" placeholder="Email"><input class="form-control mb-2" type="password" name="password" placeholder="Password"><button class="btn btn-primary">Login</button></form></div></body></html>
    <?php exit;
}
include __DIR__ . '/dashboard.php';
