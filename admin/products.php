<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../views/header.php';
if ($_SERVER['REQUEST_METHOD']==='POST'){
    validate_csrf();
    if ($_POST['action']==='create'){
        $name = trim($_POST['name'] ?? ''); $price = floatval($_POST['price'] ?? 0); $desc = trim($_POST['description'] ?? '');
        if (!validate_string($name,2,255) || !validate_price($price)) $err='Invalid input';
        else {
            $imagePath = null;
            if (!empty($_FILES['image']['name'])) {
                $up = $_FILES['image'];
                $ext = pathinfo($up['name'], PATHINFO_EXTENSION);
                $fname = 'uploads/' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
                if (!move_uploaded_file($up['tmp_name'], __DIR__ . '/../' . $fname)) $err='Upload failed';
                else $imagePath = $fname;
            }
            $stmt = $conn->prepare('INSERT INTO products (name,short_description,description,price,image,category_id,status) VALUES (?,?,?,?,?,?,?)');
            $sd=''; $cid = 1; $status = 1;
            $stmt->bind_param('sssdssi',$name,$sd,$desc,$price,$imagePath,$cid,$status);
            $stmt->execute();
        }
    } elseif ($_POST['action']==='delete'){
        $id = (int)$_POST['id']; $stmt = $conn->prepare('DELETE FROM products WHERE id=?'); $stmt->bind_param('i',$id); $stmt->execute();
    }
}

echo '<h2>Products</h2>';
if (isset($err)) echo '<div class="alert alert-danger">'.e($err).'</div>';
?>
<form method="post" enctype="multipart/form-data" class="mb-3">
  <?php echo csrf_input(); ?>
  <input type="text" name="name" placeholder="Name" class="form-control mb-1" required>
  <input type="text" name="price" placeholder="Price" class="form-control mb-1" required>
  <textarea name="description" placeholder="Description" class="form-control mb-1"></textarea>
  <input type="file" name="image" class="form-control mb-1">
  <input type="hidden" name="action" value="create">
  <button class="btn btn-success">Create</button>
</form>

<?php
$res = $conn->query('SELECT * FROM products');
echo '<table class="table"><tr><th>ID</th><th>Name</th><th>Price</th><th>Action</th></tr>';
while($r=$res->fetch_assoc()){
    echo '<tr><td>'.$r['id'].'</td><td>'.e($r['name']).'</td><td>₹'.number_format($r['price'],2).'</td><td><form method="post" style="display:inline">'.csrf_input().'<input type="hidden" name="id" value="'.$r['id'].'"><input type="hidden" name="action" value="delete"><button class="btn btn-sm btn-danger">Delete</button></form></td></tr>';
}
echo '</table>';
require_once __DIR__ . '/../views/footer.php';
