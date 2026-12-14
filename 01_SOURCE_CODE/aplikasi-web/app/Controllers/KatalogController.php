<?php
namespace App\Controllers;

use App\Models\AnggotaModel;
use App\Models\GenreModel;
use App\Models\KomikModel;
use App\Models\PeminjamanModel;

class KatalogController extends BaseController
{
    public function index()
    {
        $komikModel = new KomikModel();
        $genreModel = new GenreModel();

        $keyword       = $this->request->getGet('q');
        $genreId       = $this->request->getGet('genre') ? (int) $this->request->getGet('genre') : null;
        $onlyHot       = $this->request->getGet('hot') === '1';
        $onlyAvailable = $this->request->getGet('stok') === 'tersedia';
        $year          = $this->request->getGet('tahun') ? (int) $this->request->getGet('tahun') : null;
        $sort          = (string) ($this->request->getGet('sort') ?? 'terbaru');

        $komikList  = $komikModel->getKomikWithGenre($keyword, $genreId, $onlyHot ?: null, $onlyAvailable ?: null, $sort, $year);
        $totalSemua = (new KomikModel())->countAllResults();

        return view('katalog/index', [
            'title'         => 'Katalog Komik - KOMIKVERSE',
            'hotKomik'      => $komikModel->getHotKomik(12),
            'komikList'     => $komikList,
            'totalSemua'    => $totalSemua,
            'genres'        => $genreModel->getWithKomikCount(),
            'keyword'       => $keyword,
            'selectedGenre' => $genreId,
            'onlyHot'       => $onlyHot,
            'onlyAvailable' => $onlyAvailable,
            'selectedYear'  => $year,
            'selectedSort'  => $sort,
        ]);
    }

    public function random()
    {
        $komik = (new KomikModel())->getRandomKomik();
        if (! $komik) {
            return redirect()->to('/katalog')->with('error', 'Belum ada komik di katalog.');
        }

        return redirect()->to('/katalog/' . $komik['id']);
    }

    public function detail(int $id)
    {
        $komik = (new KomikModel())->findWithGenre($id);
        if (! $komik) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Komik tidak ditemukan.');
        }

        $existingActiveLoan = null;
        if (session()->get('isLoggedIn') && session()->get('user_role') === 'anggota') {
            $anggota = (new AnggotaModel())->where('user_id', session()->get('user_id'))->first();
            if ($anggota) {
                $existingActiveLoan = (new PeminjamanModel())->findActiveLoanForMemberComic((int) $anggota['id'], $id);
            }
        }

        return view('katalog/detail', [
            'title'              => $komik['judul'] . ' - KOMIKVERSE',
            'komik'              => $komik,
            'existingActiveLoan' => $existingActiveLoan,
        ]);
    }
}
