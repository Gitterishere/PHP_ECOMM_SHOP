<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>CorePHP Shop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
  <div class="container">
    <a class="navbar-brand" href="index.php">CorePHP Shop</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php?page=products">Products</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php?page=cart">Cart (<?php echo array_sum($_SESSION['cart'] ?? []); ?>)</a></li>
        <?php if (is_logged_in()): ?>
            <li class="nav-item"><a class="nav-link" href="index.php?page=orders">Orders</a></li>
            <li class="nav-item"><a class="nav-link" href="index.php?page=profile">Profile</a></li>
            <?php if (is_admin()): ?>
              <li class="nav-item"><a class="nav-link" href="admin/">Admin</a></li>
            <?php endif; ?>
            <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
        <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="auth.php">Login / Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<div class="container">
