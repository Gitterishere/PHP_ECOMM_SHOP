<?php require __DIR__ . '/header.php';
if (!is_logged_in()) {
    echo '<p>Please login first</p>';
    require __DIR__ . '/footer.php';
    exit;
}
$uid = (int)$_SESSION['user_id'];
$stmt = $conn->prepare('SELECT id,name,email,role,created_at FROM users WHERE id=?');
$stmt->bind_param('i', $uid);
$stmt->execute();
$u = $stmt->get_result()->fetch_assoc();
?>
<h2>Profile</h2>
<p>Name: <?php echo e($u['name']); ?></p>
<p>Email: <?php echo e($u['email']); ?></p>
<p>Member since: <?php echo e($u['created_at']); ?></p>
<p><a href="profile_update.php" class="btn btn-sm btn-primary">Edit</a></p>
<?php require __DIR__ . '/footer.php'; ?>