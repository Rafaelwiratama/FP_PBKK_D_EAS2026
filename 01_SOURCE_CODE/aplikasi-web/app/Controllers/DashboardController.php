<?php
namespace App\Controllers;

use App\Models\AnggotaModel;
use App\Models\GenreModel;
use App\Models\KomikModel;
use App\Models\PeminjamanModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $komikModel      = new KomikModel();
        $genreModel      = new GenreModel();
        $anggotaModel    = new AnggotaModel();
        $peminjamanModel = new PeminjamanModel();

        $dendaRow = $peminjamanModel->selectSum('total_denda')->first();
        $stokRow  = (new KomikModel())->selectSum('stok_total')->selectSum('stok_tersedia')->first();

        $statusCounts = [
            'menunggu'     => (new PeminjamanModel())->where('status', 'menunggu')->countAllResults(),
            'dipinjam'     => (new PeminjamanModel())->where('status', 'dipinjam')->countAllResults(),
            'terlambat'    => (new PeminjamanModel())->where('status', 'terlambat')->countAllResults(),
            'dikembalikan' => (new PeminjamanModel())->where('status', 'dikembalikan')->countAllResults(),
            'ditolak'      => (new PeminjamanModel())->where('status', 'ditolak')->countAllResults(),
        ];

        $lowStockKomik = (new KomikModel())
            ->select('komik.*, genres.nama_genre')
            ->join('genres', 'genres.id = komik.genre_id', 'left')
            ->orderBy('komik.stok_tersedia', 'ASC')
            ->orderBy('komik.judul', 'ASC')
            ->limit(5)
            ->findAll();

        $myLoans = [];
        if (session()->get('user_role') === 'anggota') {
            $anggota = (new AnggotaModel())->where('user_id', session()->get('user_id'))->first();
            if ($anggota) {
                $myLoans = (new PeminjamanModel())
                    ->where('anggota_id', $anggota['id'])
                    ->orderBy('id', 'DESC')
                    ->limit(5)
                    ->findAll();
            }
        }

        return view('dashboard/index', [
            'title'             => 'Dashboard - KOMIKVERSE',
            'totalKomik'        => $komikModel->countAllResults(),
            'totalEksemplar'    => (int) ($stokRow['stok_total'] ?? 0),
            'stokTersediaTotal' => (int) ($stokRow['stok_tersedia'] ?? 0),
            'totalHotKomik'     => (new KomikModel())->where('is_hot', 1)->countAllResults(),
            'totalAnggota'      => $anggotaModel->where('status', 'aktif')->countAllResults(),
            'sedangDipinjam'    => $statusCounts['dipinjam'] + $statusCounts['terlambat'],
            'pendingVerifikasi' => $statusCounts['menunggu'],
            'totalDenda'        => (int) ($dendaRow['total_denda'] ?? 0),
            'statusCounts'      => $statusCounts,
            'genreStats'        => $genreModel->getWithKomikCount(),
            'recentLoans'       => array_slice($peminjamanModel->getAllWithRelations(), 0, 6),
            'hotKomik'          => (new KomikModel())->getHotKomik(6),
            'lowStockKomik'     => $lowStockKomik,
            'myLoans'           => $myLoans,
        ]);
    }
}
