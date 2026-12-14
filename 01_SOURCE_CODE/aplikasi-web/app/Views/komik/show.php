<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card kv-card p-4">
    <div class="row g-4 align-items-start">
        <?php if (! empty($komik['cover']) && is_file(FCPATH . 'uploads/covers/' . $komik['cover'])): ?>
            <div class="col-md-3">
                <img src="<?= base_url('uploads/covers/' . rawurlencode($komik['cover'])) ?>" alt="<?= esc($komik['judul']) ?>" class="img-fluid rounded-3 shadow-sm">
            </div>
        <?php endif; ?>
        <div class="<?= (! empty($komik['cover']) && is_file(FCPATH . 'uploads/covers/' . $komik['cover'])) ? 'col-md-9' : 'col-12' ?>">
            <h4><?= esc($komik['judul']) ?> <span class="badge bg-primary"><?= esc($komik['kode_komik']) ?></span></h4>
            <p class="text-muted"><?= esc($komik['penulis']) ?> | <?= esc($komik['penerbit']) ?> (<?= esc($komik['tahun_terbit']) ?>) | Genre: <?= esc($komik['nama_genre']) ?></p>
            <p><?= esc($komik['sinopsis']) ?></p>
            <a href="<?= base_url('komik') ?>" class="btn btn-secondary btn-sm">Kembali</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
