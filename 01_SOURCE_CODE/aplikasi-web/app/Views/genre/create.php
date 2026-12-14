<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card kv-card p-4">
    <form method="post" action="<?= base_url('genre/store') ?>">
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label">Nama Genre</label><input type="text" name="nama_genre" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="deskripsi" class="form-control" rows="3"></textarea></div>
        <button class="btn btn-kv-primary">Simpan</button>
        <a href="<?= base_url('genre') ?>" class="btn btn-secondary">Batal</a>
    </form>
</div>
<?= $this->endSection() ?>
