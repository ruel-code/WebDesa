<?php
session_start();
require_once __DIR__ . '/../config/functions.php';
cek_login();
cek_role(['admin']);

$conn = db_connect();
$pesan = '';

// ===== TAMBAH =====
if (isset($_POST['tambah'])) {
    $input = sanitasi($_POST);
    $username = $input['username'];
    $password = password_hash($input['password'], PASSWORD_DEFAULT);
    $nama = $input['nama_lengkap'];
    $jabatan = $input['jabatan'];
    $role = $input['role'];

    $check = $conn->query("SELECT id FROM users WHERE username = '$username'");
    if ($check && $check->num_rows) {
        $pesan = '<div class="alert-admin alert-error-admin"><i data-lucide="alert-triangle" size="16"></i> Username sudah digunakan.</div>';
    } else {
        $stmt = $conn->prepare("INSERT INTO users (username, password, nama_lengkap, jabatan, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('sssss', $username, $password, $nama, $jabatan, $role);
        if ($stmt->execute()) {
            $pesan = '<div class="alert-admin alert-success-admin"><i data-lucide="check-circle" size="16"></i> Pengguna berhasil ditambahkan.</div>';
        }
    }
}

// ===== HAPUS =====
if (isset($_GET['hapus'])) {
    $hapus_id = (int)$_GET['hapus'];
    if ($hapus_id != $_SESSION['user_id']) {
        $conn->query("DELETE FROM users WHERE id = $hapus_id");
    }
    redirect('users.php');
}

$users = $conn->query("SELECT * FROM users ORDER BY role, nama_lengkap");

$title = 'Kelola Pengguna';
include __DIR__ . '/partials/header.php';
?>

<div class="page-header">
    <div>
        <h1>Kelola Pengguna</h1>
        <div class="breadcrumb-admin">Manajemen akun perangkat desa</div>
    </div>
    <button class="btn-admin btn-green" onclick="showTambah()"><i data-lucide="plus" size="16"></i> Tambah Pengguna</button>
</div>

<?= $pesan ?>

<div class="table-wrap" style="margin-bottom:24px;">
    <table class="table-admin">
        <thead>
            <tr><th>Username</th><th>Nama Lengkap</th><th>Jabatan</th><th>Role</th><th>Terakhir Login</th><th>Status</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            <?php if ($users && $users->num_rows > 0): ?>
            <?php while ($r = $users->fetch_assoc()): ?>
            <tr>
                <td style="font-family:monospace;"><?= $r['username'] ?></td>
                <td style="font-weight:500;"><?= $r['nama_lengkap'] ?></td>
                <td><?= $r['jabatan'] ?? '-' ?></td>
                <td><span class="badge <?= $r['role'] === 'admin' ? 'badge-danger' : ($r['role'] === 'kades' ? 'badge-warning' : 'badge-info') ?>"><?= ucfirst($r['role']) ?></span></td>
                <td><?= $r['last_login'] ? tanggal_indonesia($r['last_login'], true) : 'Belum pernah' ?></td>
                <td><?= $r['active'] ? '<span class="badge badge-success">Aktif</span>' : '<span class="badge badge-secondary">Nonaktif</span>' ?></td>
                <td>
                    <?php if ($r['id'] != $_SESSION['user_id']): ?>
                    <a href="users.php?hapus=<?= $r['id'] ?>" class="btn-admin btn-admin-sm btn-red" data-confirm="Yakin ingin menghapus pengguna ini?">Hapus</a>
                    <?php else: ?>
                    <span style="font-size:0.78rem;color:var(--color-text-muted);">Akun sendiri</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Modal Tambah -->
<div id="modalTambah" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.4);z-index:2000;align-items:center;justify-content:center;" onclick="if(event.target===this)this.style.display='none'">
    <div style="background:#fff;border-radius:var(--radius-xl);padding:32px;max-width:480px;width:90%;">
        <h3 style="margin-bottom:20px;">Tambah Pengguna Baru</h3>
        <form method="POST">
            <div class="form-group"><label>Username *</label><input type="text" name="username" required style="width:100%;padding:10px 14px;border:1px solid #D1D5DB;border-radius:var(--radius-md);font-family:inherit;"></div>
            <div class="form-group"><label>Password *</label><input type="password" name="password" required style="width:100%;padding:10px 14px;border:1px solid #D1D5DB;border-radius:var(--radius-md);font-family:inherit;"></div>
            <div class="form-group"><label>Nama Lengkap *</label><input type="text" name="nama_lengkap" required style="width:100%;padding:10px 14px;border:1px solid #D1D5DB;border-radius:var(--radius-md);font-family:inherit;"></div>
            <div class="form-group"><label>Jabatan</label><input type="text" name="jabatan" style="width:100%;padding:10px 14px;border:1px solid #D1D5DB;border-radius:var(--radius-md);font-family:inherit;"></div>
            <div class="form-group"><label>Role *</label><select name="role" required style="width:100%;padding:10px 14px;border:1px solid #D1D5DB;border-radius:var(--radius-md);font-family:inherit;"><option value="operator">Operator</option><option value="admin">Admin</option><option value="kades">Kepala Desa</option></select></div>
            <div class="form-actions" style="border:none;padding:0;margin-top:16px;">
                <button type="submit" name="tambah" value="1" class="btn-admin btn-green">Simpan</button>
                <button type="button" class="btn-admin btn-outline" onclick="document.getElementById('modalTambah').style.display='none'">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
function showTambah() {
    document.getElementById('modalTambah').style.display = 'flex';
}
</script>

<?php include __DIR__ . '/partials/footer.php'; ?>
