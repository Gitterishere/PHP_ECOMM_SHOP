<?php require __DIR__ . '/header.php'; ?>
<div class="row">
  <div class="col-md-6 offset-md-3">
    <h3>Login</h3>
    <?php if($err) echo '<div class="alert alert-danger">'.e($err).'</div>'; ?>
    <form method="post">
      <?php echo csrf_input(); ?>
      <input type="hidden" name="action" value="login">
      <div class="mb-2"><input class="form-control" name="email" placeholder="Email" required></div>
      <div class="mb-2"><input type="password" class="form-control" name="password" placeholder="Password" required></div>
      <button class="btn btn-primary">Login</button>
    </form>

    <hr>
    <h3>Register</h3>
    <form method="post">
      <?php echo csrf_input(); ?>
      <input type="hidden" name="action" value="register">
      <div class="mb-2"><input class="form-control" name="name" placeholder="Full name" required></div>
      <div class="mb-2"><input class="form-control" name="email" placeholder="Email" required></div>
      <div class="mb-2"><input type="password" class="form-control" name="password" placeholder="Password" required></div>
      <button class="btn btn-success">Register</button>
    </form>
  </div>
</div>
<?php require __DIR__ . '/footer.php'; ?>
