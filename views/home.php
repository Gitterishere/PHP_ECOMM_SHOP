<?php require __DIR__ . '/header.php'; ?>
<div class="row">
  <div class="col-md-8">
    <h1>Welcome</h1>
    <p>PHP E-Commerce</p>
  </div>
  <div class="col-md-4">
    <h4>Featured</h4>
    <?php
    $res = $conn->query('SELECT * FROM products WHERE status=1 ORDER BY created_at DESC LIMIT 4');
    while($p = $res->fetch_assoc()){
      echo '<div class="card mb-2"><div class="card-body"><h5>'.e($p['name']).'</h5><p>'.e($p['short_description']).'</p><a href="index.php?page=product&id='.$p['id'].'" class="btn btn-sm btn-primary">View</a></div></div>';
    }
    ?>
  </div>
</div>
<?php require __DIR__ . '/footer.php'; ?>
