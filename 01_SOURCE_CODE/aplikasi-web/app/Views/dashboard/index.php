<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$role = session()->get('user_role');
$statusClass = static fn(string $st): string => match ($st) {
    'dikembalikan' => 'success',
    'terlambat'    => 'danger',
    'menunggu'     => 'info text-dark',
    'ditolak'      => 'secondary',
    default        => 'warning text-dark',
};
?>

<?php if (in_array($role, ['petugas', 'admin'], true) && ! empty($pendingVerifikasi)): ?>
    <div class="alert alert-info d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <span>
            <i class="bi bi-bell-fill me-1"></i>
            Ada <strong><?= (int) $pendingVerifikasi ?> pengajuan peminjaman</strong> dari anggota yang menunggu verifikasi <strong>Petugas</strong>.
        </span>
        <a href="<?= base_url('peminjaman?status=menunggu') ?>" class="btn btn-sm btn-kv-primary">
            <?= $role === 'petugas' ? 'Verifikasi Sekarang' : 'Lihat Daftar Pengajuan' ?>
        </a>
    </div>
<?php endif; ?>

<!-- Quick Actions Bar -->
<div class="card kv-card p-3 mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <div class="fw-bold">Halo, <?= esc(session()->get('user_nama')) ?>!</div>
            <small class="text-muted">Arahkan kursor ke panel kiri untuk membuka menu navigasi, atau gunakan pintasan cepat di samping.</small>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <?php if ($role === 'admin'): ?>
                <a href="<?= base_url('komik/create') ?>" class="btn btn-kv-primary btn-sm"><i class="bi bi-plus-lg me-1"></i> Tambah Komik</a>
                <a href="<?= base_url('anggota/create') ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-person-plus me-1"></i> Tambah Anggota</a>
                <a href="<?= base_url('laporan') ?>" class="btn btn-outline-success btn-sm"><i class="bi bi-printer me-1"></i> Laporan</a>
            <?php elseif ($role === 'petugas'): ?>
                <a href="<?= base_url('peminjaman?status=menunggu') ?>" class="btn btn-kv-accent btn-sm fw-semibold">
                    <i class="bi bi-clipboard-check me-1"></i> Verifikasi Pengajuan
                    <?php if (! empty($pendingVerifikasi)): ?><span class="badge bg-white text-danger ms-1"><?= (int) $pendingVerifikasi ?></span><?php endif; ?>
                </a>
                <a href="<?= base_url('peminjaman/create') ?>" class="btn btn-kv-primary btn-sm"><i class="bi bi-plus-circle me-1"></i> Catat Pinjam</a>
                <a href="<?= base_url('komik/create') ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-journal-plus me-1"></i> Tambah Komik</a>
            <?php else: ?>
                <a href="<?= base_url('katalog') ?>" class="btn btn-kv-accent btn-sm fw-semibold"><i class="bi bi-book me-1"></i> Jelajahi Katalog &amp; Ajukan Pinjam</a>
                <a href="<?= base_url('riwayat-pinjam') ?>" class="btn btn-kv-primary btn-sm"><i class="bi bi-clock-history me-1"></i> Riwayat Pinjam Saya</a>
                <a href="<?= base_url('katalog/random') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-shuffle me-1"></i> Komik Acak</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- KPI Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card kv-card kv-kpi p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <small class="text-muted fw-semibold">Total Koleksi Komik</small>
                    <h2 class="fw-bold mb-1 mt-1"><?= (int) $totalKomik ?></h2>
                    <small class="text-success"><i class="bi bi-box-seam me-1"></i><?= (int) ($stokTersediaTotal ?? 0) ?> / <?= (int) ($totalEksemplar ?? 0) ?> eksemplar siap</small>
                </div>
                <span class="kv-kpi-icon bg-primary-subtle text-primary"><i class="bi bi-journal-richtext"></i></span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card kv-card kv-kpi p-3 h-100" style="border-top-color:#06D6A0">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <small class="text-muted fw-semibold">Anggota Aktif</small>
                    <h2 class="fw-bold mb-1 mt-1"><?= (int) $totalAnggota ?></h2>
                    <small class="text-muted"><i class="bi bi-fire text-danger me-1"></i><?= (int) ($totalHotKomik ?? 0) ?> Hot Comics aktif</small>
                </div>
                <span class="kv-kpi-icon bg-success-subtle text-success"><i class="bi bi-people-fill"></i></span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card kv-card kv-kpi p-3 h-100" style="border-top-color:#FFD166">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <small class="text-muted fw-semibold">Sedang Dipinjam</small>
                    <h2 class="fw-bold mb-1 mt-1"><?= (int) $sedangDipinjam ?></h2>
                    <small class="text-info-emphasis"><i class="bi bi-hourglass-split me-1"></i><?= (int) ($pendingVerifikasi ?? 0) ?> menunggu verifikasi</small>
                </div>
                <span class="kv-kpi-icon bg-warning-subtle text-warning"><i class="bi bi-arrow-left-right"></i></span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card kv-card kv-kpi p-3 h-100" style="border-top-color:#EF476F">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <small class="text-muted fw-semibold">Total Denda</small>
                    <h2 class="fw-bold mb-1 mt-1">Rp <?= number_format((int) $totalDenda, 0, ',', '.') ?></h2>
                    <small class="text-muted">Tarif Rp 2.000 / hari telat</small>
                </div>
                <span class="kv-kpi-icon bg-danger-subtle text-danger"><i class="bi bi-cash-coin"></i></span>
            </div>
        </div>
    </div>
