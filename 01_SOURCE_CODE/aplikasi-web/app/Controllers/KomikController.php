<?php
namespace App\Controllers;

use App\Models\GenreModel;
use App\Models\KomikModel;

class KomikController extends BaseController
{
    public function index()
    {
        $keyword = $this->request->getGet('q');
        $genreId = $this->request->getGet('genre') ? (int) $this->request->getGet('genre') : null;

        return view('komik/index', [
            'title'         => 'Kelola Data Komik - KOMIKVERSE',
            'komikList'     => (new KomikModel())->getKomikWithGenre($keyword, $genreId),
            'genres'        => (new GenreModel())->orderBy('nama_genre', 'ASC')->findAll(),
            'keyword'       => $keyword,
            'selectedGenre' => $genreId,
        ]);
    }

    public function create()
    {
        return view('komik/create', [
            'title'  => 'Tambah Komik - KOMIKVERSE',
            'genres' => (new GenreModel())->orderBy('nama_genre', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $isNewGenre = $this->request->getPost('genre_id') === '__new__';
        $rules      = [
            'kode_komik'   => 'required|max_length[20]|is_unique[komik.kode_komik]',
            'judul'        => 'required|min_length[2]|max_length[150]',
            'penulis'      => 'required|max_length[100]',
            'penerbit'     => 'required|max_length[100]',
            'tahun_terbit' => 'required|integer|greater_than[1950]|less_than_equal_to[2030]',
            'volume'       => 'required|max_length[20]',
            'genre_id'     => $isNewGenre ? 'required' : 'required|integer|is_not_unique[genres.id]',
            'stok_total'   => 'required|integer|greater_than_equal_to[0]',
            'rak_lokasi'   => 'required|max_length[30]',
            'cover'        => 'permit_empty|is_image[cover]|max_size[cover,2048]',
        ];

        if ($isNewGenre) {
            $rules['genre_baru'] = 'required|min_length[2]|max_length[60]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $genreId = $this->resolveGenreId();

        $coverName = null;
        $coverFile = $this->request->getFile('cover');
        if ($coverFile && $coverFile->isValid() && ! $coverFile->hasMoved()) {
            $uploadDir = FCPATH . 'uploads/covers';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }
            $coverName = $coverFile->getRandomName();
            $coverFile->move($uploadDir, $coverName);
        }

        $stok = (int) $this->request->getPost('stok_total');
        (new KomikModel())->insert([
            'kode_komik'    => strtoupper((string) $this->request->getPost('kode_komik')),
            'judul'         => $this->request->getPost('judul'),
            'penulis'       => $this->request->getPost('penulis'),
            'penerbit'      => $this->request->getPost('penerbit'),
            'tahun_terbit'  => $this->request->getPost('tahun_terbit'),
            'volume'        => $this->request->getPost('volume'),
            'genre_id'      => $genreId,
            'stok_total'    => $stok,
            'stok_tersedia' => $stok,
            'rak_lokasi'    => $this->request->getPost('rak_lokasi'),
            'sinopsis'      => $this->request->getPost('sinopsis'),
            'cover'         => $coverName,
            'is_hot'        => $this->request->getPost('is_hot') ? 1 : 0,
        ]);

        return redirect()->to('/komik')->with('success', 'Komik baru berhasil ditambahkan ke koleksi KOMIKVERSE.');
    }

    public function show(int $id)
    {
        $komik = (new KomikModel())->findWithGenre($id);
        if (! $komik) {
            return redirect()->to('/komik')->with('error', 'Data komik tidak ditemukan.');
        }
        return view('komik/show', ['title' => 'Detail Komik', 'komik' => $komik]);
    }

    public function edit(int $id)
    {
        $komik = (new KomikModel())->find($id);
        if (! $komik) {
            return redirect()->to('/komik')->with('error', 'Data komik tidak ditemukan.');
        }

        return view('komik/edit', [
            'title'  => 'Edit Komik - KOMIKVERSE',
            'komik'  => $komik,
            'genres' => (new GenreModel())->orderBy('nama_genre', 'ASC')->findAll(),
        ]);
    }

    public function update(int $id)
    {
        $komikModel = new KomikModel();
        $existing   = $komikModel->find($id);
        if (! $existing) {
            return redirect()->to('/komik')->with('error', 'Data komik tidak ditemukan.');
        }

        $isNewGenre = $this->request->getPost('genre_id') === '__new__';
        $rules      = [
            'kode_komik'    => "required|max_length[20]|is_unique[komik.kode_komik,id,{$id}]",
            'judul'         => 'required|min_length[2]|max_length[150]',
            'penulis'       => 'required|max_length[100]',
            'penerbit'      => 'required|max_length[100]',
            'tahun_terbit'  => 'required|integer',
            'volume'        => 'required|max_length[20]',
            'genre_id'      => $isNewGenre ? 'required' : 'required|integer|is_not_unique[genres.id]',
            'stok_total'    => 'required|integer|greater_than_equal_to[0]',
            'stok_tersedia' => 'required|integer|greater_than_equal_to[0]',
            'rak_lokasi'    => 'required|max_length[30]',
            'cover'         => 'permit_empty|is_image[cover]|max_size[cover,2048]',
        ];

        if ($isNewGenre) {
            $rules['genre_baru'] = 'required|min_length[2]|max_length[60]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $genreId = $this->resolveGenreId();

        $coverName = $existing['cover'];
        $coverFile = $this->request->getFile('cover');
        if ($coverFile && $coverFile->isValid() && ! $coverFile->hasMoved()) {
            $uploadDir = FCPATH . 'uploads/covers';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }
            $coverName = $coverFile->getRandomName();
            $coverFile->move($uploadDir, $coverName);
        }

        $komikModel->update($id, [
            'kode_komik'    => strtoupper((string) $this->request->getPost('kode_komik')),
            'judul'         => $this->request->getPost('judul'),
            'penulis'       => $this->request->getPost('penulis'),
            'penerbit'      => $this->request->getPost('penerbit'),
            'tahun_terbit'  => $this->request->getPost('tahun_terbit'),
            'volume'        => $this->request->getPost('volume'),
            'genre_id'      => $genreId,
            'stok_total'    => (int) $this->request->getPost('stok_total'),
            'stok_tersedia' => (int) $this->request->getPost('stok_tersedia'),
            'rak_lokasi'    => $this->request->getPost('rak_lokasi'),
            'sinopsis'      => $this->request->getPost('sinopsis'),
            'cover'         => $coverName,
            'is_hot'        => $this->request->getPost('is_hot') ? 1 : 0,
        ]);

        return redirect()->to('/komik')->with('success', 'Data komik berhasil diperbarui.');
    }

    public function toggleHot(int $id)
    {
        $komikModel = new KomikModel();
        $komik      = $komikModel->find($id);
        if (! $komik) {
            return redirect()->to('/komik')->with('error', 'Data komik tidak ditemukan.');
        }

        $newHot = empty($komik['is_hot']) ? 1 : 0;
        $komikModel->update($id, ['is_hot' => $newHot]);

        $msg = $newHot
            ? "Komik \"{$komik['judul']}\" ditandai sebagai Hot Comic."
            : "Komik \"{$komik['judul']}\" dihapus dari daftar Hot Comics.";

        return redirect()->to('/komik')->with('success', $msg);
    }

    public function delete(int $id)
    {
        (new KomikModel())->delete($id);
        return redirect()->to('/komik')->with('success', 'Data komik berhasil dihapus.');
    }

    private function resolveGenreId(): int
    {
        $selected = (string) $this->request->getPost('genre_id');
        if ($selected !== '__new__') {
            return (int) $selected;
        }

        $namaBaru   = trim((string) $this->request->getPost('genre_baru'));
        $slug       = url_title($namaBaru, '-', true) ?: ('genre-' . substr(md5($namaBaru), 0, 8));
        $genreModel = new GenreModel();

        $existing = $genreModel->groupStart()
            ->where('nama_genre', $namaBaru)
            ->orWhere('slug', $slug)
            ->groupEnd()
            ->first();

        if ($existing) {
            return (int) $existing['id'];
        }

        return (int) $genreModel->insert([
            'nama_genre' => $namaBaru,
            'slug'       => $slug,
            'deskripsi'  => 'Koleksi komik kategori ' . $namaBaru . '.',
        ], true);
    }
}
