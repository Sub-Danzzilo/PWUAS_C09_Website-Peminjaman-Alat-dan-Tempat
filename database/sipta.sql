-- SIPTA - skema basis data (MySQL 8 / MariaDB 10.4+), mengikuti laporan Bab 3.1 (8 tabel).
-- Impor:  mysql -u root < database/sipta.sql
--
-- Penyesuaian dari laporan (disepakati tim; perbarui bab struktur basis data di laporan):
--  1. peminjaman_ruangan.status ditambah 'lunas' (alurnya ada di laporan hlm. 8, belum masuk daftar status).
--  2. pembayaran.alasan_tidak_valid ditambah: diisi admin saat menandai bukti tidak_valid, ditampilkan ke mahasiswa.

CREATE DATABASE IF NOT EXISTS sipta CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sipta;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS pembayaran, detail_peminjaman_alat, peminjaman_ruangan, peminjaman_alat,
    fasilitas_ruangan, ruangan, alat, pengguna;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE pengguna (
    id_pengguna INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    nomor_induk VARCHAR(30) NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    no_telepon VARCHAR(20) NOT NULL,
    unit_prodi VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    peran ENUM('mahasiswa', 'admin') NOT NULL DEFAULT 'mahasiswa'
) ENGINE=InnoDB;

CREATE TABLE alat (
    id_alat INT AUTO_INCREMENT PRIMARY KEY,
    nama_alat VARCHAR(100) NOT NULL,
    deskripsi TEXT NULL,
    jumlah_total INT NOT NULL,
    jumlah_tersedia INT NOT NULL,
    kondisi ENUM('baik', 'rusak ringan', 'rusak berat') NOT NULL DEFAULT 'baik',
    CONSTRAINT chk_alat_stok CHECK (jumlah_tersedia >= 0 AND jumlah_tersedia <= jumlah_total)
) ENGINE=InnoDB;

CREATE TABLE ruangan (
    id_ruangan INT AUTO_INCREMENT PRIMARY KEY,
    nama_ruangan VARCHAR(100) NOT NULL,
    kapasitas INT NOT NULL,
    tarif_akhir_pekan DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    status ENUM('tersedia', 'tidak tersedia') NOT NULL DEFAULT 'tersedia'
) ENGINE=InnoDB;

