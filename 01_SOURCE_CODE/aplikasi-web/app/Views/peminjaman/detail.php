<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$role = session()->get('user_role');
$statusMap = [
    'menunggu'     => ['bg-info text-dark', 'Menunggu Verifikasi Petugas'],
    'dipinjam'     => ['bg-warning text-dark', 'Dipinjam'],
    'terlambat'    => ['bg-danger', 'Terlambat'],
    'dikembalikan' => ['bg-success', 'Dikembalikan'],
    'ditolak'      => ['bg-secondary', 'Ditolak'],
];
[$badgeClass, $badgeLabel] = $statusMap[$peminjaman['status']] ?? ['bg-secondary', $peminjaman['status']];
?>
<div class="card kv-card p-4 mb-3">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h5 class="fw-bold mb-0">
            Transaksi <?= esc($peminjaman['kode_pinjam']) ?>
            <span class="badge <?= $badgeClass ?> ms-2"><?= esc($badgeLabel) ?></span>
        </h5>
        <?php if (empty($isMemberView) && in_array($peminjaman['status'], ['dipinjam', 'terlambat'], true)): ?>
            <form method="post" action="<?= base_url('peminjaman/kembalikan/' . $peminjaman['id']) ?>">
                <?= csrf_field() ?>
                <button class="btn btn-success btn-sm"><i class="bi bi-check-circle"></i> Proses Pengembalian</button>
            </form>
        <?php endif; ?>
    </div>

    <div class="row g-2 mb-3 small">
        <div class="col-md-6"><strong>Anggota:</strong> <?= esc($peminjaman['nama_anggota']) ?> (<?= esc($peminjaman['kode_anggota']) ?>)</div>
        <div class="col-md-6"><strong>Petugas Verifikator:</strong> <?= esc($peminjaman['nama_petugas'] ?: 'Belum diverifikasi petugas') ?></div>
        <div class="col-md-6"><strong>Periode:</strong> <?= esc($peminjaman['tanggal_pinjam']) ?> s/d <?= esc($peminjaman['tanggal_jatuh_tempo']) ?></div>
        <div class="col-md-6"><strong>Denda:</strong> Rp <?= number_format((int) $peminjaman['total_denda'], 0, ',', '.') ?></div>
        <div class="col-12"><strong>Catatan:</strong> <?= esc($peminjaman['catatan'] ?: '-') ?></div>
    </div>

    <?php if ($peminjaman['status'] === 'menunggu'): ?>
        <?php if (empty($isMemberView) && $role === 'petugas'): ?>
            <div class="p-3 mb-3 rounded-3 border border-info bg-info-subtle">
                <h6 class="fw-bold mb-2"><i class="bi bi-clipboard-check me-1"></i> Verifikasi Pengajuan (Khusus Petugas)</h6>
                <p class="small mb-3">Periksa stok komik di bawah ini sebelum menyetujui. Jika disetujui, status berubah menjadi <strong>dipinjam</strong> dan stok otomatis berkurang.</p>
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <form method="post" action="<?= base_url('peminjaman/setujui/' . $peminjaman['id']) ?>" class="d-inline">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-success btn-sm fw-semibold" onclick="return confirm('Setujui pengajuan peminjaman ini?')">
                            <i class="bi bi-check-circle me-1"></i> Setujui Pengajuan
                        </button>
                    </form>
                    <form method="post" action="<?= base_url('peminjaman/tolak/' . $peminjaman['id']) ?>" class="d-flex flex-wrap gap-2 align-items-center">
                        <?= csrf_field() ?>
                        <input type="text" name="alasan_tolak" class="form-control form-control-sm" style="width: 260px;" placeholder="Alasan penolakan (opsional)">
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Tolak pengajuan peminjaman ini?')">
                            <i class="bi bi-x-circle me-1"></i> Tolak Pengajuan
                        </button>
                    </form>
                </div>
            </div>
        <?php elseif (empty($isMemberView) && $role === 'admin'): ?>
            <div class="alert alert-info small mb-3">
                <i class="bi bi-shield-lock-fill me-1"></i>
                Pengajuan ini berstatus <strong>Menunggu Verifikasi</strong>. Proses persetujuan atau penolakan hanya dapat dilakukan oleh akun <strong>Petugas</strong>.
            </div>
        <?php elseif (! empty($isMemberView)): ?>
            <div class="alert alert-info small d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <span><i class="bi bi-hourglass-split me-1"></i> Pengajuan Anda sedang menunggu verifikasi dari Petugas perpustakaan.</span>
                <form method="post" action="<?= base_url('riwayat-pinjam/batal/' . $peminjaman['id']) ?>" class="d-inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Batalkan pengajuan ini?')">Batalkan Pengajuan</button>
                </form>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <table class="table table-bordered table-sm">
        <thead class="table-light"><tr><th>Kode Komik</th><th>Judul</th><th>Volume</th><th>Rak</th><th>Jumlah</th></tr></thead>
        <tbody>
            <?php foreach ($details as $d): ?>
                <tr>
                    <td><?= esc($d['kode_komik']) ?></td>
                    <td><?= esc($d['judul']) ?></td>
                    <td><?= esc($d['volume']) ?></td>
                    <td><?= esc($d['rak_lokasi']) ?></td>
                    <td><?= $d['jumlah'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <a href="<?= base_url(! empty($isMemberView) ? 'riwayat-pinjam' : 'peminjaman') ?>" class="btn btn-secondary btn-sm">Kembali</a>
</div>
<?= $this->endSection() ?>
