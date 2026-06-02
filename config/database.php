<?php
// ============================================================
// KONFIGURASI DATABASE — Desa Plaosan
// ============================================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'desa_plaosan');

function db_connect() {
    static $conn = null;
    if ($conn === null) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($conn->connect_error) {
            die('<div style="color:#A32D2D;padding:20px;font-family:sans-serif;">
                <h3>Koneksi Database Gagal</h3>
                <p>Error: ' . $conn->connect_error . '</p>
                <p>Pastikan MySQL sudah berjalan dan database <strong>' . DB_NAME . '</strong> sudah dibuat.</p>
                <p>Import file <code>database/desa_plaosan.sql</code> ke phpMyAdmin.</p>
            </div>');
        }
        $conn->set_charset('utf8mb4');
    }
    return $conn;
}
