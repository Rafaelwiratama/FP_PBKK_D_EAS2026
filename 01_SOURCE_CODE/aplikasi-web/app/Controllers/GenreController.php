<?php
namespace App\Controllers;

use App\Models\GenreModel;

class GenreController extends BaseController
{
    public function index()
    {
        return view('genre/index', [
            'title'  => 'Kelola Genre Komik - KOMIKVERSE',
            'genres' => (new GenreModel())->getWithKomikCount(),
        ]);
    }

    public function create()
    {
        return view('genre/create', ['title' => 'Tambah Genre - KOMIKVERSE']);
    }

    public function store()
    {
        $rules = [
            'nama_genre' => 'required|min_length[2]|max_length[60]|is_unique[genres.nama_genre]',
            'deskripsi'  => 'permit_empty|max_length[500]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $nama = (string) $this->request->getPost('nama_genre');
        (new GenreModel())->insert([
            'nama_genre' => $nama,
            'slug'       => url_title($nama, '-', true),
            'deskripsi'  => $this->request->getPost('deskripsi'),
        ]);

        return redirect()->to('/genre')->with('success', 'Genre komik berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $genre = (new GenreModel())->find($id);
        if (! $genre) {
            return redirect()->to('/genre')->with('error', 'Genre tidak ditemukan.');
        }
        return view('genre/edit', ['title' => 'Edit Genre - KOMIKVERSE', 'genre' => $genre]);
    }

    public function update(int $id)
    {
        $rules = [
            'nama_genre' => "required|min_length[2]|max_length[60]|is_unique[genres.nama_genre,id,{$id}]",
            'deskripsi'  => 'permit_empty|max_length[500]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $nama = (string) $this->request->getPost('nama_genre');
        (new GenreModel())->update($id, [
            'nama_genre' => $nama,
            'slug'       => url_title($nama, '-', true),
            'deskripsi'  => $this->request->getPost('deskripsi'),
        ]);

        return redirect()->to('/genre')->with('success', 'Genre komik berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        (new GenreModel())->delete($id);
        return redirect()->to('/genre')->with('success', 'Genre komik berhasil dihapus.');
    }
}
