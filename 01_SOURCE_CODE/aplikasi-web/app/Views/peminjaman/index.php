<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$role = session()->get('user_role');
$statusBadge = static function (string $st): array {
    return match ($st) {
        'menunggu'     => ['bg-info text-dark', 'Menunggu Verifikasi'],
        'dipinjam'     => ['bg-warning text-dark', 'Dipinjam'],
        'terlambat'    => ['bg-danger', 'Terlambat'],
        'dikembalikan' => ['bg-success', 'Dikembalikan'],
        'ditolak'      => ['bg-secondary', 'Ditolak'],
        default        => ['bg-secondary', $st],
    };
};
?>

<?php if (empty($isMemberView)): ?>
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div class="btn-group btn-group-sm flex-wrap" role="group">
            <a href="<?= base_url('peminjaman') ?>" class="btn <?= empty($selectedStatus) ? 'btn-kv-primary' : 'btn-outline-secondary' ?>">Semua</a>
            <a href="<?= base_url('peminjaman?status=menunggu') ?>" class="btn <?= $selectedStatus === 'menunggu' ? 'btn-info text-dark fw-semibold' : 'btn-outline-info text-dark' ?>">
                Menunggu Verifikasi
                <?php if (! empty($pendingCount)): ?>
                    <span class="badge bg-danger ms-1"><?= (int) $pendingCount ?></span>
                <?php endif; ?>
            </a>
            <a href="<?= base_url('peminjaman?status=dipinjam') ?>" class="btn <?= $selectedStatus === 'dipinjam' ? 'btn-warning text-dark fw-semibold' : 'btn-outline-secondary' ?>">Dipinjam</a>
            <a href="<?= base_url('peminjaman?status=terlambat') ?>" class="btn <?= $selectedStatus === 'terlambat' ? 'btn-danger' : 'btn-outline-secondary' ?>">Terlambat</a>
            <a href="<?= base_url('peminjaman?status=dikembalikan') ?>" class="btn <?= $selectedStatus === 'dikembalikan' ? 'btn-success' : 'btn-outline-secondary' ?>">Dikembalikan</a>
            <a href="<?= base_url('peminjaman?status=ditolak') ?>" class="btn <?= $selectedStatus === 'ditolak' ? 'btn-secondary' : 'btn-outline-secondary' ?>">Ditolak</a>
        </div>
        <a href="<?= base_url('peminjaman/create') ?>" class="btn btn-kv-primary btn-sm">+ Transaksi Peminjaman Baru</a>
    </div>
    <?php if ($role === 'admin' && ! empty($pendingCount)): ?>
        <div class="alert alert-info py-2 small">
            <i class="bi bi-shield-lock me-1"></i>
            Terdapat <strong><?= (int) $pendingCount ?></strong> pengajuan peminjaman menunggu verifikasi. Persetujuan/penolakan hanya dapat dilakukan oleh akun <strong>Petugas</strong>.
        </div>
    <?php endif; ?>
<?php else: ?>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="text-muted small mb-0">Pantau status pengajuan &amp; peminjaman komik Anda di sini.</p>
        <a href="<?= base_url('katalog') ?>" class="btn btn-kv-accent btn-sm fw-semibold"><i class="bi bi-book me-1"></i> Jelajahi Katalog &amp; Ajukan Pinjam</a>
    </div>
<?php endif; ?>

<div class="card kv-card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Kode Pinjam</th>
                    <th>Anggota</th>
                    <th>Tgl Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Petugas</th>
                    <th>Status</th>
                    <th>Denda</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($peminjamanList)): ?>
                    <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data transaksi peminjaman.</td></tr>
                <?php endif; ?>
                <?php foreach ($peminjamanList as $p): ?>
                    <?php [$badgeClass, $badgeLabel] = $statusBadge((string) $p['status']); ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($p['kode_pinjam']) ?></td>
                        <td><?= esc($p['nama_anggota'] ?? session()->get('user_nama')) ?></td>
                        <td><?= esc($p['tanggal_pinjam']) ?></td>
                        <td><?= esc($p['tanggal_jatuh_tempo']) ?></td>
                        <td class="small text-muted"><?= esc($p['nama_petugas'] ?? 'Belum diverifikasi') ?></td>
                        <td><span class="badge <?= $badgeClass ?>"><?= esc($badgeLabel) ?></span></td>
                        <td>Rp <?= number_format((int) $p['total_denda'], 0, ',', '.') ?></td>
                        <td>
                            <?php if (empty($isMemberView)): ?>
                                <div class="d-flex flex-wrap gap-1 align-items-center">
                                    <a href="<?= base_url('peminjaman/' . $p['id']) ?>" class="btn btn-info btn-sm text-white">Detail</a>
                                    <?php if ($p['status'] === 'menunggu'): ?>
                                        <?php if ($role === 'petugas'): ?>
                                            <form method="post" action="<?= base_url('peminjaman/setujui/' . $p['id']) ?>" class="d-inline">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Setujui pengajuan <?= esc($p['kode_pinjam']) ?>? Stok komik akan berkurang otomatis.')">
                                                    <i class="bi bi-check-lg"></i> Setujui
                                                </button>
                                            </form>
                                            <form method="post" action="<?= base_url('peminjaman/tolak/' . $p['id']) ?>" class="d-inline">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Tolak pengajuan <?= esc($p['kode_pinjam']) ?>?')">
                                                    <i class="bi bi-x-lg"></i> Tolak
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <span class="badge bg-light text-muted border">Khusus Petugas</span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <div class="d-flex flex-wrap gap-1">
                                    <a href="<?= base_url('riwayat-pinjam/' . $p['id']) ?>" class="btn btn-info btn-sm text-white">Detail</a>
                                    <?php if ($p['status'] === 'menunggu'): ?>
                                        <form method="post" action="<?= base_url('riwayat-pinjam/batal/' . $p['id']) ?>" class="d-inline">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Batalkan pengajuan <?= esc($p['kode_pinjam']) ?>?')">
                                                Batalkan
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
