<?php
session_start();
require_once __DIR__ . '/../config/functions.php';
cek_login();
cek_role(['admin', 'operator']);

$conn = db_connect();
$aksi = $_GET['aksi'] ?? 'list';
$id = $_GET['id'] ?? 0;
$pesan = '';

// ===== TAMBAH / EDIT =====
if ($aksi === 'tambah' || ($aksi === 'edit' && $id)) {
    $data = [
        'nik' => '', 'no_kk' => '', 'nama' => '', 'tempat_lahir' => '',
        'tanggal_lahir' => '', 'jenis_kelamin' => '', 'alamat' => '',
        'dusun' => '', 'rt' => '', 'rw' => '', 'agama' => '',
        'pendidikan' => '', 'pekerjaan' => '', 'status_kawin' => ''
    ];
    if ($aksi === 'edit') {
        $q = $conn->query("SELECT * FROM warga WHERE id = $id");
        if ($q && $q->num_rows) $data = $q->fetch_assoc();
        else redirect('warga.php');
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $input = sanitasi($_POST);
        if ($aksi === 'tambah') {
            $stmt = $conn->prepare("INSERT INTO warga (nik, no_kk, nama, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, dusun, rt, rw, agama, pendidikan, pekerjaan, status_kawin) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
            $stmt->bind_param('ssssssssssssss',
                $input['nik'], $input['no_kk'], $input['nama'], $input['tempat_lahir'],
                $input['tanggal_lahir'], $input['jenis_kelamin'], $input['alamat'],
                $input['dusun'], $input['rt'], $input['rw'], $input['agama'],
                $input['pendidikan'], $input['pekerjaan'], $input['status_kawin']
            );
        } else {
            $stmt = $conn->prepare("UPDATE warga SET nik=?, no_kk=?, nama=?, tempat_lahir=?, tanggal_lahir=?, jenis_kelamin=?, alamat=?, dusun=?, rt=?, rw=?, agama=?, pendidikan=?, pekerjaan=?, status_kawin=? WHERE id=?");
            $stmt->bind_param('ssssssssssssssi',
                $input['nik'], $input['no_kk'], $input['nama'], $input['tempat_lahir'],
                $input['tanggal_lahir'], $input['jenis_kelamin'], $input['alamat'],
                $input['dusun'], $input['rt'], $input['rw'], $input['agama'],
                $input['pendidikan'], $input['pekerjaan'], $input['status_kawin'],
                $id
            );
        }
        if ($stmt->execute()) {
            $pesan = '<div class="alert-admin alert-success-admin"><i data-lucide="check-circle" size="16"></i> Data warga berhasil disimpan.</div>';
        } else {
            $pesan = '<div class="alert-admin alert-error-admin"><i data-lucide="alert-triangle" size="16"></i> Gagal: ' . $conn->error . '</div>';
        }
    }

    $title = $aksi === 'tambah' ? 'Tambah Warga' : 'Edit Warga';
    include __DIR__ . '/partials/header.php';
?>
<div class="page-header">
    <div>
        <h1><?= $title ?></h1>
        <div class="breadcrumb-admin"><a href="warga.php">Data Warga</a> / <?= $aksi === 'tambah' ? 'Tambah' : 'Edit' ?></div>
    </div>
    <a href="warga.php" class="btn-admin btn-outline">Kembali</a>
</div>
<?= $pesan ?>
<form method="POST" class="card-form">
    <div class="form-row">
        <div class="form-group"><label>NIK *</label><input type="text" name="nik" value="<?= $data['nik'] ?>" maxlength="16" required></div>
        <div class="form-group"><label>No. KK</label><input type="text" name="no_kk" value="<?= $data['no_kk'] ?>"></div>
    </div>
    <div class="form-group"><label>Nama Lengkap *</label><input type="text" name="nama" value="<?= $data['nama'] ?>" required></div>
    <div class="form-row">
        <div class="form-group"><label>Tempat Lahir</label><input type="text" name="tempat_lahir" value="<?= $data['tempat_lahir'] ?>"></div>
        <div class="form-group"><label>Tanggal Lahir</label><input type="date" name="tanggal_lahir" value="<?= $data['tanggal_lahir'] ?>"></div>
    </div>
    <div class="form-row">
        <div class="form-group"><label>Jenis Kelamin</label><select name="jenis_kelamin"><option value="">—</option><option value="Laki-laki" <?= $data['jenis_kelamin']==='Laki-laki'?'selected':''?>>Laki-laki</option><option value="Perempuan" <?= $data['jenis_kelamin']==='Perempuan'?'selected':''?>>Perempuan</option></select></div>
        <div class="form-group"><label>Status Kawin</label><select name="status_kawin"><option value="">—</option><option value="Belum Kawin" <?= $data['status_kawin']==='Belum Kawin'?'selected':''?>>Belum Kawin</option><option value="Kawin" <?= $data['status_kawin']==='Kawin'?'selected':''?>>Kawin</option><option value="Cerai Hidup" <?= $data['status_kawin']==='Cerai Hidup'?'selected':''?>>Cerai Hidup</option><option value="Cerai Mati" <?= $data['status_kawin']==='Cerai Mati'?'selected':''?>>Cerai Mati</option></select></div>
    </div>
    <div class="form-group"><label>Alamat</label><textarea name="alamat" rows="2"><?= $data['alamat'] ?></textarea></div>
    <div class="form-row">
        <div class="form-group"><label>Dusun</label><select name="dusun"><option value="">—</option><?php foreach(['Krajan','Tenggir','Mandeti','Brigaan','Sosoan','Panembahan','Lapangan','Plaosan 2','Sumber Alim','Sawah Kembang','Bengketan'] as $d): ?><option value="<?= $d ?>" <?= $data['dusun']===$d?'selected':''?>><?= $d ?></option><?php endforeach; ?></select></div>
        <div class="form-row" style="grid-template-columns:1fr 1fr;gap:12px;">
            <div class="form-group"><label>RT</label><input type="text" name="rt" value="<?= $data['rt'] ?>"></div>
            <div class="form-group"><label>RW</label><input type="text" name="rw" value="<?= $data['rw'] ?>"></div>
        </div>
    </div>
    <div class="form-row">
        <div class="form-group"><label>Agama</label><select name="agama"><option value="">—</option><option value="Islam" <?= $data['agama']==='Islam'?'selected':''?>>Islam</option><option value="Kristen" <?= $data['agama']==='Kristen'?'selected':''?>>Kristen</option><option value="Katolik" <?= $data['agama']==='Katolik'?'selected':''?>>Katolik</option><option value="Hindu" <?= $data['agama']==='Hindu'?'selected':''?>>Hindu</option><option value="Buddha" <?= $data['agama']==='Buddha'?'selected':''?>>Buddha</option></select></div>
        <div class="form-group"><label>Pendidikan</label><select name="pendidikan"><option value="">—</option><option value="Tidak Sekolah" <?= $data['pendidikan']==='Tidak Sekolah'?'selected':''?>>Tidak Sekolah</option><option value="SD" <?= $data['pendidikan']==='SD'?'selected':''?>>SD</option><option value="SMP" <?= $data['pendidikan']==='SMP'?'selected':''?>>SMP</option><option value="SMA" <?= $data['pendidikan']==='SMA'?'selected':''?>>SMA</option><option value="D3" <?= $data['pendidikan']==='D3'?'selected':''?>>D3</option><option value="S1" <?= $data['pendidikan']==='S1'?'selected':''?>>S1</option><option value="S2" <?= $data['pendidikan']==='S2'?'selected':''?>>S2</option></select></div>
    </div>
    <div class="form-group"><label>Pekerjaan</label><input type="text" name="pekerjaan" value="<?= $data['pekerjaan'] ?>"></div>
    <div class="form-actions">
        <button type="submit" class="btn-admin btn-green"><i data-lucide="save" size="16"></i> Simpan</button>
        <a href="warga.php" class="btn-admin btn-outline">Batal</a>
    </div>
</form>
<?php
    include __DIR__ . '/partials/footer.php';
    exit;
}

// ===== HAPUS =====
if ($aksi === 'hapus' && $id) {
    $conn->query("DELETE FROM warga WHERE id = $id");
    redirect('warga.php');
}

// ===== LIST =====
$cari = $_GET['cari'] ?? '';
$where = '';
if ($cari) {
    $c = sanitasi($cari);
    $where = "WHERE nik LIKE '%$c%' OR nama LIKE '%$c%' OR dusun LIKE '%$c%'";
}
$warga = $conn->query("SELECT * FROM warga $where ORDER BY created_at DESC LIMIT 100");

$title = 'Data Warga';
include __DIR__ . '/partials/header.php';
?>

<div class="page-header">
    <div>
        <h1>Data Warga</h1>
        <div class="breadcrumb-admin">Database kependudukan Desa Plaosan</div>
    </div>
    <a href="warga.php?aksi=tambah" class="btn-admin btn-green"><i data-lucide="plus" size="16"></i> Tambah Warga</a>
</div>

<div style="margin-bottom:16px;">
    <form method="GET" style="display:flex;gap:8px;max-width:400px;">
        <input type="text" name="cari" placeholder="Cari NIK, nama, atau dusun..." value="<?= htmlspecialchars($cari) ?>" style="flex:1;padding:10px 14px;border:1px solid #D1D5DB;border-radius:var(--radius-md);font-family:inherit;font-size:0.9rem;">
        <button type="submit" class="btn-admin btn-green">Cari</button>
        <?php if ($cari): ?><a href="warga.php" class="btn-admin btn-outline">Reset</a><?php endif; ?>
    </form>
</div>

<div class="table-wrap">
    <table class="table-admin">
        <thead>
            <tr><th>NIK</th><th>Nama</th><th>Dusun</th><th>RT/RW</th><th>Kelamin</th><th>Pekerjaan</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            <?php if ($warga && $warga->num_rows > 0): ?>
            <?php while ($r = $warga->fetch_assoc()): ?>
            <tr>
                <td style="font-family:monospace;"><?= $r['nik'] ?></td>
                <td style="font-weight:500;"><?= $r['nama'] ?></td>
                <td><?= $r['dusun'] ?? '-' ?></td>
                <td><?= $r['rt'] ? $r['rt'] . '/' . $r['rw'] : '-' ?></td>
                <td><?= $r['jenis_kelamin'] ?? '-' ?></td>
                <td><?= $r['pekerjaan'] ?? '-' ?></td>
                <td>
                    <div class="btn-group">
                        <a href="warga.php?aksi=edit&id=<?= $r['id'] ?>" class="btn-admin btn-admin-sm btn-blue">Edit</a>
                        <a href="warga.php?aksi=hapus&id=<?= $r['id'] ?>" class="btn-admin btn-admin-sm btn-red" data-confirm="Yakin ingin menghapus?">Hapus</a>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
            <?php else: ?>
            <tr><td colspan="7"><div class="empty-state"><i data-lucide="users" size="48"></i><p><?= $cari ? 'Pencarian tidak ditemukan' : 'Belum ada data warga. <a href="warga.php?aksi=tambah" style="color:var(--color-primary);">Tambah data pertama</a>' ?></p></div></td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
