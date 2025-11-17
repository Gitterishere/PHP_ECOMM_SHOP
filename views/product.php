<?php
require __DIR__ . '/header.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id=c.id WHERE p.id=? LIMIT 1");
$stmt->bind_param('i', $id); $stmt->execute(); $res = $stmt->get_result();
$p = $res->fetch_assoc();
if (!$p){ echo '<h3>Not found</h3>'; require __DIR__ . '/footer.php'; exit; }
?>
<div class="row">
  <div class="col-md-6"><img src="<?php echo e($p['image']?:'https://via.placeholder.com/600x400'); ?>" class="img-fluid"></div>
  <div class="col-md-6">
    <h2><?php echo e($p['name']); ?></h2>
    <p><?php echo e($p['description']); ?></p>
    <p><strong>₹<?php echo number_format($p['price'],2); ?></strong></p>
    <form method="post" action="cart_action.php">
      <?php echo csrf_input(); ?>
      <input type="hidden" name="action" value="add">
      <input type="hidden" name="product_id" value="<?php echo (int)$p['id']; ?>">
      <div class="mb-2"><label>Quantity</label><input type="number" name="qty" value="1" class="form-control" style="width:100px;"></div>
      <button class="btn btn-success">Add to Cart</button>
    </form>
  </div>
</div>
<?php require __DIR__ . '/footer.php'; ?>
