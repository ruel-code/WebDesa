<?php
// ============================================================
// FUNGSI BANTU — Desa Plaosan
// ============================================================

require_once __DIR__ . '/database.php';

function base_url($path = '') {
    $base = '/webdesa';
    return $base . ($path ? '/' . ltrim($path, '/') : '');
}

function redirect($url) {
    header('Location: ' . $url);
    exit;
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function cek_login() {
    if (!is_logged_in()) {
        redirect('login.php');
    }
}

function cek_role($allowed_roles) {
    if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $allowed_roles)) {
        redirect('index.php');
    }
}

function tanggal_indonesia($date, $show_time = false) {
    if (!$date || $date == '0000-00-00') return '-';
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $t = strtotime($date);
    $d = date('j', $t);
    $m = $bulan[(int)date('n', $t)];
    $y = date('Y', $t);
    $jam = $show_time ? ' ' . date('H:i', $t) : '';
    return $d . ' ' . $m . ' ' . $y . $jam;
}

function format_rupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function sanitasi($input) {
    $conn = db_connect();
    if (is_array($input)) {
        return array_map(function($val) use ($conn) {
            return $conn->real_escape_string(trim(htmlspecialchars($val, ENT_QUOTES, 'UTF-8')));
        }, $input);
    }
    return $conn->real_escape_string(trim(htmlspecialchars($input, ENT_QUOTES, 'UTF-8')));
}

function upload_gambar($file, $folder = 'berita', $max_size = 2048) {
    $target_dir = __DIR__ . '/../uploads/' . $folder . '/';
    if (!is_dir($target_dir)) mkdir($target_dir, 0755, true);

    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        return ['error' => 'Format file tidak diizinkan. Gunakan JPG, PNG, GIF, atau WebP.'];
    }
    if ($file['size'] > $max_size * 1024) {
        return ['error' => 'Ukuran file maksimal ' . $max_size . ' KB.'];
    }

    $filename = date('Ymd_His') . '_' . uniqid() . '.' . $ext;
    if (move_uploaded_file($file['tmp_name'], $target_dir . $filename)) {
        return ['success' => $filename];
    }
    return ['error' => 'Gagal mengupload file.'];
}

function buat_slug($text) {
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    return trim($text, '-');
}

function generate_ticket() {
    $year = date('Y');
    $rand = mt_rand(1000, 9999);
    return "PLO-{$year}-{$rand}";
}

function get_jenis_surat_label($jenis) {
    $labels = [
        'skd' => 'Surat Keterangan Domisili',
        'skck' => 'Pengantar SKCK',
        'sku' => 'Surat Keterangan Usaha',
        'sktm' => 'Surat Ket. Tidak Mampu',
        'nikah' => 'Surat Pengantar Nikah',
        'kematian' => 'Surat Keterangan Kematian',
    ];
    return $labels[$jenis] ?? $jenis;
}

function get_status_badge($status, $type = 'surat') {
    if ($type === 'surat') {
        $map = [
            'diproses' => ['⏳ Diproses', 'warning'],
            'selesai' => ['✅ Selesai', 'success'],
            'ditolak' => ['❌ Ditolak', 'danger'],
        ];
    } else {
        $map = [
            'menunggu' => ['⏳ Menunggu', 'secondary'],
            'diproses' => ['🔧 Diproses', 'info'],
            'selesai' => ['✅ Selesai', 'success'],
            'ditolak' => ['❌ Ditolak', 'danger'],
        ];
    }
    $data = $map[$status] ?? [$status, 'secondary'];
    return '<span class="badge badge-' . $data[1] . '">' . $data[0] . '</span>';
}
