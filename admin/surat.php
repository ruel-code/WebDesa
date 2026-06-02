<?php
session_start();
require_once __DIR__ . '/../config/functions.php';
cek_login();

$conn = db_connect();
$aksi = $_GET['aksi'] ?? 'list';
$id = $_GET['id'] ?? '';

// ===== DETAIL =====
if ($aksi === 'detail' && $id) {
    $q = $conn->query("SELECT * FROM pengajuan WHERE id = '$id'");
    if (!$q || !$q->num_rows) { redirect('surat.php'); }
    $data = $q->fetch_assoc();

    $title = 'Detail Pengajuan - ' . $data['id'];
    include __DIR__ . '/partials/header.php';
?>
<div class="page-header">
    <div>
        <h1>Detail Pengajuan</h1>
        <div class="breadcrumb-admin"><a href="surat.php">Pengajuan Surat</a> / <?= $data['id'] ?></div>
    </div>
    <a href="surat.php" class="btn-admin btn-outline"><i data-lucide="arrow-left" size="16"></i> Kembali</a>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:24px;">
    <div class="table-wrap" style="padding:24px;">
        <h3 style="font-size:1rem;margin-bottom:20px;color:var(--color-primary-dark);">Data Pemohon</h3>
        <table style="width:100%;font-size:0.9rem;">
            <tr><td style="padding:8px 16px 8px 0;color:var(--color-text-muted);width:140px;">Nomor Tiket</td><td style="font-weight:600;font-family:monospace;"><?= $data['id'] ?></td></tr>
            <tr><td style="padding:8px 16px 8px 0;color:var(--color-text-muted);">Jenis Surat</td><td><?= get_jenis_surat_label($data['jenis_surat']) ?></td></tr>
            <tr><td style="padding:8px 16px 8px 0;color:var(--color-text-muted);">Nama Lengkap</td><td><?= $data['nama_pemohon'] ?></td></tr>
            <tr><td style="padding:8px 16px 8px 0;color:var(--color-text-muted);">NIK</td><td><?= $data['nik'] ?></td></tr>
            <tr><td style="padding:8px 16px 8px 0;color:var(--color-text-muted);">Tempat/Tgl Lahir</td><td><?= $data['tempat_lahir'] ? $data['tempat_lahir'] . ', ' . tanggal_indonesia($data['tanggal_lahir']) : '-' ?></td></tr>
            <tr><td style="padding:8px 16px 8px 0;color:var(--color-text-muted);">Jenis Kelamin</td><td><?= $data['jenis_kelamin'] ?? '-' ?></td></tr>
            <tr><td style="padding:8px 16px 8px 0;color:var(--color-text-muted);">No. WhatsApp</td><td><?= $data['no_wa'] ?></td></tr>
            <tr><td style="padding:8px 16px 8px 0;color:var(--color-text-muted);">Alamat</td><td><?= $data['alamat'] ?>, Dusun <?= $data['dusun'] ?></td></tr>
            <tr><td style="padding:8px 16px 8px 0;color:var(--color-text-muted);">Keperluan</td><td><?= $data['keperluan'] ?></td></tr>
            <?php if ($data['lama_tinggal']): ?><tr><td style="padding:8px 16px 8px 0;color:var(--color-text-muted);">Lama Tinggal</td><td><?= $data['lama_tinggal'] ?></td></tr><?php endif; ?>
            <?php if ($data['penghasilan']): ?><tr><td style="padding:8px 16px 8px 0;color:var(--color-text-muted);">Penghasilan</td><td><?= format_rupiah($data['penghasilan']) ?></td></tr><?php endif; ?>
            <?php if ($data['jumlah_tanggungan']): ?><tr><td style="padding:8px 16px 8px 0;color:var(--color-text-muted);">Jml Tanggungan</td><td><?= $data['jumlah_tanggungan'] ?></td></tr><?php endif; ?>
            <?php if ($data['calon_pasangan']): ?><tr><td style="padding:8px 16px 8px 0;color:var(--color-text-muted);">Calon Pasangan</td><td><?= $data['calon_pasangan'] ?></td></tr><?php endif; ?>
            <?php if ($data['nama_almarhum']): ?><tr><td style="padding:8px 16px 8px 0;color:var(--color-text-muted);">Nama Almarhum</td><td><?= $data['nama_almarhum'] ?></td></tr><?php endif; ?>
            <?php if ($data['tanggal_meninggal']): ?><tr><td style="padding:8px 16px 8px 0;color:var(--color-text-muted);">Tgl Meninggal</td><td><?= tanggal_indonesia($data['tanggal_meninggal']) ?></td></tr><?php endif; ?>
            <tr><td style="padding:8px 16px 8px 0;color:var(--color-text-muted);">Status</td><td><?= get_status_badge($data['status'], 'surat') ?></td></tr>
            <tr><td style="padding:8px 16px 8px 0;color:var(--color-text-muted);">Tanggal Ajuan</td><td><?= tanggal_indonesia($data['tanggal_ajuan']) ?></td></tr>
            <?php if ($data['tanggal_selesai']): ?><tr><td style="padding:8px 16px 8px 0;color:var(--color-text-muted);">Tanggal Selesai</td><td><?= tanggal_indonesia($data['tanggal_selesai']) ?></td></tr><?php endif; ?>
        </table>
    </div>

    <div>
        <!-- Action Card -->
        <div class="table-wrap" style="padding:20px;margin-bottom:16px;">
            <h3 style="font-size:0.95rem;margin-bottom:16px;color:var(--color-primary-dark);">Aksi</h3>
            <?php if ($data['status'] === 'diproses'): ?>
            <form method="POST" action="surat_aksi.php">
                <input type="hidden" name="id" value="<?= $data['id'] ?>">
                <div class="form-group">
                    <label for="catatan">Catatan (opsional)</label>
                    <textarea id="catatan" name="catatan" rows="3" style="width:100%;padding:8px 12px;border:1px solid #D1D5DB;border-radius:var(--radius-md);font-family:inherit;font-size:0.85rem;"><?= $data['catatan_admin'] ?></textarea>
                </div>
                <div style="display:flex;gap:8px;">
                    <button type="submit" name="aksi" value="selesai" class="btn-admin btn-green"><i data-lucide="check" size="16"></i> Setuju & Selesai</button>
                    <button type="submit" name="aksi" value="tolak" class="btn-admin btn-red" onclick="return confirm('Yakin ingin menolak pengajuan ini?')"><i data-lucide="x" size="16"></i> Tolak</button>
                </div>
            </form>
            <?php elseif ($data['status'] === 'selesai'): ?>
            <div style="text-align:center;padding:16px;background:#E8F5E9;border-radius:var(--radius-md);color:#1B5E20;font-size:0.9rem;">
                <i data-lucide="check-circle" size="24"></i>
                <p style="margin-top:8px;">Surat telah selesai diproses</p>
            </div>
            <?php else: ?>
            <div style="text-align:center;padding:16px;background:#FDE8E8;border-radius:var(--radius-md);color:#A32D2D;font-size:0.9rem;">
                <p>Pengajuan telah ditolak</p>
            </div>
            <?php endif; ?>
        </div>

        <!-- Info Card -->
        <div class="table-wrap" style="padding:20px;">
            <h3 style="font-size:0.95rem;margin-bottom:12px;color:var(--color-primary-dark);">Informasi</h3>
            <div style="font-size:0.82rem;color:var(--color-text-muted);">
                <p>Pengajuan ini dimasukkan pada <strong><?= tanggal_indonesia($data['tanggal_ajuan']) ?></strong>.</p>
                <p style="margin-top:8px;">Notifikasi WhatsApp akan dikirim otomatis saat status berubah.</p>
            </div>
        </div>
    </div>
</div>

<?php
    include __DIR__ . '/partials/footer.php';
    exit;
}

