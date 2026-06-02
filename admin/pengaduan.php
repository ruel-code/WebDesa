<?php
session_start();
require_once __DIR__ . '/../config/functions.php';
cek_login();

$conn = db_connect();
$aksi = $_GET['aksi'] ?? 'list';
$id = $_GET['id'] ?? 0;
$pesan = '';

// ===== PROSES BALAS =====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['balas'])) {
    $id_pengaduan = (int)$_POST['id'];
    $balasan = sanitasi($_POST['balasan'] ?? '');
    $status_baru = $_POST['status_baru'] ?? 'selesai';

    if (!empty($balasan)) {
        $stmt = $conn->prepare("UPDATE pengaduan SET balasan=?, status=?, dibalas_oleh=? WHERE id=?");
        $stmt->bind_param('ssii', $balasan, $status_baru, $_SESSION['user_id'], $id_pengaduan);
        $stmt->execute();
        $pesan = '<div class="alert-admin alert-success-admin"><i data-lucide="check-circle" size="16"></i> Balasan berhasil dikirim.</div>';
    } else {
        $pesan = '<div class="alert-admin alert-error-admin"><i data-lucide="alert-triangle" size="16"></i> Balasan tidak boleh kosong.</div>';
    }
}

// ===== HAPUS =====
if ($aksi === 'hapus' && $id) {
    $conn->query("DELETE FROM pengaduan WHERE id = $id");
    redirect('pengaduan.php');
}

$filter = $_GET['filter'] ?? 'semua';
$where = '';
if ($filter === 'menunggu') $where = "WHERE status = 'menunggu'";
elseif ($filter === 'diproses') $where = "WHERE status = 'diproses'";
elseif ($filter === 'selesai') $where = "WHERE status = 'selesai'";
elseif ($filter === 'ditolak') $where = "WHERE status = 'ditolak'";

$pengaduan = $conn->query("SELECT p.*, u.nama_lengkap as petugas FROM pengaduan p LEFT JOIN users u ON p.dibalas_oleh = u.id $where ORDER BY p.created_at DESC");

$title = 'Kelola Pengaduan';
include __DIR__ . '/partials/header.php';
?>

<div class="page-header">
    <div>
        <h1>Kelola Pengaduan</h1>
        <div class="breadcrumb-admin">Manajemen pengaduan dan aspirasi warga</div>
    </div>
</div>

<?= $pesan ?>

<div style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap;">
    <a href="pengaduan.php" class="btn-admin <?= $filter === 'semua' ? 'btn-green' : 'btn-outline' ?>">Semua</a>
    <a href="pengaduan.php?filter=menunggu" class="btn-admin <?= $filter === 'menunggu' ? 'btn-green' : 'btn-outline' ?>">Menunggu</a>
    <a href="pengaduan.php?filter=diproses" class="btn-admin <?= $filter === 'diproses' ? 'btn-green' : 'btn-outline' ?>">Diproses</a>
    <a href="pengaduan.php?filter=selesai" class="btn-admin <?= $filter === 'selesai' ? 'btn-green' : 'btn-outline' ?>">Selesai</a>
    <a href="pengaduan.php?filter=ditolak" class="btn-admin <?= $filter === 'ditolak' ? 'btn-green' : 'btn-outline' ?>">Ditolak</a>
</div>

<div class="table-wrap">
    <table class="table-admin">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>No. WA</th>
                <th>Kategori</th>
                <th>Isi</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($pengaduan && $pengaduan->num_rows > 0): ?>
            <?php $no = 1; while ($r = $pengaduan->fetch_assoc()): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td style="font-weight:500;"><?= $r['nama'] ?></td>
                <td><?= $r['no_wa'] ?></td>
                <td><span class="badge badge-info"><?= $r['kategori'] ?></span></td>
                <td>
                    <div class="truncate" style="max-width:200px;"><?= $r['isi'] ?></div>
                </td>
                <td><?= get_status_badge($r['status'], 'pengaduan') ?></td>
                <td><?= tanggal_indonesia($r['created_at']) ?></td>
                <td>
                    <div class="btn-group">
                        <a href="#" class="btn-admin btn-admin-sm btn-blue" onclick="showBalas(<?= $r['id'] ?>, '<?= addslashes($r['isi']) ?>', '<?= addslashes($r['nama']) ?>', '<?= addslashes($r['balasan']) ?>', '<?= $r['status'] ?>');return false;">Balas</a>
                        <a href="pengaduan.php?aksi=hapus&id=<?= $r['id'] ?>" class="btn-admin btn-admin-sm btn-red" data-confirm="Yakin ingin menghapus pengaduan ini?">Hapus</a>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
            <?php else: ?>
            <tr>
                <td colspan="8">
                    <div class="empty-state">
                        <i data-lucide="message-circle" size="48"></i>
                        <p>Belum ada pengaduan</p>
                    </div>
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Modal Balas -->
<div id="modalBalas" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.4);z-index:2000;align-items:center;justify-content:center;" onclick="if(event.target===this)hideBalas()">
    <div style="background:#fff;border-radius:var(--radius-xl);padding:32px;max-width:560px;width:90%;max-height:90vh;overflow-y:auto;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
            <h3 style="font-size:1.1rem;">Balas Pengaduan</h3>
            <button onclick="hideBalas()" style="background:none;border:none;cursor:pointer;font-size:1.5rem;color:var(--color-text-muted);">&times;</button>
        </div>
        <div id="modalIsi" style="background:var(--color-bg-secondary);padding:12px 16px;border-radius:var(--radius-md);font-size:0.88rem;margin-bottom:16px;color:var(--color-text-secondary);">
            <strong id="modalNama"></strong>: <span id="modalText"></span>
        </div>
        <form method="POST">
            <input type="hidden" name="id" id="formId">
            <div class="form-group">
                <label for="balasan">Balasan</label>
                <textarea id="balasan" name="balasan" rows="4" style="width:100%;padding:10px 14px;border:1px solid #D1D5DB;border-radius:var(--radius-md);font-family:inherit;font-size:0.9rem;" required></textarea>
            </div>
            <div class="form-group">
                <label for="status_baru">Ubah Status</label>
                <select id="status_baru" name="status_baru" style="width:100%;padding:10px 14px;border:1px solid #D1D5DB;border-radius:var(--radius-md);font-family:inherit;font-size:0.9rem;">
                    <option value="selesai">✅ Selesai</option>
                    <option value="diproses">🔧 Diproses</option>
                    <option value="ditolak">❌ Ditolak</option>
                </select>
            </div>
            <div class="form-actions" style="border:none;padding:0;margin-top:16px;">
                <button type="submit" name="balas" value="1" class="btn-admin btn-green"><i data-lucide="send" size="16"></i> Kirim Balasan</button>
                <button type="button" class="btn-admin btn-outline" onclick="hideBalas()">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
function showBalas(id, isi, nama, balasan, status) {
    document.getElementById('formId').value = id;
    document.getElementById('modalIsi').style.display = 'block';
    document.getElementById('modalNama').textContent = nama;
    document.getElementById('modalText').textContent = isi.substring(0, 200);
    document.getElementById('balasan').value = balasan || '';
    document.getElementById('modalBalas').style.display = 'flex';
}
function hideBalas() {
    document.getElementById('modalBalas').style.display = 'none';
}
</script>

<?php include __DIR__ . '/partials/footer.php'; ?>
