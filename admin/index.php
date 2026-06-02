<?php
session_start();
require_once __DIR__ . '/../config/functions.php';
cek_login();

$conn = db_connect();

// Stats
$total_berita = $conn->query("SELECT COUNT(*) FROM berita WHERE status='publish'")->fetch_row()[0];
$total_pengajuan = $conn->query("SELECT COUNT(*) FROM pengajuan")->fetch_row()[0];
$total_pengaduan = $conn->query("SELECT COUNT(*) FROM pengaduan WHERE status='menunggu' OR status='diproses'")->fetch_row()[0];
$total_warga = $conn->query("SELECT COUNT(*) FROM warga")->fetch_row()[0];
$surat_selesai = $conn->query("SELECT COUNT(*) FROM pengajuan WHERE status='selesai'")->fetch_row()[0];
$surat_diproses = $conn->query("SELECT COUNT(*) FROM pengajuan WHERE status='diproses'")->fetch_row()[0];

// Recent
$recent_pengajuan = $conn->query("SELECT * FROM pengajuan ORDER BY created_at DESC LIMIT 5");
$recent_pengaduan = $conn->query("SELECT * FROM pengaduan ORDER BY created_at DESC LIMIT 5");

$title = 'Dashboard';
include __DIR__ . '/partials/header.php';
?>

<div class="page-header">
    <div>
        <h1>Dashboard</h1>
        <div class="breadcrumb-admin">Panel utama <?= tanggal_indonesia(date('Y-m-d')) ?></div>
    </div>
    <div style="font-size:0.88rem;color:var(--color-text-muted);">
        Selamat datang, <strong style="color:var(--color-primary-dark);"><?= $_SESSION['nama_lengkap'] ?></strong>
    </div>
</div>

<div class="stats-row">
    <div class="stat-card-admin">
        <div class="stat-icon-admin" style="background:var(--color-primary-lighter);color:var(--color-primary);"><i data-lucide="newspaper" size="24"></i></div>
        <div>
            <div class="stat-value"><?= $total_berita ?></div>
            <div class="stat-label">Berita Terbit</div>
        </div>
    </div>
    <div class="stat-card-admin">
        <div class="stat-icon-admin" style="background:#E8F0FE;color:var(--color-info);"><i data-lucide="file-text" size="24"></i></div>
        <div>
            <div class="stat-value"><?= $total_pengajuan ?></div>
            <div class="stat-label">Total Pengajuan</div>
        </div>
    </div>
    <div class="stat-card-admin">
        <div class="stat-icon-admin" style="background:#FFF8E1;color:var(--color-warning);"><i data-lucide="message-circle" size="24"></i></div>
        <div>
            <div class="stat-value"><?= $total_pengaduan ?></div>
            <div class="stat-label">Pengaduan Aktif</div>
        </div>
    </div>
    <div class="stat-card-admin">
        <div class="stat-icon-admin" style="background:#E8F5E9;color:#1B5E20;"><i data-lucide="users" size="24"></i></div>
        <div>
            <div class="stat-value"><?= $total_warga ?></div>
            <div class="stat-label">Data Warga</div>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
    <!-- Recent Pengajuan -->
    <div class="table-wrap">
        <div style="padding:16px;border-bottom:1px solid var(--color-border);font-weight:600;font-size:0.9rem;display:flex;justify-content:space-between;">
            <span>Pengajuan Surat Terbaru</span>
            <a href="surat.php" style="color:var(--color-primary);font-size:0.82rem;text-decoration:none;">Lihat semua</a>
        </div>
        <table class="table-admin">
            <thead>
                <tr><th>Tiket</th><th>Nama</th><th>Surat</th><th>Status</th><th>Tanggal</th></tr>
            </thead>
            <tbody>
                <?php if ($recent_pengajuan->num_rows > 0): ?>
                <?php while ($r = $recent_pengajuan->fetch_assoc()): ?>
                <tr>
                    <td style="font-family:monospace;font-size:0.82rem;"><?= $r['id'] ?></td>
                    <td><?= $r['nama_pemohon'] ?></td>
                    <td><?= get_jenis_surat_label($r['jenis_surat']) ?></td>
                    <td><?= get_status_badge($r['status'], 'surat') ?></td>
                    <td><?= tanggal_indonesia($r['tanggal_ajuan']) ?></td>
                </tr>
                <?php endwhile; ?>
                <?php else: ?>
                <tr><td colspan="5" class="empty-state" style="padding:32px;">Belum ada pengajuan</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Recent Pengaduan -->
    <div class="table-wrap">
        <div style="padding:16px;border-bottom:1px solid var(--color-border);font-weight:600;font-size:0.9rem;display:flex;justify-content:space-between;">
            <span>Pengaduan Terbaru</span>
            <a href="pengaduan.php" style="color:var(--color-primary);font-size:0.82rem;text-decoration:none;">Lihat semua</a>
        </div>
        <table class="table-admin">
            <thead>
                <tr><th>Nama</th><th>Kategori</th><th>Status</th><th>Tanggal</th></tr>
            </thead>
            <tbody>
                <?php if ($recent_pengaduan->num_rows > 0): ?>
                <?php while ($r = $recent_pengaduan->fetch_assoc()): ?>
                <tr>
                    <td><?= $r['nama'] ?></td>
                    <td><?= $r['kategori'] ?></td>
                    <td><?= get_status_badge($r['status'], 'pengaduan') ?></td>
                    <td><?= tanggal_indonesia($r['created_at']) ?></td>
                </tr>
                <?php endwhile; ?>
                <?php else: ?>
                <tr><td colspan="4" class="empty-state" style="padding:32px;">Belum ada pengaduan</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div style="margin-top:24px;display:grid;grid-template-columns:1fr 1fr;gap:24px;">
    <!-- Surat Stats -->
    <div class="table-wrap" style="padding:20px;">
        <h3 style="font-size:0.95rem;margin-bottom:16px;color:var(--color-primary-dark);">Status Pengajuan Surat</h3>
        <div style="display:flex;gap:24px;flex-wrap:wrap;">
            <div><span class="badge badge-warning">⏳ Diproses: <?= $surat_diproses ?></span></div>
            <div><span class="badge badge-success">✅ Selesai: <?= $surat_selesai ?></span></div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="table-wrap" style="padding:20px;">
        <h3 style="font-size:0.95rem;margin-bottom:16px;color:var(--color-primary-dark);">Aksi Cepat</h3>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <a href="berita.php?aksi=tambah" class="btn-admin btn-green"><i data-lucide="plus" size="16"></i> Tulis Berita</a>
            <a href="surat.php" class="btn-admin btn-blue"><i data-lucide="file-text" size="16"></i> Kelola Surat</a>
            <a href="pengaduan.php" class="btn-admin btn-amber"><i data-lucide="message-circle" size="16"></i> Pengaduan</a>
        </div>
    </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
