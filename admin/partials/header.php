<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Dashboard' ?> — Admin Desa Plaosan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest" defer></script>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="assets/admin.css">
</head>
<body>

<div id="app">
    <!-- ===== SIDEBAR ===== -->
    <aside id="sidebar" class="sidebar">
        <div class="sidebar-brand">
            <div class="sidebar-logo">
                <i data-lucide="mountain" size="20"></i>
                <i data-lucide="tree-pine" size="16" class="logo-tree"></i>
            </div>
            <div>
                <div class="sidebar-title">Desa Plaosan</div>
                <div class="sidebar-sub">Panel Admin</div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <a href="index.php" class="sidebar-link <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>">
                <i data-lucide="layout-dashboard" size="18"></i> Dashboard
            </a>
            <div class="sidebar-label">Konten</div>
            <a href="berita.php" class="sidebar-link <?= strpos($_SERVER['PHP_SELF'], 'berita') !== false ? 'active' : '' ?>">
                <i data-lucide="newspaper" size="18"></i> Berita
            </a>
            <a href="galeri.php" class="sidebar-link <?= strpos($_SERVER['PHP_SELF'], 'galeri') !== false ? 'active' : '' ?>">
                <i data-lucide="images" size="18"></i> Galeri
            </a>
            <div class="sidebar-label">Layanan</div>
            <a href="surat.php" class="sidebar-link <?= strpos($_SERVER['PHP_SELF'], 'surat') !== false ? 'active' : '' ?>">
                <i data-lucide="file-text" size="18"></i> Pengajuan Surat
            </a>
            <a href="pengaduan.php" class="sidebar-link <?= strpos($_SERVER['PHP_SELF'], 'pengaduan') !== false ? 'active' : '' ?>">
                <i data-lucide="message-circle" size="18"></i> Pengaduan
            </a>
            <div class="sidebar-label">Master</div>
            <a href="warga.php" class="sidebar-link <?= strpos($_SERVER['PHP_SELF'], 'warga') !== false ? 'active' : '' ?>">
                <i data-lucide="users" size="18"></i> Data Warga
            </a>
            <a href="users.php" class="sidebar-link <?= strpos($_SERVER['PHP_SELF'], 'users') !== false ? 'active' : '' ?>">
                <i data-lucide="shield" size="18"></i> Pengguna
            </a>
        </nav>
    </aside>
    <div id="sidebarOverlay" class="sidebar-overlay"></div>

    <!-- ===== MAIN CONTENT ===== -->
    <main class="main-content">
        <!-- Top Bar -->
        <header class="topbar">
            <button id="sidebarToggle" class="topbar-btn" aria-label="Toggle sidebar">
                <i data-lucide="menu" size="20"></i>
            </button>
            <div class="topbar-right">
                <div class="topbar-user">
                    <div class="topbar-avatar"><?= strtoupper(substr($_SESSION['nama_lengkap'] ?? 'A', 0, 1)) ?></div>
                    <div class="topbar-user-info">
                        <div class="topbar-name"><?= $_SESSION['nama_lengkap'] ?? 'Admin' ?></div>
                        <div class="topbar-role"><?= ucfirst($_SESSION['role'] ?? '') ?></div>
                    </div>
                </div>
                <a href="logout.php" class="topbar-btn" title="Logout">
                    <i data-lucide="log-out" size="18"></i>
                </a>
            </div>
        </header>

        <!-- Page Content -->
        <div class="page-content">
