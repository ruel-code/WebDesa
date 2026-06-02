<?php
session_start();
require_once __DIR__ . '/../config/functions.php';
cek_login();

$conn = db_connect();
$aksi = $_GET['aksi'] ?? 'list';
$id = $_GET['id'] ?? 0;
$pesan = '';

// ===== TAMBAH / EDIT =====
if ($aksi === 'tambah' || ($aksi === 'edit' && $id)) {
    $data = [
        'judul' => '', 'kategori' => 'Kegiatan', 'isi' => '',
        'status' => 'draft', 'featured' => 0, 'gambar' => ''
    ];
    if ($aksi === 'edit') {
        $q = $conn->query("SELECT * FROM berita WHERE id = $id");
        if ($q && $q->num_rows) $data = $q->fetch_assoc();
        else { $pesan = 'Berita tidak ditemukan.'; $aksi = 'list'; }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $input = sanitasi($_POST);
        $judul = $input['judul'];
        $slug = buat_slug($judul);
        $kategori = $input['kategori'];
        $isi = $_POST['isi']; // allow HTML tags
        $status = $input['status'];
        $featured = isset($input['featured']) ? 1 : 0;
        $penulis = $_SESSION['nama_lengkap'];
        $gambar = $data['gambar'];

        // Upload gambar baru
        if (!empty($_FILES['gambar']['name'])) {
            $up = upload_gambar($_FILES['gambar'], 'berita');
            if (isset($up['error'])) {
                $pesan = '<div class="alert-admin alert-error-admin"><i data-lucide="alert-triangle" size="16"></i> ' . $up['error'] . '</div>';
            } else {
                $gambar = $up['success'];
            }
        }

        if (empty($pesan)) {
            if ($aksi === 'tambah') {
                $stmt = $conn->prepare("INSERT INTO berita (judul, slug, kategori, isi, gambar, penulis, status, featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param('sssssssi', $judul, $slug, $kategori, $isi, $gambar, $penulis, $status, $featured);
            } else {
                $stmt = $conn->prepare("UPDATE berita SET judul=?, slug=?, kategori=?, isi=?, gambar=?, status=?, featured=? WHERE id=?");
                $stmt->bind_param('ssssssii', $judul, $slug, $kategori, $isi, $gambar, $status, $featured, $id);
            }
            if ($stmt->execute()) {
                $pesan = '<div class="alert-admin alert-success-admin"><i data-lucide="check-circle" size="16"></i> Berita berhasil ' . ($aksi === 'tambah' ? 'ditambahkan' : 'diperbarui') . '.</div>';
                if ($aksi === 'tambah') {
                    $data = ['judul' => '', 'kategori' => 'Kegiatan', 'isi' => '', 'status' => 'draft', 'featured' => 0, 'gambar' => ''];
                }
            } else {
                $pesan = '<div class="alert-admin alert-error-admin"><i data-lucide="alert-triangle" size="16"></i> Gagal menyimpan: ' . $conn->error . '</div>';
            }
        }
    }

    $title = $aksi === 'tambah' ? 'Tulis Berita Baru' : 'Edit Berita';
    include __DIR__ . '/partials/header.php';
?>
<div class="page-header">
    <div>
        <h1><?= $title ?></h1>
        <div class="breadcrumb-admin"><a href="berita.php">Berita</a> / <?= $aksi === 'tambah' ? 'Tambah' : 'Edit' ?></div>
    </div>
    <a href="berita.php" class="btn-admin btn-outline"><i data-lucide="arrow-left" size="16"></i> Kembali</a>
</div>

<?= $pesan ?>

<form method="POST" enctype="multipart/form-data" class="card-form">
    <div class="form-group">
        <label for="judul">Judul Berita</label>
        <input type="text" id="judul" name="judul" value="<?= htmlspecialchars($data['judul']) ?>" required>
    </div>
    <div class="form-row">
        <div class="form-group">
            <label for="kategori">Kategori</label>
            <select id="kategori" name="kategori">
                <option value="Kegiatan" <?= $data['kategori'] === 'Kegiatan' ? 'selected' : '' ?>>Kegiatan</option>
                <option value="Pengumuman" <?= $data['kategori'] === 'Pengumuman' ? 'selected' : '' ?>>Pengumuman</option>
                <option value="Infrastruktur" <?= $data['kategori'] === 'Infrastruktur' ? 'selected' : '' ?>>Infrastruktur</option>
                <option value="Bantuan" <?= $data['kategori'] === 'Bantuan' ? 'selected' : '' ?>>Bantuan</option>
            </select>
        </div>
        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="draft" <?= $data['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                <option value="publish" <?= $data['status'] === 'publish' ? 'selected' : '' ?>>Publish</option>
            </select>
        </div>
    </div>
    <div class="form-group">
        <label for="isi">Isi Berita</label>
        <textarea id="isi" name="isi" rows="12" style="font-family:monospace;font-size:0.85rem;line-height:1.6;"><?= htmlspecialchars($data['isi']) ?></textarea>
        <div style="font-size:0.78rem;color:var(--color-text-muted);margin-top:4px;">Gunakan HTML untuk formatting (&lt;p&gt;, &lt;b&gt;, &lt;br&gt;, dll)</div>
    </div>

    <?php if ($data['gambar']): ?>
    <div style="margin-bottom:16px;">
        <label style="display:block;font-weight:500;font-size:0.85rem;margin-bottom:6px;">Gambar Saat Ini</label>
        <img src="../uploads/berita/<?= $data['gambar'] ?>" style="max-width:200px;border-radius:var(--radius-md);border:1px solid var(--color-border);">
    </div>
    <?php endif; ?>

    <div class="form-group">
        <label for="gambar"><?= $data['gambar'] ? 'Ganti Gambar' : 'Upload Gambar' ?></label>
        <input type="file" id="gambar" name="gambar" accept="image/*">
        <div style="font-size:0.78rem;color:var(--color-text-muted);margin-top:4px;">Format: JPG, PNG, GIF. Maks 2MB.</div>
    </div>
    <div class="form-group">
        <label>
            <input type="checkbox" name="featured" value="1" <?= $data['featured'] ? 'checked' : '' ?>>
            Tampilkan sebagai berita unggulan
        </label>
    </div>
    <div class="form-actions">
        <button type="submit" class="btn-admin btn-green"><i data-lucide="save" size="16"></i> Simpan</button>
        <a href="berita.php" class="btn-admin btn-outline">Batal</a>
    </div>
</form>

<?php
    include __DIR__ . '/partials/footer.php';
    exit;
}

// ===== HAPUS =====
if ($aksi === 'hapus' && $id) {
    $q = $conn->query("SELECT gambar FROM berita WHERE id = $id");
    if ($q && $q->num_rows) {
        $gbr = $q->fetch_assoc()['gambar'];
        if ($gbr && file_exists(__DIR__ . '/../uploads/berita/' . $gbr)) {
            unlink(__DIR__ . '/../uploads/berita/' . $gbr);
        }
        $conn->query("DELETE FROM berita WHERE id = $id");
    }
    redirect('berita.php');
}

// ===== LIST =====
$title = 'Kelola Berita';
include __DIR__ . '/partials/header.php';

$berita = $conn->query("SELECT * FROM berita ORDER BY created_at DESC");
?>

<div class="page-header">
    <div>
        <h1>Kelola Berita</h1>
        <div class="breadcrumb-admin">Manajemen konten berita desa</div>
    </div>
    <a href="berita.php?aksi=tambah" class="btn-admin btn-green"><i data-lucide="plus" size="16"></i> Tulis Berita Baru</a>
</div>

<?= $pesan ?>

<div class="table-wrap">
    <table class="table-admin">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Penulis</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($berita && $berita->num_rows > 0): ?>
            <?php while ($r = $berita->fetch_assoc()): ?>
            <tr>
                <td>
                    <div class="truncate" style="font-weight:500;"><?= $r['judul'] ?></div>
                    <?php if ($r['featured']): ?><span class="badge badge-info">Featured</span><?php endif; ?>
                </td>
                <td><span class="badge badge-info"><?= $r['kategori'] ?></span></td>
                <td><?= $r['penulis'] ?></td>
                <td>
                    <?php if ($r['status'] === 'publish'): ?>
                    <span class="badge badge-success">Published</span>
                    <?php else: ?>
                    <span class="badge badge-secondary">Draft</span>
                    <?php endif; ?>
                </td>
                <td><?= tanggal_indonesia($r['created_at'], true) ?></td>
                <td>
                    <div class="btn-group">
                        <a href="berita.php?aksi=edit&id=<?= $r['id'] ?>" class="btn-admin btn-admin-sm btn-blue">Edit</a>
                        <a href="berita.php?aksi=hapus&id=<?= $r['id'] ?>" class="btn-admin btn-admin-sm btn-red" data-confirm="Yakin ingin menghapus berita ini?">Hapus</a>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
            <?php else: ?>
            <tr>
                <td colspan="6">
                    <div class="empty-state">
                        <i data-lucide="newspaper" size="48"></i>
                        <p>Belum ada berita. <a href="berita.php?aksi=tambah" style="color:var(--color-primary);">Tulis berita pertama</a></p>
                    </div>
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
