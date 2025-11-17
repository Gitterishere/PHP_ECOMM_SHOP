<?php
// config.php - safe constants, session hardening and DB connection
if (session_status() === PHP_SESSION_NONE){
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => false,     // set true on production with HTTPS
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

// Prevent re-defining constants if config is included twice
if (!defined('DB_HOST')) define('DB_HOST','localhost');
if (!defined('DB_USER')) define('DB_USER','root');
if (!defined('DB_PASS')) define('DB_PASS','');
if (!defined('DB_NAME')) define('DB_NAME','corephp_shop');

// Stripe keys - put your keys here (test keys)
if (!defined('STRIPE_SECRET_KEY')) define('STRIPE_SECRET_KEY','sk_test_...');

if (!defined('STRIPE_PUBLISHABLE_KEY')) define('STRIPE_PUBLISHABLE_KEY','pk_test_...');
// For webhook verification (set from Stripe dashboard)
if (!defined('STRIPE_WEBHOOK_SECRET')) define('STRIPE_WEBHOOK_SECRET','whsec_replace_me');

if (!defined('BASE_URL')) define('BASE_URL', '/corephp_shop'); // adjust if folder different

// Create connection (once)
if (!isset($conn) || !$conn) {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die('DB connect error: ' . $conn->connect_error);
    }
    // set charset
    $conn->set_charset('utf8mb4');
}

// Load helpers (function guards in helpers.php prevent redeclare)
require_once __DIR__ . '/helpers.php';