// ===== LIST =====
$filter = $_GET['filter'] ?? 'semua';
$where = '';
if ($filter === 'diproses') $where = "WHERE status = 'diproses'";
elseif ($filter === 'selesai') $where = "WHERE status = 'selesai'";
elseif ($filter === 'ditolak') $where = "WHERE status = 'ditolak'";

$surat = $conn->query("SELECT * FROM pengajuan $where ORDER BY created_at DESC");

$title = 'Pengajuan Surat';
include __DIR__ . '/partials/header.php';
?>

<div class="page-header">
    <div>
        <h1>Pengajuan Surat</h1>
        <div class="breadcrumb-admin">Manajemen pengajuan surat warga</div>
    </div>
</div>

<div style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap;">
    <a href="surat.php" class="btn-admin <?= $filter === 'semua' ? 'btn-green' : 'btn-outline' ?>">Semua</a>
    <a href="surat.php?filter=diproses" class="btn-admin <?= $filter === 'diproses' ? 'btn-green' : 'btn-outline' ?>">Diproses</a>
    <a href="surat.php?filter=selesai" class="btn-admin <?= $filter === 'selesai' ? 'btn-green' : 'btn-outline' ?>">Selesai</a>
    <a href="surat.php?filter=ditolak" class="btn-admin <?= $filter === 'ditolak' ? 'btn-green' : 'btn-outline' ?>">Ditolak</a>
</div>

<div class="table-wrap">
    <table class="table-admin">
        <thead>
            <tr>
                <th>Tiket</th>
                <th>Pemohon</th>
                <th>NIK</th>
                <th>Jenis Surat</th>
                <th>WA</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($surat && $surat->num_rows > 0): ?>
            <?php while ($r = $surat->fetch_assoc()): ?>
            <tr>
                <td style="font-family:monospace;font-size:0.82rem;"><?= $r['id'] ?></td>
                <td style="font-weight:500;"><?= $r['nama_pemohon'] ?></td>
                <td style="font-family:monospace;font-size:0.82rem;"><?= substr($r['nik'], 0, 4) ?>****</td>
                <td><?= get_jenis_surat_label($r['jenis_surat']) ?></td>
                <td><?= $r['no_wa'] ?></td>
                <td><?= get_status_badge($r['status'], 'surat') ?></td>
                <td><?= tanggal_indonesia($r['tanggal_ajuan']) ?></td>
                <td>
                    <div class="btn-group">
                        <a href="surat.php?aksi=detail&id=<?= $r['id'] ?>" class="btn-admin btn-admin-sm btn-blue">Detail</a>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
            <?php else: ?>
            <tr>
                <td colspan="8">
                    <div class="empty-state">
                        <i data-lucide="file-text" size="48"></i>
                        <p>Belum ada pengajuan surat</p>
                    </div>
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
