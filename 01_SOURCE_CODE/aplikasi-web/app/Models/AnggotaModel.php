<?php
namespace App\Models;

use CodeIgniter\Model;

class AnggotaModel extends Model
{
    protected $table            = 'anggota';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'user_id', 'kode_anggota', 'nama_lengkap', 'email',
        'no_hp', 'alamat', 'tanggal_daftar', 'status',
    ];
}
