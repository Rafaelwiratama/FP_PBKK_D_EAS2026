<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <form class="d-flex gap-2" method="get">
        <input type="text" name="q" value="<?= esc($keyword ?? '') ?>" class="form-control form-control-sm" placeholder="Cari komik...">
        <button class="btn btn-outline-primary btn-sm">Cari</button>
    </form>
    <a href="<?= base_url('komik/create') ?>" class="btn btn-kv-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Komik</a>
</div>
<div class="card kv-card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr><th>Cover</th><th>Kode</th><th>Judul &amp; Volume</th><th>Penulis</th><th>Genre</th><th>Hot</th><th>Stok</th><th>Rak</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php foreach ($komikList as $k): ?>
                    <?php $hasCover = ! empty($k['cover']) && is_file(FCPATH . 'uploads/covers/' . $k['cover']); ?>
                    <tr>
                        <td>
                            <?php if ($hasCover): ?>
                                <img src="<?= base_url('uploads/covers/' . rawurlencode($k['cover'])) ?>" alt="<?= esc($k['judul']) ?>" class="kv-table-thumb" loading="lazy">
                            <?php else: ?>
                                <div class="kv-table-thumb-placeholder"><i class="bi bi-book"></i></div>
                            <?php endif; ?>
                        </td>
                        <td class="fw-semibold"><?= esc($k['kode_komik']) ?></td>
                        <td><strong><?= esc($k['judul']) ?></strong> <small class="text-muted">Vol. <?= esc($k['volume']) ?></small></td>
                        <td><?= esc($k['penulis']) ?></td>
                        <td><span class="badge bg-info-subtle text-dark"><?= esc($k['nama_genre']) ?></span></td>
                        <td>
                            <form action="<?= base_url('komik/toggle-hot/' . $k['id']) ?>" method="post" class="d-inline">
                                <?= csrf_field() ?>
                                <?php if (! empty($k['is_hot'])): ?>
                                    <button type="submit" class="btn btn-sm kv-btn-hot-active" title="Klik untuk hapus dari Hot Comics">
                                        <i class="bi bi-fire"></i> HOT
                                    </button>
                                <?php else: ?>
                                    <button type="submit" class="btn btn-sm btn-outline-secondary" title="Klik untuk tandai sebagai Hot Comic">
                                        <i class="bi bi-fire"></i>
                                    </button>
                                <?php endif; ?>
                            </form>
                        </td>
                        <td><?= $k['stok_tersedia'] ?> / <?= $k['stok_total'] ?></td>
                        <td><?= esc($k['rak_lokasi']) ?></td>
                        <td>
                            <a href="<?= base_url('komik/edit/' . $k['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
                            <form action="<?= base_url('komik/delete/' . $k['id']) ?>" method="post" class="d-inline">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-danger btn-sm btn-confirm-delete" data-label="<?= esc($k['judul']) ?>">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
