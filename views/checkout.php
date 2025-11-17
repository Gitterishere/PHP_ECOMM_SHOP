<?php require __DIR__ . '/header.php';
if (!is_logged_in()) {
    echo '<p>Please <a href="auth.php">login</a> to checkout</p>';
    require __DIR__ . '/footer.php';
    exit;
}
$cart = $_SESSION['cart'] ?? [];
if (!$cart) {
    echo '<p>Cart empty</p>';
    require __DIR__ . '/footer.php';
    exit;
}
$ids = implode(',', array_map('intval', array_keys($cart)));
$res = $conn->query("SELECT * FROM products WHERE id IN ({$ids})");
$total = 0;
while ($p = $res->fetch_assoc()) {
    $total += $p['price'] * $cart[$p['id']];
}
?>
<h2>Checkout</h2>
<p>Total: ₹<?php echo number_format($total, 2); ?></p>
<form method="post" action="stripe_checkout.php">
    <?php echo csrf_input(); ?>
    <input type="hidden" name="amount" value="<?php echo $total; ?>">
    <button class="btn btn-success">Pay with Stripe</button>
</form>
<?php require __DIR__ . '/footer.php'; ?>