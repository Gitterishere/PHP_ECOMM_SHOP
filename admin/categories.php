<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../views/header.php';
if ($_SERVER['REQUEST_METHOD']==='POST' && $_POST['name']){
    validate_csrf();
    $name = trim($_POST['name']);
    if (validate_string($name,1,150)){
        $stmt = $conn->prepare('INSERT INTO categories (name) VALUES (?)'); $stmt->bind_param('s',$name); $stmt->execute();
    }
}
$res = $conn->query('SELECT * FROM categories');
echo '<h2>Categories</h2><form method="post">'.csrf_input().'<input name="name" class="form-control mb-2" placeholder="Category name"><button class="btn btn-primary">Add</button></form>';
echo '<ul class="list-group">';
while($r=$res->fetch_assoc()) echo '<li class="list-group-item">'.e($r['name']).'</li>';
echo '</ul>';
require_once __DIR__ . '/../views/footer.php';
