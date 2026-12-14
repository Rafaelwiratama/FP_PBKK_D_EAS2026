<?php
namespace App\Models;

use CodeIgniter\Model;

class GenreModel extends Model
{
    protected $table            = 'genres';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = ['nama_genre', 'slug', 'deskripsi'];

    public function getWithKomikCount(): array
    {
        return $this->select('genres.*, COUNT(komik.id) AS total_komik')
            ->join('komik', 'komik.genre_id = genres.id', 'left')
            ->groupBy('genres.id')
            ->orderBy('genres.nama_genre', 'ASC')
            ->findAll();
    }
}
