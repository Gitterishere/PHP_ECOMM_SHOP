<?php require __DIR__ . '/header.php'; ?>
<h2>Products</h2>
<div class="row">
<?php
$res = $conn->query('SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id=c.id WHERE p.status=1');
while($p = $res->fetch_assoc()){
  echo '<div class="col-md-4"><div class="card mb-3"><img src="'.e($p['image']?:'https://via.placeholder.com/600x400').'" class="card-img-top"><div class="card-body"><h5>'.e($p['name']).'</h5><p>'.e($p['short_description']).'</p><p><strong>₹'.number_format($p['price'],2).'</strong></p><a href="index.php?page=product&id='.$p['id'].'" class="btn btn-sm btn-primary">View</a></div></div></div>';
}
?>
</div>
<?php require __DIR__ . '/footer.php'; ?>
