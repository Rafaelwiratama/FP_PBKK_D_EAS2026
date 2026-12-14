<?php
namespace App\Models;

use CodeIgniter\Model;

class DetailPeminjamanModel extends Model
{
    protected $table         = 'detail_peminjaman';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['peminjaman_id', 'komik_id', 'jumlah', 'kondisi_kembali'];

    public function getByPeminjaman(int $peminjamanId): array
    {
        return $this->select('detail_peminjaman.*, komik.kode_komik, komik.judul, komik.volume, komik.rak_lokasi')
            ->join('komik', 'komik.id = detail_peminjaman.komik_id', 'left')
            ->where('detail_peminjaman.peminjaman_id', $peminjamanId)
            ->findAll();
    }
}
