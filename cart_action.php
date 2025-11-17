<?php
require_once __DIR__ . '/config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') validate_csrf();
$action = $_POST['action'] ?? '';
if ($action === 'add') {
    $pid = (int)($_POST['product_id'] ?? 0);
    $qty = max(1,(int)($_POST['qty'] ?? 1));
    if ($pid <= 0) redirect('index.php');
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    if (!isset($_SESSION['cart'][$pid])) $_SESSION['cart'][$pid] = 0;
    $_SESSION['cart'][$pid] += $qty;
    redirect('index.php?page=cart');
} elseif ($action === 'update') {
    // optionally implement update
    redirect('index.php?page=cart');
} elseif ($action === 'clear') {
    unset($_SESSION['cart']);
    redirect('index.php');
} else redirect('index.php');
