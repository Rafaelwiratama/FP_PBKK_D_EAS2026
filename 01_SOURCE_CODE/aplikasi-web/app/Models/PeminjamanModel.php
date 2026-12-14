<?php
namespace App\Models;

use CodeIgniter\Model;

class PeminjamanModel extends Model
{
    protected $table            = 'peminjaman';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'kode_pinjam', 'anggota_id', 'petugas_id', 'tanggal_pinjam',
        'tanggal_jatuh_tempo', 'tanggal_kembali', 'status', 'total_denda', 'catatan',
    ];

    public function getAllWithRelations(?string $status = null, ?string $dari = null, ?string $sampai = null): array
    {
        $builder = $this->select('peminjaman.*, anggota.kode_anggota, anggota.nama_lengkap AS nama_anggota, users.nama AS nama_petugas')
            ->join('anggota', 'anggota.id = peminjaman.anggota_id', 'left')
            ->join('users', 'users.id = peminjaman.petugas_id', 'left');

        if ($status && in_array($status, ['menunggu', 'dipinjam', 'dikembalikan', 'terlambat', 'ditolak'], true)) {
            $builder->where('peminjaman.status', $status);
        }
        if ($dari) {
            $builder->where('peminjaman.tanggal_pinjam >=', $dari);
        }
        if ($sampai) {
            $builder->where('peminjaman.tanggal_pinjam <=', $sampai);
        }

        return $builder->orderBy('peminjaman.id', 'DESC')->findAll();
    }

    public function findActiveLoanForMemberComic(int $anggotaId, int $komikId): ?array
    {
        return $this->select('peminjaman.*')
            ->join('detail_peminjaman', 'detail_peminjaman.peminjaman_id = peminjaman.id', 'inner')
            ->where('peminjaman.anggota_id', $anggotaId)
            ->where('detail_peminjaman.komik_id', $komikId)
            ->whereIn('peminjaman.status', ['menunggu', 'dipinjam', 'terlambat'])
            ->orderBy('peminjaman.id', 'DESC')
            ->first();
    }

    public function findWithRelations(int $id): ?array
    {
        return $this->select('peminjaman.*, anggota.kode_anggota, anggota.nama_lengkap AS nama_anggota, anggota.no_hp, users.nama AS nama_petugas')
            ->join('anggota', 'anggota.id = peminjaman.anggota_id', 'left')
            ->join('users', 'users.id = peminjaman.petugas_id', 'left')
            ->where('peminjaman.id', $id)
            ->first();
    }
}
