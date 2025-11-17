<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../views/header.php';
$res = $conn->query('SELECT o.*, u.email FROM orders o LEFT JOIN users u ON o.user_id=u.id ORDER BY o.created_at DESC');
echo '<h2>Orders</h2><table class="table"><tr><th>ID</th><th>User</th><th>Total</th><th>Status</th><th>Created</th></tr>';
while($r=$res->fetch_assoc()) echo '<tr><td>'.$r['id'].'</td><td>'.e($r['email']).'</td><td>₹'.number_format($r['total'],2).'</td><td>'.e($r['status']).'</td><td>'.e($r['created_at']).'</td></tr>';
echo '</table>';
require_once __DIR__ . '/../views/footer.php';
