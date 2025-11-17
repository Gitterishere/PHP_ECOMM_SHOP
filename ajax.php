<?php
require_once __DIR__ . '/config.php';
header('Content-Type: application/json; charset=utf-8');
$action = $_GET['action'] ?? '';
if ($action === 'products') {
    $res = $conn->query('SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id=c.id WHERE p.status=1');
    $out = []; while($r=$res->fetch_assoc()) $out[]=$r;
    echo json_encode(['success'=>true,'products'=>$out]); exit;
}
if ($action === 'product' && isset($_GET['id'])) {
    $id = (int)$_GET['id']; $stmt = $conn->prepare('SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id=c.id WHERE p.id=?'); $stmt->bind_param('i',$id); $stmt->execute(); $row = $stmt->get_result()->fetch_assoc();
    echo json_encode(['success'=>true,'product'=>$row]); exit;
}
echo json_encode(['success'=>false,'message'=>'invalid action']);
