<?php
namespace App\Models;

use CodeIgniter\Model;

class KomikModel extends Model
{
    protected $table            = 'komik';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'kode_komik', 'judul', 'penulis', 'penerbit', 'tahun_terbit',
        'volume', 'genre_id', 'stok_total', 'stok_tersedia', 'rak_lokasi',
        'sinopsis', 'cover', 'is_hot',
    ];

    public function getKomikWithGenre(
        ?string $keyword = null,
        ?int $genreId = null,
        ?bool $onlyHot = null,
        ?bool $onlyAvailable = null,
        ?string $sort = null,
        ?int $year = null
    ): array {
        $builder = $this->select('komik.*, genres.nama_genre')
            ->join('genres', 'genres.id = komik.genre_id', 'left');

        if ($keyword) {
            $builder->groupStart()
                ->like('komik.judul', $keyword)
                ->orLike('komik.penulis', $keyword)
                ->orLike('komik.penerbit', $keyword)
                ->orLike('komik.kode_komik', $keyword)
                ->groupEnd();
        }

        if ($genreId) {
            $builder->where('komik.genre_id', $genreId);
        }

        if ($onlyHot) {
            $builder->where('komik.is_hot', 1);
        }

        if ($onlyAvailable) {
            $builder->where('komik.stok_tersedia >', 0);
        }

        if ($year) {
            $builder->where('komik.tahun_terbit', $year);
        }

        switch ($sort) {
            case 'judul_asc':
                $builder->orderBy('komik.judul', 'ASC');
                break;
            case 'judul_desc':
                $builder->orderBy('komik.judul', 'DESC');
                break;
            case 'tahun_desc':
                $builder->orderBy('komik.tahun_terbit', 'DESC')->orderBy('komik.judul', 'ASC');
                break;
            case 'stok_desc':
                $builder->orderBy('komik.stok_tersedia', 'DESC')->orderBy('komik.judul', 'ASC');
                break;
            default:
                $builder->orderBy('komik.created_at', 'DESC')->orderBy('komik.id', 'DESC');
                break;
        }

        return $builder->findAll();
    }

    public function getRandomKomik(): ?array
    {
        return $this->orderBy('RAND()')->first();
    }

    public function findWithGenre(int $id): ?array
    {
        return $this->select('komik.*, genres.nama_genre')
            ->join('genres', 'genres.id = komik.genre_id', 'left')
            ->where('komik.id', $id)
            ->first();
    }

    public function getHotKomik(int $limit = 12): array
    {
        return $this->select('komik.*, genres.nama_genre')
            ->join('genres', 'genres.id = komik.genre_id', 'left')
            ->where('komik.is_hot', 1)
            ->orderBy('komik.updated_at', 'DESC')
            ->orderBy('komik.id', 'DESC')
            ->limit($limit)
            ->findAll();
    }
}
