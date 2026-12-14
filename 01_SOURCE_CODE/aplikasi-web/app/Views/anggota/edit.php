<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card kv-card p-4">
    <form method="post" action="<?= base_url('anggota/update/' . $anggota['id']) ?>">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label">Kode Anggota</label><input type="text" name="kode_anggota" value="<?= esc($anggota['kode_anggota']) ?>" class="form-control" required></div>
            <div class="col-md-8"><label class="form-label">Nama Lengkap</label><input type="text" name="nama_lengkap" value="<?= esc($anggota['nama_lengkap']) ?>" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" value="<?= esc($anggota['email']) ?>" class="form-control" required></div>
            <div class="col-md-3"><label class="form-label">No. HP</label><input type="text" name="no_hp" value="<?= esc($anggota['no_hp']) ?>" class="form-control" required></div>
            <div class="col-md-3"><label class="form-label">Status</label><select name="status" class="form-select"><option value="aktif" <?= $anggota['status'] === 'aktif' ? 'selected' : '' ?>>Aktif</option><option value="nonaktif" <?= $anggota['status'] === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option></select></div>
            <div class="col-12"><label class="form-label">Alamat</label><textarea name="alamat" class="form-control" rows="2" required><?= esc($anggota['alamat']) ?></textarea></div>
        </div>
        <div class="mt-3"><button class="btn btn-kv-primary">Perbarui</button> <a href="<?= base_url('anggota') ?>" class="btn btn-secondary">Batal</a></div>
    </form>
</div>
<?= $this->endSection() ?>
