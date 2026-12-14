<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center py-3">
    <div class="col-md-6">
        <div class="card kv-card p-4">
            <h3 class="fw-bold text-center mb-3">Registrasi Anggota KOMIKVERSE</h3>
            <?php if ($errors = session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger small"><ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?></ul></div>
            <?php endif; ?>
            <form method="post" action="<?= base_url('register') ?>">
                <?= csrf_field() ?>
                <div class="mb-3"><label class="form-label">Nama Lengkap</label><input type="text" name="nama" value="<?= old('nama') ?>" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" value="<?= old('email') ?>" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">No. HP</label><input type="text" name="no_hp" value="<?= old('no_hp') ?>" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Alamat</label><textarea name="alamat" class="form-control" rows="2" required><?= old('alamat') ?></textarea></div>
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Konfirmasi Password</label><input type="password" name="password_confirm" class="form-control" required></div>
                </div>
                <button type="submit" class="btn btn-kv-primary w-100 fw-bold py-2">Daftar Sekarang</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
