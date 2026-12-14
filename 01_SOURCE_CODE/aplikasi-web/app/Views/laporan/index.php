<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card kv-card p-3 mb-3">
    <form class="row g-2 align-items-end" method="get">
        <div class="col-md-3"><label class="form-label small">Dari Tanggal</label><input type="date" name="dari" value="<?= esc($dari) ?>" class="form-control form-control-sm"></div>
        <div class="col-md-3"><label class="form-label small">Sampai Tanggal</label><input type="date" name="sampai" value="<?= esc($sampai) ?>" class="form-control form-control-sm"></div>
        <div class="col-md-3">
            <label class="form-label small">Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                <option value="menunggu" <?= $status === 'menunggu' ? 'selected' : '' ?>>Menunggu Verifikasi</option>
                <option value="dipinjam" <?= $status === 'dipinjam' ? 'selected' : '' ?>>Dipinjam</option>
                <option value="dikembalikan" <?= $status === 'dikembalikan' ? 'selected' : '' ?>>Dikembalikan</option>
                <option value="terlambat" <?= $status === 'terlambat' ? 'selected' : '' ?>>Terlambat</option>
                <option value="ditolak" <?= $status === 'ditolak' ? 'selected' : '' ?>>Ditolak</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-kv-primary btn-sm">Filter</button>
            <a href="<?= base_url("laporan/cetak?dari={$dari}&sampai={$sampai}&status={$status}") ?>" target="_blank" class="btn btn-success btn-sm"><i class="bi bi-printer"></i> Cetak</a>
        </div>
    </form>
</div>
<div class="card kv-card p-3">
    <table class="table table-bordered table-sm align-middle">
        <thead class="table-dark"><tr><th>Kode Pinjam</th><th>Anggota</th><th>Tgl Pinjam</th><th>Jatuh Tempo</th><th>Tgl Kembali</th><th>Status</th><th>Denda</th></tr></thead>
        <tbody>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?= esc($r['kode_pinjam']) ?></td>
                    <td><?= esc($r['nama_anggota']) ?></td>
                    <td><?= esc($r['tanggal_pinjam']) ?></td>
                    <td><?= esc($r['tanggal_jatuh_tempo']) ?></td>
                    <td><?= esc($r['tanggal_kembali'] ?: '-') ?></td>
                    <td><?= esc($r['status']) ?></td>
                    <td>Rp <?= number_format((int) $r['total_denda'], 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="table-secondary fw-bold"><td colspan="6" class="text-end">Total Denda Periode</td><td>Rp <?= number_format((int) $totalDenda, 0, ',', '.') ?></td></tr>
        </tfoot>
    </table>
</div>
<?= $this->endSection() ?>
