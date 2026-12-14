<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center py-4">
    <div class="col-md-5">
        <div class="card kv-card p-4">
            <h3 class="fw-bold text-center mb-1">Masuk ke KOMIKVERSE</h3>
            <p class="text-muted text-center small mb-4">Gunakan akun Admin, Petugas, atau Anggota Anda</p>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger small"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success small"><?= esc(session()->getFlashdata('success')) ?></div>
            <?php endif; ?>
            <form method="post" action="<?= base_url('login') ?>">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" value="<?= old('email') ?>" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-kv-accent w-100 fw-bold py-2">Masuk</button>
            </form>
            <div class="text-center mt-3 small">
                Belum punya akun anggota? <a href="<?= base_url('register') ?>">Daftar di sini</a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
