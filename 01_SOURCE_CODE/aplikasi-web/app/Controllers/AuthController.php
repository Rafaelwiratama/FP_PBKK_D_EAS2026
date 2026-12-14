<?php
namespace App\Controllers;

use App\Models\AnggotaModel;
use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login', ['title' => 'Masuk - KOMIKVERSE']);
    }

    public function attemptLogin()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $user = $userModel->where('email', $this->request->getPost('email'))->first();

        if (! $user || ! password_verify((string) $this->request->getPost('password'), $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password tidak sesuai.');
        }

        if ($user['status'] !== 'aktif') {
            return redirect()->back()->with('error', 'Akun Anda sedang dinonaktifkan. Hubungi admin KOMIKVERSE.');
        }

        session()->set([
            'user_id'    => $user['id'],
            'user_nama'  => $user['nama'],
            'user_email' => $user['email'],
            'user_role'  => $user['role'],
            'isLoggedIn' => true,
        ]);

        return redirect()->to('/dashboard')->with('success', 'Selamat datang kembali, ' . $user['nama'] . '!');
    }

    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/register', ['title' => 'Daftar Anggota - KOMIKVERSE']);
    }

    public function attemptRegister()
    {
        $rules = [
            'nama'             => 'required|min_length[3]|max_length[100]',
            'email'            => 'required|valid_email|is_unique[users.email]',
            'no_hp'            => 'required|min_length[9]|max_length[20]',
            'alamat'           => 'required|min_length[5]',
            'password'         => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel    = new UserModel();
        $anggotaModel = new AnggotaModel();

        $userId = $userModel->insert([
            'nama'          => $this->request->getPost('nama'),
            'email'         => $this->request->getPost('email'),
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'          => 'anggota',
            'status'        => 'aktif',
        ]);

        $anggotaModel->insert([
            'user_id'        => $userId,
            'kode_anggota'   => 'AGT-' . date('Y') . '-' . str_pad((string) $userId, 3, '0', STR_PAD_LEFT),
            'nama_lengkap'   => $this->request->getPost('nama'),
            'email'          => $this->request->getPost('email'),
            'no_hp'          => $this->request->getPost('no_hp'),
            'alamat'         => $this->request->getPost('alamat'),
            'tanggal_daftar' => date('Y-m-d'),
            'status'         => 'aktif',
        ]);

        return redirect()->to('/login')->with('success', 'Pendaftaran berhasil! Silakan masuk dengan akun Anda.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah keluar dari KOMIKVERSE.');
    }
}
