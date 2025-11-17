<?php
require_once __DIR__ . '/config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php');
validate_csrf();
$amount = floatval($_POST['amount'] ?? 0);
if ($amount <= 0) die('Invalid amount');
$amount_cents = round($amount * 100);
$success_url = (isset($_SERVER['HTTPS'])?'https':'http').'://'.$_SERVER['HTTP_HOST'].dirname($_SERVER['REQUEST_URI']).'/stripe_success.php';
$cancel_url = (isset($_SERVER['HTTPS'])?'https':'http').'://'.$_SERVER['HTTP_HOST'].dirname($_SERVER['REQUEST_URI']).'/index.php?page=checkout';

$data = http_build_query([
  'payment_method_types[]' => 'card',
  'line_items[0][price_data][currency]' => 'inr',
  'line_items[0][price_data][product_data][name]' => 'Order payment',
  'line_items[0][price_data][unit_amount]' => $amount_cents,
  'line_items[0][quantity]' => 1,
  'mode' => 'payment',
  'success_url' => $success_url,
  'cancel_url' => $cancel_url
]);

$ch = curl_init('https://api.stripe.com/v1/checkout/sessions');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_USERPWD, STRIPE_SECRET_KEY . ':');
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
$resp = curl_exec($ch);
curl_close($ch);
$json = json_decode($resp, true);
if (isset($json['url'])) { header('Location: '.$json['url']); exit; }
echo '<pre>Stripe error:'; print_r($json); echo '</pre>';
