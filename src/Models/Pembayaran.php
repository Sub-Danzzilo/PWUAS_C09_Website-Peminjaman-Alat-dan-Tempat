<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/**
 * Pemilik: Riski (Status & Pembayaran)
 */
final class Pembayaran extends Model
{
    protected static string $table = 'pembayaran';
    protected static string $primaryKey = 'id_pembayaran';

    /** @var string[] */
    protected static array $fillable = ['id_pinjam_ruangan', 'id_admin', 'jumlah_bayar', 'bukti_pembayaran', 'tgl_unggah', 'status_verifikasi', 'tgl_verifikasi', 'alasan_tidak_valid'];

    /** @return array<string, mixed>|null satu pembayaran per peminjaman ruangan */
    public function byPeminjaman(int $idPinjamRuangan): ?array
    {
        return $this->fetchOne(
            'SELECT * FROM pembayaran WHERE id_pinjam_ruangan = ?',
            [$idPinjamRuangan]
        );
    }

    /**
     * Detail peminjaman ruangan untuk halaman pembayaran mahasiswa
     * (gabungan peminjaman, ruangan, pengguna, dan pembayaran bila ada).
     *
     * @return array<string, mixed>|null
     */
    public function peminjamanLengkap(int $idPinjamRuangan): ?array
    {
        return $this->fetchOne(
            'SELECT pr.*, r.nama_ruangan, r.kapasitas, r.tarif_akhir_pekan, u.nama AS nama_pengguna,'
            . ' p.id_pembayaran, p.jumlah_bayar, p.bukti_pembayaran, p.tgl_unggah,'
            . ' p.status_verifikasi, p.tgl_verifikasi, p.alasan_tidak_valid'
            . ' FROM peminjaman_ruangan pr'
            . ' JOIN ruangan r ON r.id_ruangan = pr.id_ruangan'
            . ' JOIN pengguna u ON u.id_pengguna = pr.id_pengguna'
            . ' LEFT JOIN pembayaran p ON p.id_pinjam_ruangan = pr.id_pinjam_ruangan'
            . ' WHERE pr.id_pinjam_ruangan = ?',
            [$idPinjamRuangan]
        );
    }

    /**
     * Daftar pembayaran untuk admin, yang menunggu verifikasi tampil paling atas.
     *
     * @return array<int, array<string, mixed>>
     */
    public function daftarUntukAdmin(): array
    {
        return $this->fetchAll(
            'SELECT p.*, pr.id_pengguna, pr.tgl_pinjam, pr.jam_mulai, pr.jam_selesai, pr.keperluan,'
            . ' pr.total_biaya, pr.status AS status_peminjaman, r.nama_ruangan, u.nama AS nama_pengguna'
            . ' FROM pembayaran p'
            . ' JOIN peminjaman_ruangan pr ON pr.id_pinjam_ruangan = p.id_pinjam_ruangan'
            . ' JOIN ruangan r ON r.id_ruangan = pr.id_ruangan'
            . ' JOIN pengguna u ON u.id_pengguna = pr.id_pengguna'
            . " ORDER BY (p.status_verifikasi = 'menunggu') DESC, p.tgl_unggah DESC"
        );
    }

    /**
     * Simpan bukti pembayaran. Insert baris baru, atau timpa baris yang sama
     * bila status_verifikasi = tidak_valid (unggah ulang).
     *
     * @param array<string, mixed> $data
     */
    public function simpanBukti(array $data): int
    {
        $idPinjam = (int) ($data['id_pinjam_ruangan'] ?? 0);
        $lama = $this->byPeminjaman($idPinjam);

        if ($lama === null) {
            return $this->create([
                'id_pinjam_ruangan' => $idPinjam,
                'jumlah_bayar' => $data['jumlah_bayar'],
                'bukti_pembayaran' => $data['bukti_pembayaran'],
                'tgl_unggah' => date('Y-m-d H:i:s'),
                'status_verifikasi' => 'menunggu',
            ]);
        }

        if ($lama['status_verifikasi'] !== 'tidak_valid') {
            throw new \RuntimeException('Pembayaran untuk peminjaman ini sudah tercatat.');
        }

        $this->update((int) $lama['id_pembayaran'], [
            'id_admin' => null,
            'jumlah_bayar' => $data['jumlah_bayar'],
            'bukti_pembayaran' => $data['bukti_pembayaran'],
            'tgl_unggah' => date('Y-m-d H:i:s'),
            'status_verifikasi' => 'menunggu',
            'tgl_verifikasi' => null,
            'alasan_tidak_valid' => null,
        ]);

        return (int) $lama['id_pembayaran'];
    }

    /**
     * Verifikasi bukti pembayaran. Jika valid, peminjaman_ruangan.status jadi lunas.
     *
     * @throws \RuntimeException|\InvalidArgumentException pesan aman ditampilkan ke pengguna
     */
    public function verifikasi(int $idPembayaran, bool $valid, int $idAdmin, ?string $alasan = null): bool
    {
        $alasan = $alasan !== null ? trim($alasan) : null;

        if (!$valid && ($alasan === null || $alasan === '')) {
            throw new \InvalidArgumentException('Alasan tidak valid wajib diisi.');
        }

        return (bool) Database::transaction(static function (\PDO $pdo) use ($idPembayaran, $valid, $idAdmin, $alasan): bool {
            $st = $pdo->prepare('SELECT * FROM pembayaran WHERE id_pembayaran = ? FOR UPDATE');
            $st->execute([$idPembayaran]);
            $baris = $st->fetch();

            if ($baris === false) {
                return false;
            }
            if ($baris['status_verifikasi'] !== 'menunggu') {
                throw new \RuntimeException('Pembayaran ini sudah diverifikasi.');
            }

            $upd = $pdo->prepare(
                'UPDATE pembayaran'
                . ' SET status_verifikasi = ?, tgl_verifikasi = NOW(), id_admin = ?, alasan_tidak_valid = ?'
                . ' WHERE id_pembayaran = ?'
            );
            $upd->execute([
                $valid ? 'valid' : 'tidak_valid',
                $idAdmin,
                $valid ? null : $alasan,
                $idPembayaran,
            ]);

            if ($valid) {
                $updPinjam = $pdo->prepare(
                    "UPDATE peminjaman_ruangan SET status = 'lunas'"
                    . " WHERE id_pinjam_ruangan = ? AND status = 'menunggu_pembayaran'"
                );
                $updPinjam->execute([(int) $baris['id_pinjam_ruangan']]);

                if ($updPinjam->rowCount() === 0) {
                    throw new \RuntimeException('Status peminjaman tidak bisa diubah menjadi lunas.');
                }
            }

            return true;
        });
    }
}