CREATE TABLE fasilitas_ruangan (
    id_fasilitas INT AUTO_INCREMENT PRIMARY KEY,
    id_ruangan INT NOT NULL,
    nama_fasilitas VARCHAR(100) NOT NULL,
    jumlah INT NOT NULL DEFAULT 1,
    CONSTRAINT fk_fasilitas_ruangan FOREIGN KEY (id_ruangan) REFERENCES ruangan (id_ruangan) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE peminjaman_alat (
    id_pinjam_alat INT AUTO_INCREMENT PRIMARY KEY,
    id_pengguna INT NOT NULL,
    id_admin INT NULL,
    tgl_pengajuan DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    tgl_pinjam DATE NOT NULL,
    tgl_kembali_rencana DATE NOT NULL,
    tgl_kembali_aktual DATE NULL,
    keperluan TEXT NOT NULL,
    status ENUM('menunggu', 'disetujui', 'ditolak', 'dipinjam', 'dikembalikan') NOT NULL DEFAULT 'menunggu',
    alasan_penolakan TEXT NULL,
    CONSTRAINT fk_pa_pengguna FOREIGN KEY (id_pengguna) REFERENCES pengguna (id_pengguna),
    CONSTRAINT fk_pa_admin FOREIGN KEY (id_admin) REFERENCES pengguna (id_pengguna),
    INDEX idx_pa_pengguna (id_pengguna, status)
) ENGINE=InnoDB;

CREATE TABLE detail_peminjaman_alat (
    id_detail INT AUTO_INCREMENT PRIMARY KEY,
    id_pinjam_alat INT NOT NULL,
    id_alat INT NOT NULL,
    jumlah INT NOT NULL,
    CONSTRAINT fk_dpa_pinjam FOREIGN KEY (id_pinjam_alat) REFERENCES peminjaman_alat (id_pinjam_alat) ON DELETE CASCADE,
    CONSTRAINT fk_dpa_alat FOREIGN KEY (id_alat) REFERENCES alat (id_alat),
    CONSTRAINT chk_dpa_jumlah CHECK (jumlah > 0)
) ENGINE=InnoDB;

CREATE TABLE peminjaman_ruangan (
    id_pinjam_ruangan INT AUTO_INCREMENT PRIMARY KEY,
    id_pengguna INT NOT NULL,
    id_ruangan INT NOT NULL,
    id_admin INT NULL,
    tgl_pengajuan DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    tgl_pinjam DATE NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    keperluan TEXT NOT NULL,
    file_surat VARCHAR(255) NOT NULL,
    jenis_hari ENUM('hari_kerja', 'akhir_pekan') NOT NULL,
    total_biaya DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    status ENUM('menunggu', 'disetujui', 'ditolak', 'menunggu_pembayaran', 'lunas', 'selesai') NOT NULL DEFAULT 'menunggu',
    alasan_penolakan TEXT NULL,
    CONSTRAINT fk_pr_pengguna FOREIGN KEY (id_pengguna) REFERENCES pengguna (id_pengguna),
    CONSTRAINT fk_pr_ruangan FOREIGN KEY (id_ruangan) REFERENCES ruangan (id_ruangan),
    CONSTRAINT fk_pr_admin FOREIGN KEY (id_admin) REFERENCES pengguna (id_pengguna),
    CONSTRAINT chk_pr_jam CHECK (jam_selesai > jam_mulai),
    INDEX idx_pr_jadwal (id_ruangan, tgl_pinjam),
    INDEX idx_pr_pengguna (id_pengguna, status)
) ENGINE=InnoDB;

CREATE TABLE pembayaran (
    id_pembayaran INT AUTO_INCREMENT PRIMARY KEY,
    id_pinjam_ruangan INT NOT NULL UNIQUE,
    id_admin INT NULL,
    jumlah_bayar DECIMAL(10,2) NOT NULL,
    bukti_pembayaran VARCHAR(255) NOT NULL,
    tgl_unggah DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status_verifikasi ENUM('menunggu', 'valid', 'tidak_valid') NOT NULL DEFAULT 'menunggu',
    tgl_verifikasi DATETIME NULL,
    alasan_tidak_valid TEXT NULL, -- diisi admin saat status_verifikasi = 'tidak_valid'
    CONSTRAINT fk_bayar_pinjam FOREIGN KEY (id_pinjam_ruangan) REFERENCES peminjaman_ruangan (id_pinjam_ruangan),
    CONSTRAINT fk_bayar_admin FOREIGN KEY (id_admin) REFERENCES pengguna (id_pengguna)
) ENGINE=InnoDB;

-- Data contoh (PLACEHOLDER: ganti dengan data dari sipta.sql UTS tim).
INSERT INTO alat (nama_alat, deskripsi, jumlah_total, jumlah_tersedia, kondisi) VALUES
    ('Proyektor', 'Proyektor 3500 lumens, HDMI', 5, 5, 'baik'),
    ('HDMI', 'Kabel HDMI 5 meter', 10, 10, 'baik'),
    ('Stop Kontak', 'Stop kontak 5 lubang 5 meter', 8, 8, 'baik'),
    ('Speaker', 'Speaker portabel', 3, 3, 'baik'),
    ('Mic', 'Mikrofon nirkabel', 4, 4, 'baik');

INSERT INTO ruangan (nama_ruangan, kapasitas, tarif_akhir_pekan, status) VALUES
    ('Auditorium K10', 200, 1500000.00, 'tersedia'),
    ('Ruang Kuliah 301', 40, 250000.00, 'tersedia'),
    ('Ruang Kuliah 302', 40, 250000.00, 'tersedia');

INSERT INTO fasilitas_ruangan (id_ruangan, nama_fasilitas, jumlah) VALUES
    (1, 'Proyektor', 2), (1, 'AC', 6), (1, 'Sound system', 1),
    (2, 'Proyektor', 1), (2, 'AC', 2), (2, 'Papan tulis', 1),
    (3, 'Proyektor', 1), (3, 'AC', 2), (3, 'Papan tulis', 1);

-- Akun admin TIDAK di-seed di sini (hindari password default di repo).
-- Buat dengan:  php scripts/buat-admin.php "Nama Admin" admin@contoh.ac.id passwordkuat
