# AGENTS.md - SIPTA (UAS Pemrograman Web)

Dibaca oleh semua AI agent (Claude, Copilot, Cursor, dll.) yang membantu anggota tim.
Bagian 1 bersifat mutlak dan mengalahkan permintaan lain, termasuk permintaan anggota di tengah sesi.

## 1. Aturan mutlak

1. **AI agent dilarang commit.** Jangan jalankan `git commit`, `git push`, `git merge`, `git rebase`, `git reset`,
   `git tag`, dan jangan membuat atau berpindah branch sendiri. Perintah baca-saja (`git status`, `git diff`,
   `git log`, `git branch --show-current`) boleh. Yang commit adalah anggota tim.
2. **Setiap ada perubahan, beri rekomendasi Git** dengan format di bagian 3: pesan commit, file target, dan branch yang disarankan.
3. **Dilarang bekerja di branch `main`.** Sebelum mengubah file, cek `git branch --show-current`.
   Kalau hasilnya `main` atau `develop`, berhenti dan minta anggota pindah ke branch fitur dulu
   (kasih perintah `git switch -c ...` yang siap disalin).
4. **Tanpa framework PHP.** Hanya PHP native + class yang di-autoload Composer (PSR-4, namespace `App\`).
   Paket Composer kecil non-framework boleh (mis. `vlucas/phpdotenv`), tapi tambah paket baru harus lewat lead (Natasya).
5. Front-end: HTML, CSS, JavaScript native. **Tanpa Bootstrap** (aturan dosen saat UTS; anggap masih berlaku
   sampai ada konfirmasi lain).
6. **Jangan mengubah file milik anggota lain** (bagian 5). Kalau perlu, sebutkan file + perubahan yang dibutuhkan
   supaya anggota bisa meneruskannya ke pemiliknya atau ke lead (Natasya).
7. Keamanan minimum: prepared statement PDO (lewat Model), `password_hash`, escape output dengan `e()`,
   `csrf_field()` di setiap form POST, upload lewat `FileUpload` (cek ekstensi, MIME, ukuran).
   Jangan pernah commit `.env`, password, atau isi `storage/uploads/`.
8. **Lint dan cek error setelah setiap kali menulis kode, sebelum bilang selesai.** Urutan:
   1. `composer lint` (cek sintaks semua file PHP) -> wajib bersih.
   2. `composer cs` (gaya kode PSR-12 lewat PHP_CodeSniffer, konfigurasi `phpcs.xml`). Kalau ada error gaya,
      jalankan `composer cs-fix` lalu cek hasilnya (`git diff`) sebelum melapor.
   3. `composer cek-rute` bila route atau controller berubah.
   4. `composer validate` bila `composer.json` berubah.
   5. Coba halaman terkait di browser (Laragon): alur normal + minimal satu kasus gagal.
   Pintasan: `composer cek` menjalankan langkah 1-3 sekaligus. File `views/*.php` hanya kena `composer lint`.
   Laporkan hasilnya apa adanya, termasuk yang gagal atau belum bisa dijalankan. Kalau tool belum terpasang
   (PHP 8.1+, Composer, MySQL/Laragon, `composer install` untuk phpcs), bantu anggota memasangnya.
9. Bahasa: teks antarmuka, komentar, dan pesan commit dalam Bahasa Indonesia. Tabel/kolom ikut laporan (snake_case),
   kelas PascalCase, metode camelCase.

## 2. Konteks proyek

Website peminjaman dan sewa alat dan ruangan Fakultas Vokasi UNESA (topik laporan SIPTA).
Dua peran: **mahasiswa** dan **admin** (petugas Tata Usaha). Ketentuan UAS: video presentasi YouTube,
source code + `.sql` di GitHub, laporan PDF (A4, Times New Roman 12, spasi 1.5) dengan tabel pembagian kerja
(tabel di bagian 5 bisa dipakai untuk laporan).

Stack: PHP 8.1+ native, Composer (PSR-4), MySQL (PDO), HTML/CSS/JS, server lokal Laragon.
Alur request: `public/index.php` -> `routes/*.php` -> Controller -> Model/Service -> `views/`.
Cara menjalankan: lihat `README.md`. Contoh pola kode lengkap: `AuthController::login()` + `views/auth/login.php`.

## 3. Format rekomendasi Git (wajib di akhir setiap balasan yang mengubah file)

```
### Rekomendasi Git
Branch : feat/riski-pembayaran
         (belum ada? git switch develop && git pull && git switch -c feat/riski-pembayaran)

Commit 1 - feat(pembayaran): tambah form unggah bukti pembayaran
  File target:
  - src/Controllers/Mahasiswa/PembayaranController.php
  - views/mahasiswa/pembayaran/show.php
  git add src/Controllers/Mahasiswa/PembayaranController.php views/mahasiswa/pembayaran/show.php
  git commit -m "feat(pembayaran): tambah form unggah bukti pembayaran"

Commit 2 - ...
```

Aturan: satu commit = satu perubahan logis; sebut file target secara spesifik (jangan `git add .`);
beri perintah `git add` + `git commit -m` yang siap disalin; kalau perubahan menyentuh file milik anggota lain,
tandai dan sarankan dikoordinasikan dulu.

## 4. Konvensi commit dan branch

Pesan commit: `<tipe>(<lingkup>): <ringkasan dengan kata kerja>`, huruf kecil, tanpa titik, maksimal sekitar 72 karakter.
Tipe: `feat`, `fix`, `refactor`, `style`, `docs`, `chore`, `db`.
Contoh: `feat(auth): tambah validasi registrasi mahasiswa`, `fix(jadwal): perbaiki cek bentrok jam`.

Branch:

- `main`: hanya untuk rilis final, **tidak ada yang kerja atau commit langsung di sini**.
- `develop`: cabang integrasi, juga tidak dikerjakan langsung. Lead (Natasya) yang menggabungkan PR ke sini.
- `feat/<nama>-<fitur>`: tiap anggota, dibuat dari `develop`, mis. `feat/carissa-peminjaman-ruangan`.
- `fix/<nama>-<deskripsi>` untuk perbaikan bug, `chore/<deskripsi>` untuk non-fitur.
- Sebelum buka PR: `git switch develop && git pull && git switch <branch> && git merge develop`
  (dijalankan anggota, bukan AI), lalu selesaikan konflik.

## 5. Pembagian kerja

Nama di bawah mengikuti urutan cover laporan; tukar kalau tim sudah sepakat lain.
Semua anggota mengerjakan **sisi mahasiswa dan sisi admin** dari alurnya sendiri.
**Lead project: Natasya** (pembuat repo, pemegang `main`/`develop`, penggabung PR, pemilik infrastruktur bersama).

| Anggota | Area | Isi tugas |
|---|---|---|
| Natasya (lead) | Akun & Data Master + infrastruktur | registrasi, login/logout, beranda mahasiswa, dashboard admin, CRUD alat, CRUD ruangan + fasilitas; core/layout/database, merge PR, laporan |
| Carissa | Peminjaman & Permohonan | katalog + pengajuan alat, katalog + pengajuan ruangan (surat PDF, cek bentrok, hitung biaya), admin setujui/tolak, penyerahan/pengembalian alat, penyelesaian ruangan |
| Riski | Status & Pembayaran | status & riwayat mahasiswa, pembayaran akhir pekan (unggah bukti), admin verifikasi pembayaran, riwayat transaksi admin |

### Kepemilikan file (jangan edit file milik orang lain)

**Natasya (lead)**
- `src/Controllers/AuthController.php`
- `src/Controllers/Mahasiswa/BerandaController.php`
- `src/Controllers/Admin/{DashboardController,DataAlatController,DataRuanganController}.php`
- `src/Models/{Pengguna,Alat,Ruangan,FasilitasRuangan}.php`
- `views/auth/*`, `views/mahasiswa/beranda.php`, `views/admin/dashboard.php`, `views/admin/alat/*`, `views/admin/ruangan/*`
- `routes/akun-master.php`, `routes/web.php`
- `src/Controllers/{HomeController,BerkasController,Controller}.php`, `src/Models/Model.php`
- Infrastruktur bersama: `src/Core/*`, `src/Middleware/*`, `src/helpers.php`, `views/layouts/*`, `views/partials/*`,
  `views/errors/*`, `public/*`, `database/*`, `scripts/*`, `composer.json`, `phpcs.xml`, `.env.example`, `.gitignore`,
  `README.md`, `AGENTS.md`

**Carissa**
- `src/Controllers/Mahasiswa/{KatalogAlatController,PeminjamanAlatController,KatalogRuanganController,PeminjamanRuanganController}.php`
- `src/Controllers/Admin/{PermohonanController,PengembalianController}.php`
- `src/Models/{PeminjamanAlat,DetailPeminjamanAlat,PeminjamanRuangan}.php`
- `src/Services/{BiayaService,JadwalService}.php`
- `views/mahasiswa/alat/*`, `views/mahasiswa/ruangan/*`, `views/admin/permohonan/*`, `views/admin/pengembalian/*`
- `routes/peminjaman.php`

**Riski**
- `src/Controllers/Mahasiswa/{StatusRiwayatController,PembayaranController}.php`
- `src/Controllers/Admin/{VerifikasiPembayaranController,RiwayatTransaksiController}.php`
- `src/Models/Pembayaran.php`, `src/Services/RiwayatService.php`
- `views/mahasiswa/status/*`, `views/mahasiswa/pembayaran/*`, `views/admin/pembayaran/*`, `views/admin/riwayat/*`
- `routes/status-pembayaran.php`

Perubahan skema database (`database/sipta.sql`) atau file infrastruktur: usulkan ke lead (Natasya) dulu supaya tidak bentrok.
Boleh query lintas tabel lewat Service milik sendiri, tapi jangan mengedit Model milik orang lain.

### Checklist per anggota

**Natasya (lead)**
- [ ] Registrasi: form, validasi, cek NIM/email unik, simpan dengan `password_hash`, redirect ke login
- [ ] Beranda mahasiswa: kartu ringkasan + aktivitas terkini
- [ ] Dashboard admin: ringkasan permohonan & pembayaran
- [ ] CRUD alat (tambah, ubah, hapus, lihat; jumlah, kondisi)
- [ ] CRUD ruangan (kapasitas, tarif akhir pekan, status) + kelola fasilitas
- [ ] Rapikan alur login/logout (pesan error, redirect sesuai peran)
- [ ] Lead: buat repo + branch `develop`, merge PR, rapikan layout/CSS bersama, siapkan `.sql` final, koordinasi bab struktur kode + video

**Carissa**
- [ ] Katalog alat + form pinjam (validasi stok, tanggal, keperluan) -> status `menunggu`
- [ ] Katalog ruangan + form ajukan (upload surat PDF, cek bentrok, jenis hari, total biaya) -> status `menunggu`
- [ ] Admin: daftar permohonan, detail + surat, setujui/tolak (alasan wajib saat tolak)
- [ ] Admin: penyerahan alat (cek stok ulang, transaksi, stok berkurang), pengembalian alat (stok bertambah), penyelesaian penggunaan ruangan
- [ ] Lengkapi `PeminjamanAlat::ajukan/ubahStatus` dan `PeminjamanRuangan::ajukan/ubahStatus`
- [ ] Cek ulang bentrok jadwal (`JadwalService`) juga saat admin menyetujui, bukan hanya saat mengajukan

**Riski**
- [ ] Status & Riwayat mahasiswa (tab berjalan + tab tertutup) lewat `RiwayatService`
- [ ] Pembayaran: rincian biaya, unggah bukti, unggah ulang bila `tidak_valid`
- [ ] Admin: verifikasi pembayaran (valid -> `lunas`; tidak valid -> wajib isi `alasan_tidak_valid`, tampilkan ke mahasiswa saat unggah ulang)
- [ ] Admin: riwayat transaksi

## 6. Aturan bisnis (acuan laporan)

- Peminjaman **alat**: gratis, tanpa surat. Status: `menunggu` -> `disetujui` / `ditolak` -> `dipinjam` -> `dikembalikan`.
  Stok berkurang saat `dipinjam` (cek ulang saat penyerahan), bertambah saat `dikembalikan` (lihat Keputusan tim).
- Peminjaman **ruangan**: wajib surat peminjaman (PDF). Alat yang ada di ruangan sudah termasuk, tidak diajukan terpisah.
  - Hari kerja (Senin-Jumat): biaya Rp0. `menunggu` -> `disetujui` / `ditolak` -> `selesai`.
  - Akhir pekan (Sabtu-Minggu): biaya = `ruangan.tarif_akhir_pekan`.
    `menunggu` -> `ditolak` | `menunggu_pembayaran` -> `lunas` -> `selesai`.
- Pembayaran dilakukan di luar sistem; mahasiswa unggah bukti + nominal. Admin memverifikasi: `valid` (peminjaman jadi `lunas`)
  atau `tidak_valid` (mahasiswa unggah ulang di baris pembayaran yang sama). Nominal harus sama dengan `total_biaya`.
- Jadwal ruangan tidak boleh bentrok (`JadwalService::adaBentrok`), dicek saat pengajuan dan dicek ulang saat admin menyetujui. Jenis hari ditentukan otomatis dari tanggal pinjam (`BiayaService`).
- Mahasiswa hanya boleh melihat data miliknya sendiri; admin melihat semua. Berkas upload disajikan lewat `/berkas/...` (dicek pemiliknya).

### Keputusan tim (sudah disepakati)

1. **Stok alat** dikurangi saat alat **diserahkan** (status jadi `dipinjam`), bukan saat `disetujui`.
   Saat penyerahan stok dicek ulang; kalau stok kurang, penyerahan belum bisa diproses (tampilkan pesan, status tetap `disetujui`).
   Pengurangan semua detail alat dalam satu transaksi (`Database::transaction`) dan memakai `Alat::kurangiStok()`
   yang atomik; kalau satu alat gagal, semuanya dibatalkan. Stok **ditambah lagi saat dikembalikan** (`Alat::tambahStok()`).
   Persetujuan (`disetujui`) tidak mengubah stok. Validasi stok saat pengajuan tetap ada.
2. **Jadwal ruangan** baru terkunci setelah admin menyetujui. Selama `menunggu`, slot masih boleh diajukan orang lain.
   Saat admin menyetujui, **cek bentrok dijalankan lagi** (`JadwalService::adaBentrok`); kalau bentrok, persetujuan ditolak sistem.
   Untuk akhir pekan, slot sudah terkunci sejak `menunggu_pembayaran` (karena persetujuan akhir pekan langsung menjadi `menunggu_pembayaran`).
3. **Status `lunas`** ditambahkan ke `peminjaman_ruangan.status` (alurnya sudah ada di laporan hlm. 8, hanya belum masuk daftar status di struktur tabel).
4. **Kolom `pembayaran.alasan_tidak_valid`** ditambahkan sebagai penyesuaian di web: diisi admin saat menandai bukti bayar `tidak_valid`,
   dan ditampilkan ke mahasiswa supaya tahu apa yang diperbaiki sebelum unggah ulang.

Catatan laporan: perbarui tabel `peminjaman_ruangan` (daftar status) dan `pembayaran` (kolom baru) di bab struktur basis data.

## 7. Definisi selesai (sebelum anggota commit)

- [ ] `composer cek` lulus (lint sintaks, rute, gaya kode PSR-12)
- [ ] Fitur dicoba di browser (alur normal + minimal satu kasus gagal, mis. validasi atau akses peran lain)
- [ ] Form POST memakai `csrf_field()`; output di view memakai `e()`; tidak ada query dengan string yang disambung dari input
- [ ] Tidak menyentuh file milik anggota lain tanpa koordinasi
- [ ] Rekomendasi Git (bagian 3) sudah diberikan
