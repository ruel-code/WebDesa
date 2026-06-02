<?php
require_once __DIR__ . '/config/database.php';

$conn = db_connect();
$hash = password_hash('admin123', PASSWORD_DEFAULT);
$conn->query("UPDATE users SET password = '$hash' WHERE username = 'admin'");
$conn->query("UPDATE users SET password = '$hash' WHERE username = 'operator'");
$conn->query("UPDATE users SET password = '$hash' WHERE username = 'kades'");

echo "<h3 style='color:green;font-family:sans-serif;'>Password berhasil diperbaiki!</h3>";
echo "<p>Semua user pakai password: <strong>admin123</strong></p>";
echo "<p><a href='admin/login.php' style='color:#3B6D11;'>→ Login Sekarang</a></p>";
