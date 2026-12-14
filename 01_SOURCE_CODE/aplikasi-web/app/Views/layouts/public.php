<?php
$uriPath       = trim(uri_string(), '/');
$sidebarGenres = $genres ?? (new \App\Models\GenreModel())->getWithKomikCount();
$req           = service('request');
$curGenre      = $req->getGet('genre');
$curHot        = $req->getGet('hot') === '1';
$curStok       = $req->getGet('stok') === 'tersedia';
$curTahun      = $req->getGet('tahun');
$isCatalogHome = ($uriPath === '' || $uriPath === 'katalog') && ! $curGenre && ! $curHot && ! $curStok && ! $curTahun;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'KOMIKVERSE') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/komikverse.css') ?>" rel="stylesheet">
</head>
<body class="kv-has-rail">

<aside class="kv-rail no-print" id="kvRail" aria-label="Navigasi Katalog">
    <div class="kv-rail-header">
        <a href="<?= base_url('/') ?>" class="kv-rail-brand">
            <span class="kv-rail-logo"><i class="bi bi-book-half"></i></span>
            <span class="kv-rail-brand-text">
                <strong>KOMIKVERSE</strong>
                <small>Katalog Komik</small>
            </span>
        </a>
        <button type="button" class="kv-rail-pin" id="kvRailPin" title="Sematkan / lepas panel kiri">
            <i class="bi bi-pin-angle"></i>
        </button>
    </div>

    <div class="kv-rail-body">
        <div class="kv-rail-section-label">Jelajah</div>
        <a class="kv-rail-item <?= $isCatalogHome ? 'active' : '' ?>" href="<?= base_url('katalog') ?>" title="Semua Komik">
            <span class="kv-rail-icon"><i class="bi bi-grid-fill"></i></span>
            <span class="kv-rail-label">Semua Komik</span>
        </a>
        <a class="kv-rail-item <?= $curHot ? 'active' : '' ?>" href="<?= base_url('katalog?hot=1') ?>" title="Hot Comics">
            <span class="kv-rail-icon text-danger"><i class="bi bi-fire"></i></span>
            <span class="kv-rail-label">Hot Comics</span>
            <span class="kv-rail-pill bg-danger">HOT</span>
        </a>
        <a class="kv-rail-item <?= $curTahun === '2026' ? 'active' : '' ?>" href="<?= base_url('katalog?tahun=2026') ?>" title="Rilis 2026">
            <span class="kv-rail-icon text-warning"><i class="bi bi-stars"></i></span>
            <span class="kv-rail-label">Rilis Terbaru 2026</span>
        </a>
        <a class="kv-rail-item <?= $curStok ? 'active' : '' ?>" href="<?= base_url('katalog?stok=tersedia') ?>" title="Tersedia Dipinjam">
            <span class="kv-rail-icon text-success"><i class="bi bi-check-circle-fill"></i></span>
            <span class="kv-rail-label">Tersedia Dipinjam</span>
        </a>
        <a class="kv-rail-item" href="<?= base_url('katalog/random') ?>" title="Komik Acak">
            <span class="kv-rail-icon text-info"><i class="bi bi-shuffle"></i></span>
            <span class="kv-rail-label">Komik Acak</span>
        </a>

        <div class="kv-rail-divider"></div>
        <div class="kv-rail-section-label">Genre &amp; Penerbit</div>
        <?php foreach ($sidebarGenres as $sg): ?>
            <?php $gCount = (int) ($sg['total_komik'] ?? 0); ?>
            <a class="kv-rail-item <?= (string) $curGenre === (string) $sg['id'] ? 'active' : '' ?>"
               href="<?= base_url('katalog?genre=' . $sg['id']) ?>"
               title="<?= esc($sg['nama_genre']) ?>">
                <span class="kv-rail-icon"><i class="bi bi-tag-fill"></i></span>
                <span class="kv-rail-label"><?= esc($sg['nama_genre']) ?></span>
                <?php if ($gCount > 0): ?>
                    <span class="kv-rail-count"><?= $gCount ?></span>
                <?php endif; ?>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="kv-rail-footer">
        <?php if (session()->get('isLoggedIn')): ?>
            <a class="kv-rail-item" href="<?= base_url('dashboard') ?>" title="Dashboard">
                <span class="kv-rail-icon text-warning"><i class="bi bi-speedometer2"></i></span>
                <span class="kv-rail-label">Dashboard</span>
            </a>
            <?php if (session()->get('user_role') === 'anggota'): ?>
                <a class="kv-rail-item" href="<?= base_url('riwayat-pinjam') ?>" title="Riwayat Pinjam">
                    <span class="kv-rail-icon text-info"><i class="bi bi-clock-history"></i></span>
                    <span class="kv-rail-label">Riwayat Pinjam</span>
                </a>
            <?php endif; ?>
            <a class="kv-rail-item kv-rail-danger" href="<?= base_url('logout') ?>" title="Keluar">
                <span class="kv-rail-icon"><i class="bi bi-box-arrow-right"></i></span>
                <span class="kv-rail-label">Keluar</span>
            </a>
        <?php else: ?>
            <a class="kv-rail-item <?= $uriPath === 'login' ? 'active' : '' ?>" href="<?= base_url('login') ?>" title="Masuk">
                <span class="kv-rail-icon text-warning"><i class="bi bi-box-arrow-in-right"></i></span>
                <span class="kv-rail-label">Masuk</span>
            </a>
            <a class="kv-rail-item <?= $uriPath === 'register' ? 'active' : '' ?>" href="<?= base_url('register') ?>" title="Daftar Anggota">
                <span class="kv-rail-icon text-info"><i class="bi bi-person-plus-fill"></i></span>
                <span class="kv-rail-label">Daftar Anggota</span>
            </a>
        <?php endif; ?>
    </div>
