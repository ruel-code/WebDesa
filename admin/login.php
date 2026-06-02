<?php
session_start();
require_once __DIR__ . '/../config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username && $password) {
        $conn = db_connect();
        $stmt = $conn->prepare("SELECT id, username, password, nama_lengkap, jabatan, foto, role, active FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            if (!$row['active']) {
                $error = 'Akun Anda telah dinonaktifkan. Hubungi administrator.';
            } elseif (password_verify($password, $row['password'])) {
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
                $_SESSION['jabatan'] = $row['jabatan'];
                $_SESSION['foto'] = $row['foto'];
                $_SESSION['role'] = $row['role'];

                $upd = $conn->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
                $upd->bind_param('i', $row['id']);
                $upd->execute();

                redirect('index.php');
            } else {
                $error = 'Password salah.';
            }
        } else {
            $error = 'Username tidak ditemukan.';
        }
    } else {
        $error = 'Username dan password wajib diisi.';
    }
}

function redirect($url) {
    header('Location: ' . $url);
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Admin Desa Plaosan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest" defer></script>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        body { background: var(--color-bg-secondary); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; font-family: 'Plus Jakarta Sans', sans-serif; }
        .login-card { background: #fff; border-radius: var(--radius-xl); border: 1px solid var(--color-border); padding: 48px 40px; max-width: 420px; width: 100%; box-shadow: 0 4px 24px rgba(0,0,0,0.06); }
        .login-logo { width: 56px; height: 56px; background: var(--color-primary-lighter); border-radius: var(--radius-lg); display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; color: var(--color-primary); }
        .login-title { text-align: center; font-size: 1.25rem; font-weight: 600; color: var(--color-primary-dark); margin-bottom: 4px; }
        .login-sub { text-align: center; font-size: 0.85rem; color: var(--color-text-muted); margin-bottom: 32px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 500; font-size: 0.88rem; margin-bottom: 6px; color: var(--color-text-primary); }
        .form-group input { width: 100%; padding: 12px 16px; border: 1px solid #D1D5DB; border-radius: var(--radius-md); font-family: inherit; font-size: 0.9rem; outline: none; transition: border-color var(--transition-fast), box-shadow var(--transition-fast); }
        .form-group input:focus { border-color: var(--color-primary); box-shadow: 0 0 0 3px rgba(59,109,17,0.12); }
        .btn-login { width: 100%; padding: 14px; background: var(--color-primary); color: #fff; border: none; border-radius: var(--radius-lg); font-family: inherit; font-size: 1rem; font-weight: 500; cursor: pointer; transition: background var(--transition-fast), transform var(--transition-fast); display: flex; align-items: center; justify-content: center; gap: 8px; }
        .btn-login:hover { background: var(--color-primary-dark); transform: scale(1.01); }
        .alert-error { background: #FDE8E8; color: var(--color-danger); border: 1px solid #F8B4B4; padding: 12px 16px; border-radius: var(--radius-md); font-size: 0.88rem; margin-bottom: 20px; display: flex; align-items: center; gap: 8px; }
        .login-footer { text-align: center; margin-top: 24px; font-size: 0.82rem; color: var(--color-text-muted); }
        .input-icon-wrap { position: relative; }
        .input-icon-wrap input { padding-right: 44px; }
        .toggle-pass { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: var(--color-text-muted); padding: 4px; }
        @media (max-width: 480px) { .login-card { padding: 32px 24px; } }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-logo"><i data-lucide="shield" size="28"></i></div>
        <div class="login-title">Panel Admin</div>
        <div class="login-sub">Pemerintah Desa Plaosan</div>

        <?php if ($error): ?>
        <div class="alert-error"><i data-lucide="alert-triangle" size="16"></i> <?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Masukkan username" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-icon-wrap">
                    <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                    <button type="button" class="toggle-pass" onclick="togglePassword()" aria-label="Tampilkan password">
                        <i data-lucide="eye" size="18" id="eyeIcon"></i>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn-login"><i data-lucide="log-in" size="18"></i> Masuk</button>
        </form>

        <div class="login-footer">
            <a href="../index.html" style="color: var(--color-primary); text-decoration: none;">← Kembali ke website</a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof lucide !== 'undefined') lucide.createIcons();
        });
        function togglePassword() {
            var p = document.getElementById('password');
            var e = document.getElementById('eyeIcon');
            if (p.type === 'password') {
                p.type = 'text';
                e.setAttribute('data-lucide', 'eye-off');
            } else {
                p.type = 'password';
                e.setAttribute('data-lucide', 'eye');
            }
            if (typeof lucide !== 'undefined') lucide.createIcons();
        }
    </script>
</body>
</html>
