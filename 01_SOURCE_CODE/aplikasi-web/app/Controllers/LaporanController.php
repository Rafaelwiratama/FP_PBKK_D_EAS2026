<?php
namespace App\Controllers;

use App\Models\PeminjamanModel;

class LaporanController extends BaseController
{
    public function index()
    {
        $dari   = $this->request->getGet('dari') ?: date('Y-m-01');
        $sampai = $this->request->getGet('sampai') ?: date('Y-m-t');
        $status = $this->request->getGet('status');

        $rows       = (new PeminjamanModel())->getAllWithRelations($status, $dari, $sampai);
        $totalDenda = array_sum(array_column($rows, 'total_denda'));

        return view('laporan/index', [
            'title'      => 'Laporan Peminjaman - KOMIKVERSE',
            'rows'       => $rows,
            'dari'       => $dari,
            'sampai'     => $sampai,
            'status'     => $status,
            'totalDenda' => $totalDenda,
        ]);
    }

    public function print()
    {
        $dari   = $this->request->getGet('dari') ?: date('Y-m-01');
        $sampai = $this->request->getGet('sampai') ?: date('Y-m-t');
        $status = $this->request->getGet('status');

        $rows       = (new PeminjamanModel())->getAllWithRelations($status, $dari, $sampai);
        $totalDenda = array_sum(array_column($rows, 'total_denda'));

        return view('laporan/print', [
            'title'      => 'Cetak Laporan Peminjaman - KOMIKVERSE',
            'rows'       => $rows,
            'dari'       => $dari,
            'sampai'     => $sampai,
            'status'     => $status,
            'totalDenda' => $totalDenda,
        ]);
    }
}
