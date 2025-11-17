<?php require 'views/header.php'; ?>
    <h2>Your Orders</h2>
    <?php
    if (!is_logged_in()){ echo '<p>Please login to view orders.</p>'; require 'views/footer.php'; exit;}
    $uid = (int)$_SESSION['user_id'];
    $res = $conn->query("SELECT * FROM orders WHERE user_id={$uid} ORDER BY created_at DESC");
    while($o = $res->fetch_assoc()){
        echo '<div class="card mb-2"><div class="card-body"><h5>Order #'.e($o['id']).' - ₹'.number_format($o['total'],2).'</h5><p>Status: '.e($o['status']).'</p></div></div>';
    }
    require 'views/footer.php';
    ?>