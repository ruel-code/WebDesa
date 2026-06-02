<?php
session_start();
require_once __DIR__ . '/../config/functions.php';
cek_login();

$conn = db_connect();
$pesan = '';

// ===== TAMBAH =====
if (isset($_POST['tambah'])) {
    $judul = sanitasi($_POST['judul']);
    $deskripsi = sanitasi($_POST['deskripsi']);
    $kategori = sanitasi($_POST['kategori']);

    if (!empty($_FILES['gambar']['name'])) {
        $up = upload_gambar($_FILES['gambar'], 'galeri');
        if (isset($up['error'])) {
            $pesan = '<div class="alert-admin alert-error-admin">' . $up['error'] . '</div>';
        } else {
            $gambar = $up['success'];
            $stmt = $conn->prepare("INSERT INTO galeri (judul, gambar, deskripsi, kategori) VALUES (?, ?, ?, ?)");
            $stmt->bind_param('ssss', $judul, $gambar, $deskripsi, $kategori);
            $stmt->execute();
            $pesan = '<div class="alert-admin alert-success-admin"><i data-lucide="check-circle" size="16"></i> Foto berhasil ditambahkan.</div>';
        }
    }
}

// ===== HAPUS =====
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $q = $conn->query("SELECT gambar FROM galeri WHERE id = $id");
    if ($q && $q->num_rows) {
        $gbr = $q->fetch_assoc()['gambar'];
        if ($gbr && file_exists(__DIR__ . '/../uploads/galeri/' . $gbr)) {
            unlink(__DIR__ . '/../uploads/galeri/' . $gbr);
        }
        $conn->query("DELETE FROM galeri WHERE id = $id");
    }
    redirect('galeri.php');
}

$galeri = $conn->query("SELECT * FROM galeri ORDER BY created_at DESC");

$title = 'Kelola Galeri';
include __DIR__ . '/partials/header.php';
?>

<div class="page-header">
    <div>
        <h1>Kelola Galeri</h1>
        <div class="breadcrumb-admin">Foto kegiatan dan dokumentasi desa</div>
    </div>
    <button class="btn-admin btn-green" onclick="showModal()"><i data-lucide="plus" size="16"></i> Tambah Foto</button>
</div>

<?= $pesan ?>

<?php if ($galeri && $galeri->num_rows > 0): ?>
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:16px;">
    <?php while ($r = $galeri->fetch_assoc()): ?>
    <div style="background:#fff;border-radius:var(--radius-lg);border:1px solid var(--color-border);overflow:hidden;">
        <img src="../uploads/galeri/<?= $r['gambar'] ?>" alt="<?= $r['judul'] ?>" style="width:100%;height:160px;object-fit:cover;display:block;">
        <div style="padding:12px;">
            <div style="font-weight:500;font-size:0.85rem;" class="truncate"><?= $r['judul'] ?></div>
            <div style="font-size:0.75rem;color:var(--color-text-muted);margin-top:4px;">
                <span class="badge badge-info"><?= $r['kategori'] ?></span>
                <?= tanggal_indonesia($r['created_at']) ?>
            </div>
            <div style="margin-top:8px;">
                <a href="galeri.php?hapus=<?= $r['id'] ?>" class="btn-admin btn-admin-sm btn-red" data-confirm="Hapus foto ini?">Hapus</a>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
</div>
<?php else: ?>
<div class="empty-state" style="background:#fff;border-radius:var(--radius-lg);border:1px solid var(--color-border);padding:48px;">
    <i data-lucide="images" size="48"></i>
    <p style="margin-top:12px;">Belum ada foto galeri</p>
</div>
<?php endif; ?>

<!-- Modal Tambah -->
<div id="modalGaleri" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.4);z-index:2000;align-items:center;justify-content:center;" onclick="if(event.target===this)this.style.display='none'">
    <div style="background:#fff;border-radius:var(--radius-xl);padding:32px;max-width:500px;width:90%;">
        <h3 style="margin-bottom:20px;">Tambah Foto Baru</h3>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group"><label>Judul *</label><input type="text" name="judul" required style="width:100%;padding:10px 14px;border:1px solid #D1D5DB;border-radius:var(--radius-md);font-family:inherit;"></div>
            <div class="form-group"><label>Kategori</label><select name="kategori" style="width:100%;padding:10px 14px;border:1px solid #D1D5DB;border-radius:var(--radius-md);font-family:inherit;"><option value="Kegiatan">Kegiatan</option><option value="Wisata">Wisata</option><option value="Infrastruktur">Infrastruktur</option><option value="Lainnya">Lainnya</option></select></div>
            <div class="form-group"><label>Foto *</label><input type="file" name="gambar" accept="image/*" required style="width:100%;"></div>
            <div class="form-group"><label>Deskripsi</label><textarea name="deskripsi" rows="3" style="width:100%;padding:10px 14px;border:1px solid #D1D5DB;border-radius:var(--radius-md);font-family:inherit;"></textarea></div>
            <div class="form-actions" style="border:none;padding:0;margin-top:16px;">
                <button type="submit" name="tambah" value="1" class="btn-admin btn-green">Simpan</button>
                <button type="button" class="btn-admin btn-outline" onclick="document.getElementById('modalGaleri').style.display='none'">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
function showModal() {
    document.getElementById('modalGaleri').style.display = 'flex';
}
</script>

<?php include __DIR__ . '/partials/footer.php'; ?>
