<?php
namespace App\Controllers;

use App\Models\AnggotaModel;

class AnggotaController extends BaseController
{
    public function index()
    {
        return view('anggota/index', [
            'title'       => 'Kelola Anggota - KOMIKVERSE',
            'anggotaList' => (new AnggotaModel())->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('anggota/create', ['title' => 'Tambah Anggota - KOMIKVERSE']);
    }

    public function store()
    {
        $rules = [
            'kode_anggota' => 'required|max_length[20]|is_unique[anggota.kode_anggota]',
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'email'        => 'required|valid_email|is_unique[anggota.email]',
            'no_hp'        => 'required|max_length[20]',
            'alamat'       => 'required',
            'status'       => 'required|in_list[aktif,nonaktif]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new AnggotaModel())->insert([
            'kode_anggota'   => strtoupper((string) $this->request->getPost('kode_anggota')),
            'nama_lengkap'   => $this->request->getPost('nama_lengkap'),
            'email'          => $this->request->getPost('email'),
            'no_hp'          => $this->request->getPost('no_hp'),
            'alamat'         => $this->request->getPost('alamat'),
            'tanggal_daftar' => date('Y-m-d'),
            'status'         => $this->request->getPost('status'),
        ]);

        return redirect()->to('/anggota')->with('success', 'Anggota baru berhasil didaftarkan.');
    }

    public function edit(int $id)
    {
        $anggota = (new AnggotaModel())->find($id);
        if (! $anggota) {
            return redirect()->to('/anggota')->with('error', 'Data anggota tidak ditemukan.');
        }
        return view('anggota/edit', ['title' => 'Edit Anggota - KOMIKVERSE', 'anggota' => $anggota]);
    }

    public function update(int $id)
    {
        $rules = [
            'kode_anggota' => "required|max_length[20]|is_unique[anggota.kode_anggota,id,{$id}]",
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'email'        => "required|valid_email|is_unique[anggota.email,id,{$id}]",
            'no_hp'        => 'required|max_length[20]',
            'alamat'       => 'required',
            'status'       => 'required|in_list[aktif,nonaktif]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new AnggotaModel())->update($id, [
            'kode_anggota' => strtoupper((string) $this->request->getPost('kode_anggota')),
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'email'        => $this->request->getPost('email'),
            'no_hp'        => $this->request->getPost('no_hp'),
            'alamat'       => $this->request->getPost('alamat'),
            'status'       => $this->request->getPost('status'),
        ]);

        return redirect()->to('/anggota')->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        (new AnggotaModel())->delete($id);
        return redirect()->to('/anggota')->with('success', 'Data anggota berhasil dihapus.');
    }
}
