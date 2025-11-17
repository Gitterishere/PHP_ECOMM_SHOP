<?php require __DIR__ . '/header.php'; ?>
<h2>Your Cart</h2>
<?php
$cart = $_SESSION['cart'] ?? [];
if (!$cart) { echo '<p>Cart is empty</p>'; require __DIR__ . '/footer.php'; exit; }
$ids = implode(',', array_map('intval', array_keys($cart)));
$res = $conn->query("SELECT * FROM products WHERE id IN ({$ids})");
$total = 0;
echo '<table class="table"><thead><tr><th>Product</th><th>Qty</th><th>Subtotal</th></tr></thead><tbody>';
while($p=$res->fetch_assoc()){
    $qty = $cart[$p['id']];
    $sub = $p['price'] * $qty;
    $total += $sub;
    echo "<tr><td>".e($p['name'])."</td><td>{$qty}</td><td>₹".number_format($sub,2)."</td></tr>";
}
echo "<tr><td colspan='2'>Total</td><td>₹".number_format($total,2)."</td></tr></tbody></table>";
?>
<a class="btn btn-primary" href="index.php?page=checkout">Proceed to Checkout</a>
<?php require __DIR__ . '/footer.php'; ?>
