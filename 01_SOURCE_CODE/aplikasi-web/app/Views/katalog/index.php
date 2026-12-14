<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>
<?php
$hasFilter = ! empty($keyword) || ! empty($selectedGenre) || ! empty($onlyHot) || ! empty($onlyAvailable) || ! empty($selectedYear);
$buildUrl = static function (array $overrides = []) use ($keyword, $selectedGenre, $onlyHot, $onlyAvailable, $selectedYear, $selectedSort): string {
    $params = [
        'q'     => $keyword ?: null,
        'genre' => $selectedGenre ?: null,
        'hot'   => $onlyHot ? '1' : null,
        'stok'  => $onlyAvailable ? 'tersedia' : null,
        'tahun' => $selectedYear ?: null,
        'sort'  => ($selectedSort && $selectedSort !== 'terbaru') ? $selectedSort : null,
    ];
    foreach ($overrides as $k => $v) {
        $params[$k] = $v;
    }
    $params = array_filter($params, static fn($v) => $v !== null && $v !== '');
    $qs = http_build_query($params);
    return base_url('katalog') . ($qs ? '?' . $qs : '');
};
?>

<div class="kv-hero p-4 p-md-5 mb-4">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <div class="d-flex flex-wrap gap-2 mb-2">
                <span class="badge bg-warning text-dark fw-bold">PERPUSTAKAAN KOMIK DIGITAL</span>
                <span class="badge bg-light text-dark"><?= (int) ($totalSemua ?? count($komikList)) ?> Judul</span>
                <span class="badge bg-danger"><i class="bi bi-fire"></i> <?= count($hotKomik ?? []) ?> Hot</span>
            </div>
            <h1 class="fw-bold mb-2">Jelajahi Koleksi Komik di KOMIKVERSE</h1>
            <p class="mb-0 opacity-75">Temukan koleksi komik terbaru dari Marvel, DC, Image, Dark Horse, IDW, Mad Cave, dan lainnya beserta ketersediaan stok secara langsung. Arahkan kursor ke panel kiri untuk navigasi cepat genre.</p>
        </div>
        <div class="col-lg-5">
            <form method="get" action="<?= base_url('katalog') ?>" class="bg-white p-3 rounded-3 shadow-sm">
                <div class="input-group mb-2">
                    <input type="text" name="q" value="<?= esc($keyword ?? '') ?>" class="form-control" placeholder="Cari judul, penulis, penerbit, atau kode...">
                    <button class="btn btn-kv-accent" type="submit"><i class="bi bi-search"></i></button>
                </div>
                <div class="row g-2">
                    <div class="col-7">
                        <select name="genre" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">Semua Genre</option>
                            <?php foreach ($genres as $g): ?>
                                <option value="<?= $g['id'] ?>" <?= ($selectedGenre == $g['id']) ? 'selected' : '' ?>>
                                    <?= esc($g['nama_genre']) ?> (<?= (int) ($g['total_komik'] ?? 0) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-5">
                        <select name="sort" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="terbaru" <?= ($selectedSort ?? 'terbaru') === 'terbaru' ? 'selected' : '' ?>>Urut: Terbaru</option>
                            <option value="judul_asc" <?= ($selectedSort ?? '') === 'judul_asc' ? 'selected' : '' ?>>Judul A–Z</option>
                            <option value="judul_desc" <?= ($selectedSort ?? '') === 'judul_desc' ? 'selected' : '' ?>>Judul Z–A</option>
                            <option value="tahun_desc" <?= ($selectedSort ?? '') === 'tahun_desc' ? 'selected' : '' ?>>Tahun Terbaru</option>
                            <option value="stok_desc" <?= ($selectedSort ?? '') === 'stok_desc' ? 'selected' : '' ?>>Stok Terbanyak</option>
                        </select>
                    </div>
                </div>
                <?php if (! empty($onlyHot)): ?><input type="hidden" name="hot" value="1"><?php endif; ?>
                <?php if (! empty($onlyAvailable)): ?><input type="hidden" name="stok" value="tersedia"><?php endif; ?>
                <?php if (! empty($selectedYear)): ?><input type="hidden" name="tahun" value="<?= (int) $selectedYear ?>"><?php endif; ?>
            </form>
        </div>
    </div>
</div>

<?php if (! empty($hotKomik)): ?>
<section class="kv-hot-section mb-4" aria-label="Hot Comics">
    <div class="kv-hot-header">
        <div class="d-flex align-items-center gap-2">
            <span class="kv-hot-flame"><i class="bi bi-fire"></i></span>
            <h5 class="mb-0 fw-bold text-white">Hot Comics</h5>
        </div>
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="kv-hot-nav-btn" data-hot-prev aria-label="Geser kiri">
                <i class="bi bi-chevron-left"></i>
            </button>
            <button type="button" class="kv-hot-nav-btn" data-hot-next aria-label="Geser kanan">
                <i class="bi bi-chevron-right"></i>
            </button>
        </div>
    </div>
    <div class="kv-hot-track" id="hotComicsTrack">
        <?php foreach ($hotKomik as $hot): ?>
            <?php $hasHotCover = ! empty($hot['cover']) && is_file(FCPATH . 'uploads/covers/' . $hot['cover']); ?>
            <a href="<?= base_url('katalog/' . $hot['id']) ?>" class="kv-hot-card" title="<?= esc($hot['judul']) ?>">
                <?php if ($hasHotCover): ?>
                    <img src="<?= base_url('uploads/covers/' . rawurlencode($hot['cover'])) ?>" alt="<?= esc($hot['judul']) ?>" class="kv-hot-img" loading="lazy">
                <?php else: ?>
                    <div class="kv-hot-placeholder">
                        <span class="fw-bold"><?= esc($hot['judul']) ?></span>
                    </div>
                <?php endif; ?>
                <span class="kv-hot-pill">HOT</span>
                <div class="kv-hot-overlay">
                    <div class="kv-hot-title"><?= esc($hot['judul']) ?> (<?= esc($hot['tahun_terbit']) ?>)</div>
                    <div class="kv-hot-meta">#<?= esc($hot['volume']) ?> &bull; <?= esc($hot['nama_genre']) ?></div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<div class="card kv-card p-3 mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <a href="<?= base_url('katalog') ?>" class="kv-chip <?= ! $hasFilter ? 'active' : '' ?>">
                <i class="bi bi-grid"></i> Semua
            </a>
            <a href="<?= $buildUrl(['hot' => $onlyHot ? null : '1']) ?>" class="kv-chip kv-chip-hot <?= ! empty($onlyHot) ? 'active' : '' ?>">
                <i class="bi bi-fire"></i> Hot Only
            </a>
            <a href="<?= $buildUrl(['stok' => $onlyAvailable ? null : 'tersedia']) ?>" class="kv-chip <?= ! empty($onlyAvailable) ? 'active' : '' ?>">
                <i class="bi bi-check-circle"></i> Stok Tersedia
            </a>
            <a href="<?= $buildUrl(['tahun' => ($selectedYear === 2026) ? null : 2026]) ?>" class="kv-chip <?= ($selectedYear === 2026) ? 'active' : '' ?>">
                <i class="bi bi-stars"></i> Rilis 2026
            </a>
            <a href="<?= base_url('katalog/random') ?>" class="kv-chip">
                <i class="bi bi-shuffle"></i> Komik Acak
            </a>
            <?php if ($hasFilter): ?>
                <a href="<?= base_url('katalog') ?>" class="btn btn-link btn-sm text-danger text-decoration-none fw-semibold px-1">
                    <i class="bi bi-x-circle"></i> Reset Filter
                </a>
            <?php endif; ?>
        </div>
        <div class="d-flex align-items-center gap-3">
            <small class="text-muted">Menampilkan <strong><?= count($komikList) ?></strong> dari <strong><?= (int) ($totalSemua ?? count($komikList)) ?></strong> komik</small>
            <div class="btn-group btn-group-sm" role="group" aria-label="Mode tampilan">
                <button type="button" class="btn btn-outline-secondary active" data-catalog-view="grid" title="Tampilan Grid">
                    <i class="bi bi-grid-3x3-gap-fill"></i>
                </button>
                <button type="button" class="btn btn-outline-secondary" data-catalog-view="list" title="Tampilan List (Detail Sinopsis)">
                    <i class="bi bi-view-list"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<?php if (empty($komikList)): ?>
    <div class="card kv-card text-center py-5 px-3 text-muted">
        <i class="bi bi-search fs-1 mb-2 opacity-50"></i>
        <p class="mb-2">Belum ada komik yang sesuai pencarian atau filter Anda.</p>
        <div><a href="<?= base_url('katalog') ?>" class="btn btn-kv-primary btn-sm">Tampilkan Semua Komik</a></div>
    </div>
<?php else: ?>
    <!-- GRID VIEW -->
    <div class="row g-4" id="catalogGridView">
        <?php foreach ($komikList as $k): ?>
            <?php $hasCover = ! empty($k['cover']) && is_file(FCPATH . 'uploads/covers/' . $k['cover']); ?>
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card kv-card h-100 overflow-hidden">
                    <a href="<?= base_url('katalog/' . $k['id']) ?>" class="text-decoration-none">
                        <?php if ($hasCover): ?>
                            <div class="kv-cover-wrapper">
                                <img src="<?= base_url('uploads/covers/' . rawurlencode($k['cover'])) ?>" alt="<?= esc($k['judul']) ?>" class="kv-cover-img" loading="lazy">
                                <span class="badge bg-warning text-dark kv-cover-badge"><?= esc($k['nama_genre']) ?></span>
                                <?php if (! empty($k['is_hot'])): ?>
                                    <span class="kv-cover-hot-badge"><i class="bi bi-fire"></i> HOT</span>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <div class="kv-cover-placeholder">
                                <span class="badge bg-warning text-dark mb-2"><?= esc($k['nama_genre']) ?></span>
                                <?php if (! empty($k['is_hot'])): ?>
                                    <span class="badge bg-danger mb-2"><i class="bi bi-fire"></i> HOT</span>
                                <?php endif; ?>
                                <h6 class="fw-bold mb-1"><?= esc($k['judul']) ?></h6>
                                <small class="opacity-75">Vol. <?= esc($k['volume']) ?></small>
                            </div>
                        <?php endif; ?>
                    </a>
                    <div class="card-body d-flex flex-column">
                        <h6 class="card-title fw-bold mb-1"><?= esc($k['judul']) ?></h6>
                        <p class="text-muted small mb-1"><?= esc($k['penulis']) ?> &bull; <?= esc($k['tahun_terbit']) ?></p>
                        <p class="text-muted small mb-2">Vol. <?= esc($k['volume']) ?></p>
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <?php if ($k['stok_tersedia'] > 0): ?>
                                <span class="badge bg-success-subtle text-success">Tersedia: <?= $k['stok_tersedia'] ?></span>
                            <?php else: ?>
                                <span class="badge bg-danger-subtle text-danger">Stok Habis</span>
                            <?php endif; ?>
                            <a href="<?= base_url('katalog/' . $k['id']) ?>" class="btn btn-kv-primary btn-sm">Detail</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- LIST VIEW (2-Column Comic Portal Style) -->
    <div class="row g-3 d-none" id="catalogListView">
        <?php foreach ($komikList as $k): ?>
            <?php $hasCover = ! empty($k['cover']) && is_file(FCPATH . 'uploads/covers/' . $k['cover']); ?>
            <div class="col-lg-6">
                <div class="kv-list-card">
                    <a href="<?= base_url('katalog/' . $k['id']) ?>" class="kv-list-thumb text-decoration-none">
                        <?php if ($hasCover): ?>
                            <img src="<?= base_url('uploads/covers/' . rawurlencode($k['cover'])) ?>" alt="<?= esc($k['judul']) ?>" loading="lazy">
                        <?php else: ?>
                            <div class="kv-hot-placeholder small"><?= esc($k['kode_komik']) ?></div>
                        <?php endif; ?>
                        <?php if (! empty($k['is_hot'])): ?>
                            <span class="kv-hot-pill" style="top:0.35rem;left:0.35rem;font-size:0.6rem;">HOT</span>
                        <?php endif; ?>
                    </a>
                    <div class="d-flex flex-column flex-grow-1 min-w-0">
                        <div class="d-flex align-items-start justify-content-between gap-2 mb-1">
                            <a href="<?= base_url('katalog/' . $k['id']) ?>" class="fw-bold text-decoration-none text-dark fs-6">
                                <?= esc($k['judul']) ?> <span class="text-muted fw-normal">(<?= esc($k['tahun_terbit']) ?>)</span>
                            </a>
                        </div>
                        <div class="d-flex flex-wrap gap-1 mb-2">
                            <span class="badge bg-warning text-dark"><?= esc($k['nama_genre']) ?></span>
                            <span class="badge bg-light text-dark border">Vol. <?= esc($k['volume']) ?></span>
                            <span class="badge bg-light text-muted border">Rak <?= esc($k['rak_lokasi']) ?></span>
                        </div>
                        <p class="small text-muted mb-2 kv-synopsis-clamp"><?= esc($k['sinopsis'] ?: 'Sinopsis belum tersedia.') ?></p>
                        <div class="mt-auto d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <?php if ($k['stok_tersedia'] > 0): ?>
                                <span class="badge bg-success-subtle text-success">Tersedia: <?= $k['stok_tersedia'] ?> / <?= $k['stok_total'] ?></span>
                            <?php else: ?>
                                <span class="badge bg-danger-subtle text-danger">Stok Habis</span>
                            <?php endif; ?>
                            <a href="<?= base_url('katalog/' . $k['id']) ?>" class="btn btn-kv-primary btn-sm">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
