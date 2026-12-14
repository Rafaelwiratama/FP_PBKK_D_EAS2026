<?php
$role             = session()->get('user_role');
$uriPath          = trim(uri_string(), '/');
$isActive         = static fn(string $prefix): bool => $uriPath === $prefix || str_starts_with($uriPath, $prefix . '/');
$railPendingCount = in_array($role, ['admin', 'petugas'], true)
    ? (new \App\Models\PeminjamanModel())->where('status', 'menunggu')->countAllResults()
    : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Dashboard - KOMIKVERSE') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/komikverse.css') ?>" rel="stylesheet">
</head>
<body class="kv-has-rail">

<aside class="kv-rail no-print" id="kvRail" aria-label="Navigasi Panel">
    <div class="kv-rail-header">
        <a href="<?= base_url('dashboard') ?>" class="kv-rail-brand">
            <span class="kv-rail-logo"><i class="bi bi-book-half"></i></span>
            <span class="kv-rail-brand-text">
                <strong>KOMIKVERSE</strong>
                <small>LibraryKu Panel</small>
            </span>
        </a>
        <button type="button" class="kv-rail-pin" id="kvRailPin" title="Sematkan / lepas panel kiri">
            <i class="bi bi-pin-angle"></i>
        </button>
    </div>

    <div class="kv-rail-body">
        <div class="kv-rail-section-label">Utama</div>
        <a class="kv-rail-item <?= $isActive('dashboard') ? 'active' : '' ?>" href="<?= base_url('dashboard') ?>" title="Dashboard">
            <span class="kv-rail-icon"><i class="bi bi-speedometer2"></i></span>
            <span class="kv-rail-label">Dashboard</span>
        </a>

        <?php if (in_array($role, ['admin', 'petugas'], true)): ?>
            <div class="kv-rail-divider"></div>
            <div class="kv-rail-section-label">Koleksi &amp; Layanan</div>
            <a class="kv-rail-item <?= $isActive('komik') ? 'active' : '' ?>" href="<?= base_url('komik') ?>" title="Data Komik">
                <span class="kv-rail-icon"><i class="bi bi-journal-richtext"></i></span>
                <span class="kv-rail-label">Data Komik</span>
            </a>
            <a class="kv-rail-item <?= $isActive('genre') ? 'active' : '' ?>" href="<?= base_url('genre') ?>" title="Genre Komik">
                <span class="kv-rail-icon"><i class="bi bi-tags"></i></span>
                <span class="kv-rail-label">Genre Komik</span>
            </a>
            <a class="kv-rail-item <?= $isActive('peminjaman') ? 'active' : '' ?>" href="<?= base_url('peminjaman') ?>" title="Peminjaman">
                <span class="kv-rail-icon"><i class="bi bi-arrow-left-right"></i></span>
                <span class="kv-rail-label">Peminjaman</span>
                <?php if ($railPendingCount > 0): ?>
                    <span class="kv-rail-pill bg-danger"><?= $railPendingCount ?></span>
                <?php endif; ?>
            </a>
            <a class="kv-rail-item <?= $isActive('laporan') ? 'active' : '' ?>" href="<?= base_url('laporan') ?>" title="Laporan">
                <span class="kv-rail-icon"><i class="bi bi-file-earmark-bar-graph"></i></span>
                <span class="kv-rail-label">Laporan</span>
            </a>
        <?php endif; ?>

        <?php if ($role === 'admin'): ?>
            <div class="kv-rail-divider"></div>
            <div class="kv-rail-section-label">Administrasi</div>
            <a class="kv-rail-item <?= $isActive('anggota') ? 'active' : '' ?>" href="<?= base_url('anggota') ?>" title="Data Anggota">
                <span class="kv-rail-icon"><i class="bi bi-people"></i></span>
                <span class="kv-rail-label">Data Anggota</span>
            </a>
        <?php endif; ?>

        <?php if ($role === 'anggota'): ?>
            <div class="kv-rail-divider"></div>
            <div class="kv-rail-section-label">Keanggotaan</div>
            <a class="kv-rail-item <?= $isActive('riwayat-pinjam') ? 'active' : '' ?>" href="<?= base_url('riwayat-pinjam') ?>" title="Riwayat Pinjam">
                <span class="kv-rail-icon"><i class="bi bi-clock-history"></i></span>
                <span class="kv-rail-label">Riwayat Pinjam</span>
            </a>
        <?php endif; ?>

        <div class="kv-rail-divider"></div>
        <div class="kv-rail-section-label">Publik</div>
        <a class="kv-rail-item" href="<?= base_url('katalog') ?>" title="Katalog Publik">
            <span class="kv-rail-icon text-warning"><i class="bi bi-globe"></i></span>
            <span class="kv-rail-label">Katalog Publik</span>
        </a>
        <a class="kv-rail-item" href="<?= base_url('katalog?hot=1') ?>" title="Hot Comics">
            <span class="kv-rail-icon text-danger"><i class="bi bi-fire"></i></span>
            <span class="kv-rail-label">Hot Comics</span>
        </a>
    </div>

    <div class="kv-rail-footer">
        <div class="kv-rail-user">
            <span class="kv-rail-avatar"><?= strtoupper(substr((string) session()->get('user_nama'), 0, 1)) ?></span>
            <span class="kv-rail-user-info">
                <strong><?= esc(session()->get('user_nama')) ?></strong>
                <small class="text-uppercase"><?= esc($role) ?></small>
            </span>
        </div>
        <a class="kv-rail-item kv-rail-danger" href="<?= base_url('logout') ?>" title="Keluar">
            <span class="kv-rail-icon"><i class="bi bi-box-arrow-right"></i></span>
            <span class="kv-rail-label">Keluar</span>
        </a>
    </div>
</aside>

<div class="kv-rail-backdrop" id="kvRailBackdrop"></div>

<div class="kv-rail-main">
    <div class="p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom no-print flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-sm btn-outline-secondary d-md-none" id="kvRailMobileToggle" aria-label="Buka menu">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <h4 class="fw-bold mb-0"><?= esc($title ?? 'KOMIKVERSE') ?></h4>
            </div>
            <div class="small text-muted d-flex align-items-center gap-2">
                <i class="bi bi-person-circle fs-5 text-primary"></i>
                <strong><?= esc(session()->get('user_nama')) ?></strong>
                <span class="badge bg-primary text-uppercase"><?= esc($role) ?></span>
            </div>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show alert-auto-dismiss">
                <?= esc(session()->getFlashdata('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?= esc(session()->getFlashdata('error')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($errors = session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $err): ?>
                        <li><?= esc($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script src="<?= base_url('assets/js/komikverse.js') ?>"></script>
</body>
</html>
