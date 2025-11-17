<?php require_once __DIR__ . '/../config.php'; require_once __DIR__ . '/../views/header.php';
$pcount = $conn->query('SELECT COUNT(*) c FROM products')->fetch_assoc()['c'];
$ucount = $conn->query('SELECT COUNT(*) c FROM users')->fetch_assoc()['c'];
echo "<h2>Admin Dashboard</h2><div class='row'><div class='col'>Products: $pcount</div><div class='col'>Users: $ucount</div></div>";
echo '<p><a class="btn btn-sm btn-primary" href="products.php">Manage Products</a> <a class="btn btn-sm btn-secondary" href="categories.php">Categories</a> <a class="btn btn-sm btn-info" href="orders.php">Orders</a></p>';
require_once __DIR__ . '/../views/footer.php';
