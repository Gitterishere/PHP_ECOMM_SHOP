<?php
require_once __DIR__ . '/config.php';
if (!is_logged_in()) redirect('index.php');
$uid = (int)$_SESSION['user_id'];
$cart = $_SESSION['cart'] ?? [];
if (!$cart) redirect('index.php');
$ids = implode(',', array_map('intval', array_keys($cart)));
$res = $conn->query("SELECT * FROM products WHERE id IN ({$ids})");
$total = 0; $products = [];
while($p=$res->fetch_assoc()){
    $qty = $cart[$p['id']];
    $products[$p['id']] = ['price'=>(float)$p['price'],'qty'=>$qty];
    $total += $p['price'] * $qty;
}
$stmt = $conn->prepare('INSERT INTO orders (user_id,total,status,created_at) VALUES (?,?,?,NOW())');
$status = 'paid';
$stmt->bind_param('ids', $uid, $total, $status);
$stmt->execute();
$order_id = $stmt->insert_id;
$stmt2 = $conn->prepare('INSERT INTO order_items (order_id,product_id,quantity,price) VALUES (?,?,?,?)');
foreach($products as $pid=>$info){
    $price = $info['price']; $qty = $info['qty'];
    $stmt2->bind_param('iiid', $order_id, $pid, $qty, $price);
    $stmt2->execute();
}
unset($_SESSION['cart']);
echo '<h3>Payment complete. Order #'.e($order_id).'</h3><p><a href="index.php?page=orders">View Orders</a></p>';
