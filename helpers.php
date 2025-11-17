<?php
// helpers.php - functions (wrap with guards to allow multiple require_once)
if (session_status() === PHP_SESSION_NONE) session_start();

if (!function_exists('e')) {
    function e($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
}

if (!function_exists('is_logged_in')) {
    function is_logged_in(){ return isset($_SESSION['user_id']); }
}
if (!function_exists('is_admin')) {
    function is_admin(){ return isset($_SESSION['is_admin']) && $_SESSION['is_admin']; }
}
if (!function_exists('redirect')) {
    function redirect($url){ header('Location: '.$url); exit; }
}
if (!function_exists('harden_session')) {
    function harden_session(){
        if (session_status() === PHP_SESSION_ACTIVE){
            session_regenerate_id(true);
            ini_set('session.cookie_httponly', 1);
            ini_set('session.use_strict_mode', 1);
        }
    }
}

// CSRF token
if (!function_exists('csrf_token')) {
    function csrf_token(){
        if (empty($_SESSION['_csrf_token'])) $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        return $_SESSION['_csrf_token'];
    }
}
if (!function_exists('csrf_input')) {
    function csrf_input(){ $t = csrf_token(); return '<input type="hidden" name="_csrf_token" value="'.e($t).'">'; }
}
if (!function_exists('validate_csrf')) {
    function validate_csrf(){
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $sent = $_POST['_csrf_token'] ?? '';
            $stored = $_SESSION['_csrf_token'] ?? '';
            if (!hash_equals($stored, $sent)) { http_response_code(400); die('Invalid CSRF token'); }
            unset($_SESSION['_csrf_token']); return true;
        }
        return false;
    }
}

// Validation helpers
if (!function_exists('validate_email')) {
    function validate_email($s){ return filter_var($s, FILTER_VALIDATE_EMAIL); }
}
if (!function_exists('validate_string')) {
    function validate_string($s,$min=1,$max=1000){ $len=mb_strlen(trim($s)); return ($len>=$min && $len<=$max); }
}
if (!function_exists('validate_price')) {
    function validate_price($v){ return is_numeric($v) && $v >= 0; }
}
if (!function_exists('validate_positive_int')) {
    function validate_positive_int($v){ return filter_var($v,FILTER_VALIDATE_INT) !== false && (int)$v > 0; }
}

// Prepared-statement helper
if (!function_exists('pQuery')) {
    function pQuery($conn, $sql, $types='', $params=[]){
        $stmt = $conn->prepare($sql);
        if (!$stmt) return false;
        if ($types !== '') $stmt->bind_param($types, ...$params);
        $stmt->execute();
        return $stmt;
    }
}
