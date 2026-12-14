<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan - KOMIKVERSE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4" onload="window.print()">
    <h3 class="fw-bold text-center mb-1">LAPORAN PEMINJAMAN KOMIK — KOMIKVERSE</h3>
    <p class="text-center text-muted mb-4">Periode: <?= esc($dari) ?> s/d <?= esc($sampai) ?></p>
    <table class="table table-bordered table-sm">
        <thead><tr><th>Kode</th><th>Anggota</th><th>Tgl Pinjam</th><th>Jatuh Tempo</th><th>Tgl Kembali</th><th>Status</th><th>Denda</th></tr></thead>
        <tbody>
            <?php foreach ($rows as $r): ?>
                <tr><td><?= esc($r['kode_pinjam']) ?></td><td><?= esc($r['nama_anggota']) ?></td><td><?= esc($r['tanggal_pinjam']) ?></td><td><?= esc($r['tanggal_jatuh_tempo']) ?></td><td><?= esc($r['tanggal_kembali'] ?: '-') ?></td><td><?= esc($r['status']) ?></td><td>Rp <?= number_format((int) $r['total_denda'], 0, ',', '.') ?></td></tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot><tr class="fw-bold"><td colspan="6" class="text-end">Total Denda</td><td>Rp <?= number_format((int) $totalDenda, 0, ',', '.') ?></td></tr></tfoot>
    </table>
</body>
</html>
