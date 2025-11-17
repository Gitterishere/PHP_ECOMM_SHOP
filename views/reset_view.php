<?php require __DIR__ . '/header.php'; ?>
<div class="row"><div class="col-md-6 offset-md-3">
  <h3>Reset Password</h3>
  <?php if($err) echo '<div class="alert alert-danger">'.e($err).'</div>'; ?>
  <?php if($ok) echo '<div class="alert alert-success">Password updated. <a href="auth.php">Login</a></div>'; else: ?>
  <form method="post">
    <?php echo csrf_input(); ?>
    <input type="hidden" name="token" value="<?php echo e($token); ?>">
    <div class="mb-2"><input class="form-control" type="password" name="password" placeholder="New password" required></div>
    <button class="btn btn-primary">Reset</button>
  </form>
  <?php endif; ?>
</div></div>
<?php require __DIR__ . '/footer.php'; ?>
