<?php
require_once __DIR__ . '/config/database.php';

$conn = db_connect();
$hash = password_hash('admin123', PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = 'admin'");
$stmt->bind_param('s', $hash);
$stmt->execute();

$stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = 'operator'");
$stmt->bind_param('s', $hash);
$stmt->execute();

$stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = 'kades'");
$stmt->bind_param('s', $hash);
$stmt->execute();

echo "<h3 style='color:green;font-family:sans-serif;'>Password berhasil diperbaiki!</h3>";
echo "<p>Semua user (admin, operator, kades) sekarang pakai password: <strong>admin123</strong></p>";
echo "<p><a href='admin/login.php' style='color:#3B6D11;'>→ Login Sekarang</a></p>";
