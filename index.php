<?php
require_once __DIR__ . '/config.php';

// simple router
$page = $_GET['page'] ?? 'home';
switch ($page){
    case 'home': include __DIR__ . '/views/home.php'; break;
    case 'products': include __DIR__ . '/views/products.php'; break;
    case 'product': include __DIR__ . '/views/product.php'; break;
    case 'cart': include __DIR__ . '/views/cart.php'; break;
    case 'checkout': include __DIR__ . '/views/checkout.php'; break;
    case 'orders': include __DIR__ . '/views/orders.php'; break;
    case 'profile': include __DIR__ . '/views/profile.php'; break;
    default: http_response_code(404); echo 'Page not found'; break;
}
