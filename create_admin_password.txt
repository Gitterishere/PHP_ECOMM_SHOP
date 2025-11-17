After importing DB run this PHP snippet to set admin password to 'admin123':

<?php
require 'config.php';
$hash = password_hash('admin123', PASSWORD_DEFAULT);
$conn->query("UPDATE users SET password='".$conn->real_escape_string($hash)."' WHERE email='admin@example.com'");
?>