</div>

<!-- Dual Analytics Charts -->
<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="card kv-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-bar-chart-fill text-primary me-1"></i> Distribusi Koleksi Komik per Genre</h6>
                <span class="badge bg-light text-dark border"><?= count($genreStats) ?> Genre</span>
            </div>
            <canvas id="genreChart" height="190"></canvas>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card kv-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-pie-chart-fill text-danger me-1"></i> Status Transaksi Peminjaman</h6>
                <span class="badge bg-light text-dark border"><?= array_sum($statusCounts ?? []) ?> Transaksi</span>
            </div>
            <div class="d-flex justify-content-center align-items-center" style="max-height: 240px;">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Activity & Hot Comics Widgets -->
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card kv-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-clock-history text-primary me-1"></i>
                    <?= $role === 'anggota' ? 'Riwayat Peminjaman Saya' : 'Transaksi Peminjaman Terbaru' ?>
                </h6>
                <a href="<?= base_url($role === 'anggota' ? 'riwayat-pinjam' : 'peminjaman') ?>" class="btn btn-outline-primary btn-sm">Lihat Semua</a>
            </div>
            <?php $loanRows = ($role === 'anggota') ? ($myLoans ?? []) : ($recentLoans ?? []); ?>
            <div class="table-responsive">
                <table class="table table-sm table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>Kode</th><?= $role !== 'anggota' ? '<th>Anggota</th>' : '' ?><th>Status</th><th>Jatuh Tempo</th><th></th></tr>
                    </thead>
                    <tbody>
                        <?php if (empty($loanRows)): ?>
                            <tr><td colspan="<?= $role !== 'anggota' ? 5 : 4 ?>" class="text-center text-muted py-4">Belum ada transaksi peminjaman.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($loanRows as $loan): ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($loan['kode_pinjam']) ?></td>
                                <?php if ($role !== 'anggota'): ?>
                                    <td><?= esc($loan['nama_anggota'] ?? '-') ?></td>
                                <?php endif; ?>
                                <td><span class="badge bg-<?= $statusClass((string) $loan['status']) ?>"><?= esc($loan['status']) ?></span></td>
                                <td class="small"><?= esc($loan['tanggal_jatuh_tempo']) ?></td>
                                <td class="text-end">
                                    <a href="<?= base_url(($role === 'anggota' ? 'riwayat-pinjam/' : 'peminjaman/') . $loan['id']) ?>" class="btn btn-light btn-sm border">Detail</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card kv-card p-3 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-fire text-danger me-1"></i> Hot Comics Unggulan</h6>
                <a href="<?= base_url('katalog?hot=1') ?>" class="btn btn-outline-danger btn-sm">Semua Hot</a>
            </div>
            <div class="row g-2">
                <?php foreach (($hotKomik ?? []) as $h): ?>
                    <?php $hasCover = ! empty($h['cover']) && is_file(FCPATH . 'uploads/covers/' . $h['cover']); ?>
                    <div class="col-4 col-sm-2">
                        <a href="<?= base_url('katalog/' . $h['id']) ?>" class="d-block text-decoration-none" title="<?= esc($h['judul']) ?>">
                            <div class="rounded overflow-hidden position-relative shadow-sm" style="aspect-ratio: 2/3; background:#14151C;">
                                <?php if ($hasCover): ?>
                                    <img src="<?= base_url('uploads/covers/' . rawurlencode($h['cover'])) ?>" alt="<?= esc($h['judul']) ?>" class="w-100 h-100" style="object-fit:cover;">
                                <?php else: ?>
                                    <div class="kv-hot-placeholder small"><?= esc($h['kode_komik']) ?></div>
                                <?php endif; ?>
                                <span class="kv-hot-pill" style="top:4px;left:4px;font-size:0.55rem;padding:0.1rem 0.3rem;">HOT</span>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if (in_array($role, ['admin', 'petugas'], true)): ?>
            <div class="card kv-card p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="fw-bold mb-0"><i class="bi bi-box-seam text-warning me-1"></i> Pantauan Stok Terendah</h6>
                    <a href="<?= base_url('komik') ?>" class="btn btn-outline-secondary btn-sm">Kelola Komik</a>
                </div>
                <div class="list-group list-group-flush">
                    <?php foreach (($lowStockKomik ?? []) as $lk): ?>
                        <a href="<?= base_url('komik/edit/' . $lk['id']) ?>" class="list-group-item list-group-item-action px-0 py-2 d-flex justify-content-between align-items-center">
                            <div class="min-w-0">
                                <div class="fw-semibold small text-truncate"><?= esc($lk['judul']) ?></div>
                                <small class="text-muted"><?= esc($lk['kode_komik']) ?> &bull; <?= esc($lk['nama_genre']) ?> &bull; Rak <?= esc($lk['rak_lokasi']) ?></small>
                            </div>
                            <span class="badge bg-<?= $lk['stok_tersedia'] <= 2 ? 'danger' : 'warning text-dark' ?>">
                                <?= (int) $lk['stok_tersedia'] ?> / <?= (int) $lk['stok_total'] ?>
                            </span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const genreLabels = <?= json_encode(array_column($genreStats, 'nama_genre')) ?>;
    const genreData = <?= json_encode(array_map('intval', array_column($genreStats, 'total_komik'))) ?>;
    if (window.Chart && document.getElementById('genreChart')) {
        new Chart(document.getElementById('genreChart'), {
            type: 'bar',
            data: {
                labels: genreLabels,
                datasets: [{ label: 'Jumlah Judul', data: genreData, backgroundColor: '#2E3192', borderRadius: 6 }]
            },
            options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
        });
    }

    const sc = <?= json_encode($statusCounts ?? ['menunggu' => 0, 'dipinjam' => 0, 'terlambat' => 0, 'dikembalikan' => 0, 'ditolak' => 0]) ?>;
    if (window.Chart && document.getElementById('statusChart')) {
        new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: {
                labels: ['Menunggu', 'Dipinjam', 'Terlambat', 'Dikembalikan', 'Ditolak'],
                datasets: [{
                    data: [sc.menunggu, sc.dipinjam, sc.terlambat, sc.dikembalikan, sc.ditolak],
                    backgroundColor: ['#38BDF8', '#FBBF24', '#EF476F', '#06D6A0', '#94A3B8'],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, padding: 12 } } }
            }
        });
    }
});
</script>
<?= $this->endSection() ?>
