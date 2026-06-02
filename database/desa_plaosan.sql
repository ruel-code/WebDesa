-- ============================================================
-- DATABASE: desa_plaosan
-- Sistem Informasi Desa Plaosan, Kec. Krucil, Kab. Probolinggo
-- ============================================================

CREATE DATABASE IF NOT EXISTS desa_plaosan;
USE desa_plaosan;

-- ===== TABEL USERS =====
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    jabatan VARCHAR(100),
    role ENUM('admin','operator','kades') DEFAULT 'operator',
    foto VARCHAR(255) DEFAULT NULL,
    active TINYINT(1) DEFAULT 1,
    last_login DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===== TABEL BERITA =====
CREATE TABLE IF NOT EXISTS berita (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL,
    kategori ENUM('Kegiatan','Pengumuman','Infrastruktur','Bantuan') DEFAULT 'Kegiatan',
    isi TEXT,
    gambar VARCHAR(255) DEFAULT NULL,
    penulis VARCHAR(100) DEFAULT 'Admin',
    status ENUM('draft','publish') DEFAULT 'draft',
    featured TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===== TABEL PENGAJUAN SURAT =====
CREATE TABLE IF NOT EXISTS pengajuan (
    id VARCHAR(30) PRIMARY KEY,
    jenis_surat VARCHAR(50) NOT NULL,
    nama_pemohon VARCHAR(100) NOT NULL,
    nik VARCHAR(20) NOT NULL,
    tempat_lahir VARCHAR(100) DEFAULT NULL,
    tanggal_lahir DATE DEFAULT NULL,
    jenis_kelamin ENUM('Laki-laki','Perempuan') DEFAULT NULL,
    no_wa VARCHAR(20) NOT NULL,
    alamat TEXT,
    dusun VARCHAR(50),
    keperluan TEXT,
    lama_tinggal VARCHAR(50) DEFAULT NULL,
    penghasilan VARCHAR(50) DEFAULT NULL,
    jumlah_tanggungan VARCHAR(10) DEFAULT NULL,
    calon_pasangan VARCHAR(100) DEFAULT NULL,
    nama_almarhum VARCHAR(100) DEFAULT NULL,
    tanggal_meninggal DATE DEFAULT NULL,
    status ENUM('diproses','selesai','ditolak') DEFAULT 'diproses',
    catatan_admin TEXT DEFAULT NULL,
    tanggal_ajuan DATE DEFAULT NULL,
    tanggal_selesai DATE DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===== TABEL PENGADUAN =====
CREATE TABLE IF NOT EXISTS pengaduan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    no_wa VARCHAR(20) NOT NULL,
    kategori ENUM('Infrastruktur','Sosial','Pelayanan','Lainnya') DEFAULT 'Lainnya',
    isi TEXT NOT NULL,
    status ENUM('menunggu','diproses','selesai','ditolak') DEFAULT 'menunggu',
    balasan TEXT DEFAULT NULL,
    dibalas_oleh INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (dibalas_oleh) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===== TABEL GALERI =====
CREATE TABLE IF NOT EXISTS galeri (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    gambar VARCHAR(255) NOT NULL,
    deskripsi TEXT DEFAULT NULL,
    kategori ENUM('Kegiatan','Wisata','Infrastruktur','Lainnya') DEFAULT 'Lainnya',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===== TABEL WARGA (opsional) =====
CREATE TABLE IF NOT EXISTS warga (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nik VARCHAR(20) UNIQUE NOT NULL,
    no_kk VARCHAR(20) DEFAULT NULL,
    nama VARCHAR(100) NOT NULL,
    tempat_lahir VARCHAR(100) DEFAULT NULL,
    tanggal_lahir DATE DEFAULT NULL,
    jenis_kelamin ENUM('Laki-laki','Perempuan') DEFAULT NULL,
    alamat TEXT,
    dusun VARCHAR(50),
    rt VARCHAR(5),
    rw VARCHAR(5),
    agama VARCHAR(20) DEFAULT NULL,
    pendidikan VARCHAR(50) DEFAULT NULL,
    pekerjaan VARCHAR(100) DEFAULT NULL,
    status_kawin ENUM('Belum Kawin','Kawin','Cerai Hidup','Cerai Mati') DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===== SEEDER: USER DEFAULT =====
-- Password: admin123 (hash bcrypt)
INSERT INTO users (username, password, nama_lengkap, jabatan, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'Admin Sistem', 'admin'),
('operator', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Operator Desa', 'Operator', 'operator'),
('kades', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Tosan', 'Kepala Desa', 'kades');

-- ===== SEEDER: SAMPLE BERITA =====
INSERT INTO berita (judul, slug, kategori, isi, penulis, status, featured, created_at) VALUES
('Musrenbang Desa Plaosan Tahun Anggaran 2026', 'musrenbang-2026', 'Kegiatan', '<p>Rapat musyawarah perencanaan pembangunan desa (Musrenbang) untuk Tahun Anggaran 2026 telah dilaksanakan pada 15 Mei 2025 di Balai Desa Plaosan. Kegiatan ini dihadiri oleh seluruh perangkat desa, BPD, LPMD, dan perwakilan masyarakat dari 11 dusun.</p><p>Dalam musrenbang tersebut, disepakati prioritas pembangunan tahun 2026 yang meliputi infrastruktur jalan, drainase, dan program pemberdayaan masyarakat.</p>', 'Admin', 'publish', 1, '2025-05-15 09:00:00'),
('Peluncuran Layanan Surat Online Desa Plaosan', 'layanan-surat-online', 'Pengumuman', '<p>Pemerintah Desa Plaosan resmi meluncurkan layanan pengajuan surat secara online. Warga kini dapat mengajukan berbagai jenis surat keterangan melalui website resmi desa tanpa harus datang ke kantor.</p><p>Layanan ini mencakup 6 jenis surat: SKD, SKTM, SKU, Pengantar SKCK, Pengantar Nikah, dan Surat Keterangan Kematian.</p>', 'Admin', 'publish', 1, '2025-05-10 10:00:00'),
('Pembangunan Jalan Dusun Krajan–Tenggir Dimulai', 'pembangunan-jalan-krajan-tenggir', 'Infrastruktur', '<p>Proyek pembangunan jalan penghubung Dusun Krajan–Tenggir sepanjang 1,5 kilometer resmi dimulai. Pembangunan ini menggunakan anggaran Dana Desa Tahun 2025 dengan total anggaran Rp 280 juta.</p><p>Jalan ini diharapkan dapat memperlancar akses warga antar dusun dan mendukung kegiatan perekonomian masyarakat.</p>', 'Admin', 'publish', 1, '2025-05-05 08:00:00');
