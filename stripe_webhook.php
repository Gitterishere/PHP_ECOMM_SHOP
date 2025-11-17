<?php
// stripe_webhook.php - POST-only. set webhook endpoint in Stripe dashboard pointing here
require_once __DIR__ . '/config.php';
$payload = @file_get_contents('php://input');
$sig_header = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';
$secret = STRIPE_WEBHOOK_SECRET;
if (!$secret) { http_response_code(400); echo "No webhook secret"; exit; }

// verify signature using Stripe helper (simple manual verify not provided here)
// For full verification use Stripe SDK or code from Stripe docs
// Simpler approach: verify event by fetching session id (less secure)

http_response_code(200);
