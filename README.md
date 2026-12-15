# SIPTA - Sistem Peminjaman dan Sewa Alat dan Ruangan

UAS Pemrograman Web (D4 MI 2025, kelas C). Website peminjaman alat dan ruangan Fakultas Vokasi UNESA.
PHP native (tanpa framework) + class autoload Composer + MySQL + HTML/CSS/JavaScript.

> Anggota yang memakai AI agent: baca [AGENTS.md](AGENTS.md) dulu. Pembagian kerja dan aturan commit ada di sana.

## Menjalankan di lokal (Windows + Laragon)

1. Clone repo ke `C:\laragon\www\sipta`.
2. `composer install`
3. Salin `.env.example` menjadi `.env`, sesuaikan `DB_*` dan `APP_URL`.
4. Impor database: `mysql -u root < database/sipta.sql` (atau lewat HeidiSQL/phpMyAdmin).
5. Buat akun admin: `php scripts/buat-admin.php "Nama Admin" admin@contoh.ac.id passwordkuat`
6. Buka `http://sipta.test` (Laragon -> Menu -> Apache -> `DocumentRoot` ke folder `public`, atau pakai auto virtual host).
7. Cek kode: `composer cek` (lint sintaks, cek rute, gaya kode PSR-12). Perbaiki gaya otomatis: `composer cs-fix`

## Struktur

```
public/        index.php (front controller), assets/css, assets/js
src/Core/      Router, Request, View, Session, Auth, Csrf, Validator, FileUpload, Database
src/Middleware auth, guest, role
src/Models/    satu kelas per tabel (PDO, prepared statement)
src/Controllers/  Mahasiswa/, Admin/, AuthController, BerkasController
src/Services/  BiayaService, JadwalService, RiwayatService
routes/        web.php + satu file per area kerja
views/         layouts/, partials/, auth/, mahasiswa/, admin/, errors/
database/      sipta.sql
storage/uploads/  surat/ dan bukti/ (tidak masuk git)
scripts/       buat-admin.php, cek-rute.php, lint.php
phpcs.xml      aturan gaya kode (PSR-12)
```

## Akun

`login` bisa pakai email atau NIM. Mahasiswa daftar sendiri lewat `/register`; admin dibuat lewat skrip di atas.
