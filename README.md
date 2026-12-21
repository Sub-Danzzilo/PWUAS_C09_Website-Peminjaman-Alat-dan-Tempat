# SIPTA - Sistem Peminjaman dan Sewa Alat dan Ruangan

Website peminjaman alat dan ruangan Fakultas Vokasi UNESA untuk UAS Pemrograman Web
(D4 MI 2025, kelas C, kelompok C09).

Dibangun dengan **PHP 8.1+ native** (tanpa framework PHP), class di-autoload lewat Composer
(PSR-4, namespace `App\`), basis data **MySQL/MariaDB** lewat PDO, serta HTML, CSS, dan
JavaScript native (tanpa framework CSS/JS).

> Anggota yang memakai AI agent: baca [AGENTS.md](AGENTS.md) dulu. Pembagian kerja dan aturan commit ada di sana.

## Fitur

**Mahasiswa**

- Registrasi sendiri (NIM dan email harus unik), login/logout dengan email atau NIM.
- Beranda: kartu ringkasan dan aktivitas terkini.
- Katalog alat: ajukan peminjaman alat (gratis, tanpa surat), status awal `menunggu`.
- Katalog ruangan: ajukan peminjaman ruangan dengan unggah surat PDF. Jenis hari dihitung
  otomatis: hari kerja Rp0, akhir pekan memakai tarif ruangan. Jadwal bentrok ditolak.
- Status dan riwayat: tab peminjaman berjalan dan tab riwayat selesai.
- Pembayaran ruangan akhir pekan: lihat rincian biaya, unggah bukti bayar dan nominal,
  unggah ulang bila bukti ditandai tidak valid.

**Admin (petugas Tata Usaha)**

- Dashboard: ringkasan permohonan dan pembayaran.
- Kelola data alat (tambah, ubah, hapus, stok, kondisi) dan data ruangan (kapasitas,
  tarif akhir pekan, status) beserta fasilitas ruangan.
- Permohonan: lihat daftar dan detail (termasuk surat PDF), setujui atau tolak
  (alasan wajib saat menolak). Jadwal ruangan dicek ulang saat menyetujui.
- Penyerahan alat (stok berkurang saat status jadi `dipinjam`), pengembalian alat
  (stok bertambah), dan penyelesaian penggunaan ruangan.
- Verifikasi pembayaran: `valid` membuat peminjaman jadi `lunas`; `tidak_valid` wajib
  mengisi alasan yang tampil ke mahasiswa.
- Riwayat transaksi.

## Alur status

- Peminjaman **alat**: `menunggu` -> `disetujui` / `ditolak` -> `dipinjam` -> `dikembalikan`.
- Peminjaman **ruangan** hari kerja: `menunggu` -> `disetujui` / `ditolak` -> `selesai`.
- Peminjaman **ruangan** akhir pekan:
  `menunggu` -> `ditolak` / `menunggu_pembayaran` -> `lunas` -> `selesai`.

## Kebutuhan

- PHP 8.1+ dengan ekstensi `pdo_mysql`, `fileinfo`
- Composer
- MySQL 8 atau MariaDB 10.4+ (Laragon sudah menyediakan PHP, Composer, dan MySQL)

## Menjalankan di lokal (Windows + Laragon)

1. Clone repo ke `C:\laragon\www\sipta`.
2. Jalankan `composer install` di folder proyek.
3. Salin `.env.example` menjadi `.env`, lalu sesuaikan `DB_HOST`, `DB_PORT`, `DB_NAME`,
   `DB_USER`, `DB_PASS`, dan `APP_URL` (mis. `http://sipta.test`).
4. Impor database: `mysql -u root < database/sipta.sql` (atau lewat HeidiSQL/phpMyAdmin).
   Skema membuat database `sipta` beserta 8 tabel.
5. Buat akun admin lewat terminal:
   `php scripts/buat-admin.php "Nama Admin" admin@contoh.ac.id passwordkuat`
   (akun admin tidak dibuat lewat halaman registrasi).
6. Arahkan web server ke folder `public/`:
   Laragon -> Menu -> Apache -> `DocumentRoot` ke `C:\laragon\www\sipta\public`,
   atau pakai virtual host otomatis Laragon.
7. Buka `APP_URL` di browser (mis. `http://sipta.test`).

Folder `storage/uploads/surat` dan `storage/uploads/bukti` dipakai untuk menyimpan berkas
unggahan. Isinya tidak masuk git.

## Akun

- Mahasiswa mendaftar sendiri lewat `/register`.
- Admin dibuat lewat `scripts/buat-admin.php` seperti langkah 5 di atas.
- Login di `/login` bisa memakai email atau NIM.

## Cek kode

```bash
composer lint      # cek sintaks semua file PHP
composer cek-rute  # cocokkan rute dengan controller yang ada
composer cs        # cek gaya kode PSR-12 (PHP_CodeSniffer, aturan di phpcs.xml)
composer cs-fix    # perbaiki gaya kode otomatis
composer cek       # lint + cek-rute + cs sekaligus
```

`composer cs` dan `composer cs-fix` memakai `squizlabs/php_codesniffer` dari `require-dev`,
jadi butuh `composer install` dulu. File `views/*.php` hanya kena `composer lint`.

## Struktur folder

```
public/           index.php (front controller), assets/css, assets/js
routes/           web.php + satu file rute per area kerja
src/Core/         Router, Request, View, Session, Auth, Csrf, Validator, FileUpload, Database
src/Middleware/   auth, guest, role
src/Models/       satu kelas per tabel (PDO, prepared statement)
src/Controllers/  AuthController, BerkasController, Mahasiswa/, Admin/
src/Services/     BiayaService (jenis hari & tarif), JadwalService (cek bentrok), RiwayatService
views/            layouts/, partials/, auth/, mahasiswa/, admin/, errors/
database/         sipta.sql (skema + data awal)
storage/uploads/  surat/ dan bukti/ (tidak masuk git)
scripts/          buat-admin.php, cek-rute.php, lint.php
phpcs.xml         aturan gaya kode PSR-12
```

Alur request: `public/index.php` -> `routes/*.php` -> Controller -> Model/Service -> `views/`.

Rute per area kerja: `routes/akun-master.php` (akun dan data master),
`routes/peminjaman.php` (katalog, pengajuan, permohonan, penyerahan/pengembalian),
`routes/status-pembayaran.php` (status, riwayat, pembayaran, verifikasi, berkas).

## Keamanan

- Query lewat Model memakai prepared statement PDO.
- Password disimpan dengan `password_hash`.
- Output di view di-escape dengan `e()`.
- Setiap form POST memakai `csrf_field()`.
- Unggah file lewat `FileUpload` (cek ekstensi, MIME, ukuran).
- Berkas unggahan hanya bisa diambil lewat `/berkas/...` dan dicek pemiliknya (admin atau
  pemilik berkas). Mahasiswa hanya bisa melihat data miliknya sendiri.

## Kontribusi

- Kerja di branch fitur (`feat/<nama>-<fitur>`), bukan di `main` atau `develop`.
- File milik anggota lain jangan diedit tanpa koordinasi. Pembagian kerja dan kepemilikan
  file ada di [AGENTS.md](AGENTS.md).
- Sebelum commit: `composer cek` harus bersih dan fitur dicoba di browser.
- Folder `laporan/` berisi draf laporan dan file soal, sudah diabaikan lewat `.gitignore`.

## Anggota kelompok (C09)

- Natasya - Akun dan Data Master
- Carissa - Peminjaman dan Permohonan
- Riski (lead) - Status dan Pembayaran, infrastruktur
