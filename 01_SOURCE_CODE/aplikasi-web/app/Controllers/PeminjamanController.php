<?php
namespace App\Controllers;

use App\Models\AnggotaModel;
use App\Models\DetailPeminjamanModel;
use App\Models\KomikModel;
use App\Models\PeminjamanModel;

class PeminjamanController extends BaseController
{
    private const DENDA_PER_HARI = 2000;

    public function index()
    {
        $status          = $this->request->getGet('status');
        $peminjamanModel = new PeminjamanModel();

        return view('peminjaman/index', [
            'title'          => 'Transaksi Peminjaman & Pengembalian - KOMIKVERSE',
            'peminjamanList' => $peminjamanModel->getAllWithRelations($status),
            'selectedStatus' => $status,
            'pendingCount'   => $peminjamanModel->where('status', 'menunggu')->countAllResults(),
        ]);
    }

    public function create()
    {
        return view('peminjaman/create', [
            'title'       => 'Buat Transaksi Peminjaman - KOMIKVERSE',
            'anggotaList' => (new AnggotaModel())->where('status', 'aktif')->findAll(),
            'komikList'   => (new KomikModel())->where('stok_tersedia >', 0)->orderBy('judul', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'anggota_id'          => 'required|integer',
            'tanggal_pinjam'      => 'required|valid_date',
            'tanggal_jatuh_tempo' => 'required|valid_date',
            'komik_id'            => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $komikIds = (array) $this->request->getPost('komik_id');
        $komikModel = new KomikModel();

        // Verifikasi stok seluruh komik yang dipilih
        foreach ($komikIds as $kid) {
            $komik = $komikModel->find((int) $kid);
            if (! $komik || (int) $komik['stok_tersedia'] < 1) {
                return redirect()->back()->withInput()->with('error', 'Stok komik tidak mencukupi untuk dipinjam.');
            }
        }

        $peminjamanModel = new PeminjamanModel();
        $detailModel     = new DetailPeminjamanModel();

        $kodePinjam = 'PJM-' . date('Ymd') . '-' . random_int(100, 999);
        $peminjamanId = $peminjamanModel->insert([
            'kode_pinjam'         => $kodePinjam,
            'anggota_id'          => (int) $this->request->getPost('anggota_id'),
            'petugas_id'          => (int) session()->get('user_id'),
            'tanggal_pinjam'      => $this->request->getPost('tanggal_pinjam'),
            'tanggal_jatuh_tempo' => $this->request->getPost('tanggal_jatuh_tempo'),
            'status'              => 'dipinjam',
            'total_denda'         => 0,
            'catatan'             => $this->request->getPost('catatan'),
        ]);

        foreach ($komikIds as $kid) {
            $detailModel->insert([
                'peminjaman_id'   => $peminjamanId,
                'komik_id'        => (int) $kid,
                'jumlah'          => 1,
                'kondisi_kembali' => 'baik',
            ]);
            $komik = $komikModel->find((int) $kid);
            $komikModel->update((int) $kid, [
                'stok_tersedia' => max(0, (int) $komik['stok_tersedia'] - 1),
            ]);
        }

        return redirect()->to('/peminjaman')->with('success', "Transaksi {$kodePinjam} berhasil dicatat dan stok diperbarui.");
    }

    public function detail(int $id)
    {
        $peminjaman = (new PeminjamanModel())->findWithRelations($id);
        if (! $peminjaman) {
            return redirect()->to('/peminjaman')->with('error', 'Data peminjaman tidak ditemukan.');
        }

        return view('peminjaman/detail', [
            'title'      => 'Detail Peminjaman ' . $peminjaman['kode_pinjam'],
            'peminjaman' => $peminjaman,
            'details'    => (new DetailPeminjamanModel())->getByPeminjaman($id),
        ]);
    }

    public function kembalikan(int $id)
    {
        $peminjamanModel = new PeminjamanModel();
        $detailModel     = new DetailPeminjamanModel();
        $komikModel      = new KomikModel();

        $peminjaman = $peminjamanModel->find($id);
        if (! $peminjaman || ! in_array($peminjaman['status'], ['dipinjam', 'terlambat'], true)) {
            return redirect()->to('/peminjaman')->with('error', 'Transaksi tidak valid atau belum berstatus dipinjam.');
        }

        $today      = date('Y-m-d');
        $jatuhTempo = strtotime($peminjaman['tanggal_jatuh_tempo']);
        $tglKembali = strtotime($today);
        $hariTelat  = $tglKembali > $jatuhTempo ? (int) floor(($tglKembali - $jatuhTempo) / 86400) : 0;
        $denda      = $hariTelat * self::DENDA_PER_HARI;

        $peminjamanModel->update($id, [
            'tanggal_kembali' => $today,
            'status'          => 'dikembalikan',
            'total_denda'     => $denda,
        ]);

        // Kembalikan stok komik
        foreach ($detailModel->where('peminjaman_id', $id)->findAll() as $item) {
            $komik = $komikModel->find((int) $item['komik_id']);
            if ($komik) {
                $komikModel->update((int) $item['komik_id'], [
                    'stok_tersedia' => min((int) $komik['stok_total'], (int) $komik['stok_tersedia'] + (int) $item['jumlah']),
                ]);
            }
        }

        $msg = $denda > 0
            ? 'Komik dikembalikan dengan keterlambatan ' . $hariTelat . ' hari (Denda Rp ' . number_format($denda, 0, ',', '.') . ').'
            : 'Komik berhasil dikembalikan tepat waktu tanpa denda.';

        return redirect()->to('/peminjaman/' . $id)->with('success', $msg);
    }

    public function ajukan(int $komikId)
    {
        if (session()->get('user_role') !== 'anggota') {
            return redirect()->to('/katalog/' . $komikId)->with('error', 'Pengajuan peminjaman mandiri hanya tersedia untuk akun Anggota.');
        }

        $anggota = (new AnggotaModel())->where('user_id', session()->get('user_id'))->first();
        if (! $anggota || $anggota['status'] !== 'aktif') {
            return redirect()->to('/katalog/' . $komikId)->with('error', 'Data keanggotaan Anda tidak ditemukan atau sedang nonaktif.');
        }

        $komik = (new KomikModel())->find($komikId);
        if (! $komik || (int) $komik['stok_tersedia'] < 1) {
            return redirect()->to('/katalog/' . $komikId)->with('error', 'Maaf, stok komik sedang tidak tersedia untuk diajukan.');
        }

        $peminjamanModel = new PeminjamanModel();
        if ($peminjamanModel->findActiveLoanForMemberComic((int) $anggota['id'], $komikId)) {
            return redirect()->to('/katalog/' . $komikId)->with('error', 'Anda sudah memiliki pengajuan atau peminjaman aktif untuk komik ini.');
        }

        $durasi = (int) ($this->request->getPost('durasi') ?: 7);
        if ($durasi < 1 || $durasi > 14) {
            $durasi = 7;
        }
        $catatan = trim((string) $this->request->getPost('catatan'));
        if (mb_strlen($catatan) > 500) {
            return redirect()->back()->withInput()->with('error', 'Catatan maksimal 500 karakter.');
        }

        $kodePinjam   = 'PJM-' . date('Ymd') . '-' . random_int(100, 999);
        $today        = date('Y-m-d');
        $jatuhTempo   = date('Y-m-d', strtotime("+{$durasi} days"));
        $peminjamanId = $peminjamanModel->insert([
            'kode_pinjam'         => $kodePinjam,
            'anggota_id'          => (int) $anggota['id'],
            'petugas_id'          => null,
            'tanggal_pinjam'      => $today,
            'tanggal_jatuh_tempo' => $jatuhTempo,
            'status'              => 'menunggu',
            'total_denda'         => 0,
            'catatan'             => $catatan !== '' ? $catatan : 'Pengajuan peminjaman mandiri oleh anggota',
        ]);

        (new DetailPeminjamanModel())->insert([
            'peminjaman_id'   => $peminjamanId,
            'komik_id'        => $komikId,
            'jumlah'          => 1,
            'kondisi_kembali' => 'baik',
        ]);

        return redirect()->to('/riwayat-pinjam')->with('success', "Pengajuan {$kodePinjam} berhasil dikirim! Menunggu verifikasi dari Petugas perpustakaan.");
    }

    public function setujui(int $id)
    {
        if (session()->get('user_role') !== 'petugas') {
            return redirect()->to('/peminjaman')->with('error', 'Verifikasi pengajuan peminjaman hanya boleh dilakukan oleh Petugas.');
        }

        $peminjamanModel = new PeminjamanModel();
        $detailModel     = new DetailPeminjamanModel();
        $komikModel      = new KomikModel();

        $peminjaman = $peminjamanModel->find($id);
        if (! $peminjaman || $peminjaman['status'] !== 'menunggu') {
            return redirect()->to('/peminjaman')->with('error', 'Pengajuan tidak ditemukan atau sudah diproses.');
        }

        $details = $detailModel->where('peminjaman_id', $id)->findAll();
        if (empty($details)) {
            return redirect()->to('/peminjaman/' . $id)->with('error', 'Detail komik pada pengajuan ini kosong.');
        }

        // Cek ulang ketersediaan stok seluruh komik sebelum disetujui
        foreach ($details as $item) {
            $komik = $komikModel->find((int) $item['komik_id']);
            if (! $komik || (int) $komik['stok_tersedia'] < (int) $item['jumlah']) {
                $judul = $komik['judul'] ?? ('#' . $item['komik_id']);
                return redirect()->to('/peminjaman/' . $id)->with('error', "Stok komik \"{$judul}\" tidak mencukupi untuk menyetujui pengajuan ini.");
            }
        }

        $durasiDetik = strtotime($peminjaman['tanggal_jatuh_tempo']) - strtotime($peminjaman['tanggal_pinjam']);
        $durasiHari  = max(1, (int) round($durasiDetik / 86400));
        $today       = date('Y-m-d');
        $jatuhTempo  = date('Y-m-d', strtotime("+{$durasiHari} days"));

        $peminjamanModel->update($id, [
            'petugas_id'          => (int) session()->get('user_id'),
            'tanggal_pinjam'      => $today,
            'tanggal_jatuh_tempo' => $jatuhTempo,
            'status'              => 'dipinjam',
        ]);

        foreach ($details as $item) {
            $komik = $komikModel->find((int) $item['komik_id']);
            $komikModel->update((int) $item['komik_id'], [
                'stok_tersedia' => max(0, (int) $komik['stok_tersedia'] - (int) $item['jumlah']),
            ]);
        }

        return redirect()->to('/peminjaman/' . $id)->with('success', "Pengajuan {$peminjaman['kode_pinjam']} disetujui oleh Petugas. Status kini dipinjam dan stok komik berkurang otomatis.");
    }

    public function tolak(int $id)
    {
        if (session()->get('user_role') !== 'petugas') {
            return redirect()->to('/peminjaman')->with('error', 'Penolakan pengajuan peminjaman hanya boleh dilakukan oleh Petugas.');
        }

        $peminjamanModel = new PeminjamanModel();
        $peminjaman      = $peminjamanModel->find($id);
        if (! $peminjaman || $peminjaman['status'] !== 'menunggu') {
            return redirect()->to('/peminjaman')->with('error', 'Pengajuan tidak ditemukan atau sudah diproses.');
        }

        $alasan  = trim((string) $this->request->getPost('alasan_tolak'));
        $catatan = $alasan !== ''
            ? 'Ditolak oleh petugas: ' . $alasan
            : 'Pengajuan ditolak oleh petugas.';

        $peminjamanModel->update($id, [
            'petugas_id' => (int) session()->get('user_id'),
            'status'     => 'ditolak',
            'catatan'    => $catatan,
        ]);

        return redirect()->to('/peminjaman')->with('success', "Pengajuan {$peminjaman['kode_pinjam']} telah ditolak.");
    }

    public function batalkanPengajuan(int $id)
    {
        $anggota = (new AnggotaModel())->where('user_id', session()->get('user_id'))->first();
        if (! $anggota) {
            return redirect()->to('/riwayat-pinjam')->with('error', 'Data anggota tidak ditemukan.');
        }

        $peminjamanModel = new PeminjamanModel();
        $peminjaman      = $peminjamanModel->find($id);
        if (! $peminjaman || (int) $peminjaman['anggota_id'] !== (int) $anggota['id'] || $peminjaman['status'] !== 'menunggu') {
            return redirect()->to('/riwayat-pinjam')->with('error', 'Pengajuan tidak dapat dibatalkan.');
        }

        $peminjamanModel->delete($id);
        return redirect()->to('/riwayat-pinjam')->with('success', "Pengajuan {$peminjaman['kode_pinjam']} berhasil dibatalkan.");
    }

    public function detailSaya(int $id)
    {
        $anggota = (new AnggotaModel())->where('user_id', session()->get('user_id'))->first();
        $peminjaman = (new PeminjamanModel())->findWithRelations($id);

        if (! $anggota || ! $peminjaman || (int) $peminjaman['anggota_id'] !== (int) $anggota['id']) {
            return redirect()->to('/riwayat-pinjam')->with('error', 'Data peminjaman tidak ditemukan.');
        }

        return view('peminjaman/detail', [
            'title'        => 'Detail Peminjaman ' . $peminjaman['kode_pinjam'],
            'peminjaman'   => $peminjaman,
            'details'      => (new DetailPeminjamanModel())->getByPeminjaman($id),
            'isMemberView' => true,
        ]);
    }

    public function riwayatSaya()
    {
        $anggota = (new AnggotaModel())->where('user_id', session()->get('user_id'))->first();
        $loans   = [];
        if ($anggota) {
            $loans = (new PeminjamanModel())
                ->select('peminjaman.*, users.nama AS nama_petugas')
                ->join('users', 'users.id = peminjaman.petugas_id', 'left')
                ->where('peminjaman.anggota_id', $anggota['id'])
                ->orderBy('peminjaman.id', 'DESC')
                ->findAll();
        }

        return view('peminjaman/index', [
            'title'          => 'Riwayat Peminjaman Saya - KOMIKVERSE',
            'peminjamanList' => $loans,
            'selectedStatus' => null,
            'isMemberView'   => true,
        ]);
    }
}
