<?php
session_start();
require_once __DIR__ . '/../config/functions.php';
cek_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id'])) {
    redirect('surat.php');
}

$conn = db_connect();
$id = $_POST['id'];
$aksi = $_POST['aksi'] ?? '';
$catatan = sanitasi($_POST['catatan'] ?? '');

$q = $conn->query("SELECT * FROM pengajuan WHERE id = '$id'");
if (!$q || !$q->num_rows) {
    redirect('surat.php');
}

$data = $q->fetch_assoc();

if ($aksi === 'selesai') {
    $tanggal = date('Y-m-d');
    $stmt = $conn->prepare("UPDATE pengajuan SET status='selesai', tanggal_selesai=?, catatan_admin=? WHERE id=?");
    $stmt->bind_param('sss', $tanggal, $catatan, $id);
    $stmt->execute();

    // Kirim WA notifikasi selesai
    $no_wa = $data['no_wa'];
    $pesan = urlencode("*✅ Surat Selesai — Desa Plaosan*\n\nHalo {$data['nama_pemohon']},\n" . get_jenis_surat_label($data['jenis_surat']) . " Anda telah selesai diproses.\n\n📋 *Detail:*\n• Nomor Tiket: {$data['id']}\n• Tanggal Selesai: $tanggal\n\nUnduh surat digital Anda di:\n" . base_url("tracking.html?tiket={$data['id']}") . "\n\n— Kantor Desa Plaosan");

    // WA di-fire-and-forget (tidak blocking)
    $wa_url = "https://api.fonnte.com/send";
    $ch = curl_init($wa_url);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ['Authorization: GANTI_DENGAN_TOKEN_FONNTE'],
        CURLOPT_POSTFIELDS => http_build_query([
            'target' => $no_wa,
            'message' => $pesan,
            'countryCode' => '62'
        ]),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 5,
    ]);
    curl_exec($ch);
    curl_close($ch);

} elseif ($aksi === 'tolak') {
    if (empty($catatan)) {
        $catatan = 'Persyaratan tidak lengkap';
    }
    $stmt = $conn->prepare("UPDATE pengajuan SET status='ditolak', catatan_admin=? WHERE id=?");
    $stmt->bind_param('ss', $catatan, $id);
    $stmt->execute();

    $no_wa = $data['no_wa'];
    $pesan = urlencode("*❌ Pengajuan Ditolak — Desa Plaosan*\n\nHalo {$data['nama_pemohon']},\nMohon maaf, " . get_jenis_surat_label($data['jenis_surat']) . " Anda (Tiket: {$data['id']}) tidak dapat diproses.\n\nAlasan: $catatan\n\nHubungi kantor desa untuk informasi lebih lanjut.\n\n— Kantor Desa Plaosan");

    $ch = curl_init("https://api.fonnte.com/send");
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ['Authorization: GANTI_DENGAN_TOKEN_FONNTE'],
        CURLOPT_POSTFIELDS => http_build_query([
            'target' => $no_wa,
            'message' => $pesan,
            'countryCode' => '62'
        ]),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 5,
    ]);
    curl_exec($ch);
    curl_close($ch);
}

redirect('surat.php?aksi=detail&id=' . $id);