</aside>

<div class="kv-rail-backdrop" id="kvRailBackdrop"></div>

<div class="kv-rail-main">
    <nav class="navbar navbar-expand-lg navbar-dark kv-navbar shadow-sm sticky-top no-print">
        <div class="container-fluid px-3 px-md-4">
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-sm btn-outline-light d-md-none" id="kvRailMobileToggle" aria-label="Buka menu">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <a class="navbar-brand kv-brand fs-5 mb-0" href="<?= base_url('/') ?>">
                    <i class="bi bi-book-half me-1"></i> KOMIKVERSE
                </a>
            </div>
            <div class="d-flex align-items-center gap-2 ms-auto">
                <a href="<?= base_url('katalog/random') ?>" class="btn btn-outline-warning btn-sm d-none d-sm-inline-flex align-items-center gap-1" title="Buka komik secara acak">
                    <i class="bi bi-shuffle"></i> <span>Acak</span>
                </a>
                <?php if (session()->get('isLoggedIn')): ?>
                    <a href="<?= base_url('dashboard') ?>" class="btn btn-warning btn-sm fw-bold">Dashboard</a>
                    <a href="<?= base_url('logout') ?>" class="btn btn-outline-light btn-sm">Keluar</a>
                <?php else: ?>
                    <a href="<?= base_url('login') ?>" class="btn btn-outline-light btn-sm">Masuk</a>
                    <a href="<?= base_url('register') ?>" class="btn btn-kv-accent btn-sm fw-bold">Daftar Anggota</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main class="container-fluid px-3 px-md-4 py-4" style="max-width: 1440px;">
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
    </main>

    <footer class="py-4 mt-5 border-top bg-white">
        <div class="container text-center text-muted small">
            &copy; <?= date('Y') ?> <strong>KOMIKVERSE</strong> — Sistem Informasi Perpustakaan Komik (CodeIgniter 4 &amp; Bootstrap 5)
        </div>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/komikverse.js') ?>"></script>
</body>
</html>
