<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>
<a href="<?= base_url('katalog') ?>" class="btn btn-outline-secondary btn-sm mb-3"><i class="bi bi-arrow-left"></i> Kembali ke Katalog</a>
<div class="card kv-card p-4">
    <div class="row g-4">
        <div class="col-md-4">
            <?php if (! empty($komik['cover']) && is_file(FCPATH . 'uploads/covers/' . $komik['cover'])): ?>
                <div class="kv-detail-cover-box rounded-3 overflow-hidden shadow-sm">
                    <img src="<?= base_url('uploads/covers/' . rawurlencode($komik['cover'])) ?>" alt="<?= esc($komik['judul']) ?>" class="kv-detail-cover">
                </div>
            <?php else: ?>
                <div class="kv-cover-placeholder rounded-3" style="height: 360px;">
                    <span class="badge bg-warning text-dark mb-2"><?= esc($komik['nama_genre']) ?></span>
                    <h4 class="fw-bold"><?= esc($komik['judul']) ?></h4>
                    <small>Volume <?= esc($komik['volume']) ?></small>
                </div>
            <?php endif; ?>
        </div>
        <div class="col-md-8">
            <div class="d-flex flex-wrap gap-2 mb-2">
                <span class="badge bg-primary"><?= esc($komik['kode_komik']) ?></span>
                <span class="badge bg-warning text-dark"><?= esc($komik['nama_genre']) ?></span>
                <span class="badge bg-secondary">Vol. <?= esc($komik['volume']) ?></span>
                <?php if (! empty($komik['is_hot'])): ?>
                    <span class="badge kv-badge-hot"><i class="bi bi-fire"></i> HOT</span>
                <?php endif; ?>
            </div>
            <h2 class="fw-bold"><?= esc($komik['judul']) ?></h2>
            <p class="text-muted">Penulis: <strong><?= esc($komik['penulis']) ?></strong> | Penerbit: <?= esc($komik['penerbit']) ?> (<?= esc($komik['tahun_terbit']) ?>)</p>
            <p><?= esc($komik['sinopsis'] ?: 'Sinopsis belum ditambahkan.') ?></p>
            <div class="row g-3 mt-2">
                <div class="col-4"><div class="p-3 bg-light rounded"><strong>Rak Lokasi</strong><div><?= esc($komik['rak_lokasi']) ?></div></div></div>
                <div class="col-4"><div class="p-3 bg-light rounded"><strong>Stok Tersedia</strong><div><?= $komik['stok_tersedia'] ?> / <?= $komik['stok_total'] ?></div></div></div>
                <div class="col-4"><div class="p-3 bg-light rounded"><strong>Status</strong><div><?= $komik['stok_tersedia'] > 0 ? 'Bisa Dipinjam' : 'Habis' ?></div></div></div>
            </div>

            <div class="mt-4 p-3 rounded-3 border bg-light-subtle">
                <?php $role = session()->get('user_role'); ?>

                <?php if (session()->get('isLoggedIn') && $role === 'anggota'): ?>
                    <h6 class="fw-bold mb-2"><i class="bi bi-bookmark-plus-fill text-primary me-1"></i> Ajukan Peminjaman Komik</h6>
                    <?php if (! empty($existingActiveLoan)): ?>
                        <div class="alert alert-info mb-2 py-2 small">
                            <i class="bi bi-info-circle-fill me-1"></i>
                            Anda sudah memiliki transaksi aktif untuk komik ini (Kode: <strong><?= esc($existingActiveLoan['kode_pinjam']) ?></strong>, Status: <strong class="text-uppercase"><?= esc($existingActiveLoan['status']) ?></strong>).
                        </div>
                        <a href="<?= base_url('riwayat-pinjam/' . $existingActiveLoan['id']) ?>" class="btn btn-kv-primary btn-sm">
                            <i class="bi bi-eye me-1"></i> Lihat Detail Pengajuan
                        </a>
                    <?php elseif ($komik['stok_tersedia'] > 0): ?>
                        <p class="small text-muted mb-3">
                            Ajukan peminjaman langsung dari sini. Pengajuan Anda akan <strong>diverifikasi oleh Petugas</strong> perpustakaan sebelum status berubah menjadi dipinjam (denda keterlambatan Rp 2.000/hari).
                        </p>
                        <form method="post" action="<?= base_url('ajukan-pinjam/' . $komik['id']) ?>" class="row g-2 align-items-end">
                            <?= csrf_field() ?>
                            <div class="col-sm-4">
                                <label class="form-label small fw-semibold mb-1">Durasi Pinjam</label>
                                <select name="durasi" class="form-select form-select-sm">
                                    <option value="3">3 Hari</option>
                                    <option value="5">5 Hari</option>
                                    <option value="7" selected>7 Hari (Standar)</option>
                                    <option value="14">14 Hari</option>
                                </select>
                            </div>
                            <div class="col-sm-8">
                                <label class="form-label small fw-semibold mb-1">Catatan untuk Petugas (Opsional)</label>
                                <input type="text" name="catatan" value="<?= esc(old('catatan')) ?>" class="form-control form-control-sm" placeholder="Contoh: Rencana ambil siang ini di perpustakaan" maxlength="500">
                            </div>
                            <div class="col-12 mt-2 d-flex flex-wrap gap-2">
                                <button type="submit" class="btn btn-kv-accent btn-sm fw-semibold">
                                    <i class="bi bi-send-check me-1"></i> Ajukan Peminjaman
                                </button>
                                <a href="<?= base_url('riwayat-pinjam') ?>" class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-clock-history me-1"></i> Riwayat Pinjam Saya
                                </a>
                            </div>
                        </form>
                    <?php else: ?>
                        <p class="small text-danger mb-2">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i>
                            Stok komik ini sedang habis dipinjam seluruhnya. Silakan cek kembali secara berkala.
                        </p>
                        <a href="<?= base_url('riwayat-pinjam') ?>" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-clock-history me-1"></i> Lihat Riwayat Pinjam Saya
                        </a>
                    <?php endif; ?>
                <?php else: ?>
                    <h6 class="fw-bold mb-2"><i class="bi bi-info-circle-fill text-primary me-1"></i> Informasi Peminjaman Komik</h6>
                    <?php if ($komik['stok_tersedia'] > 0): ?>
                        <p class="small text-muted mb-3">
                            Anggota yang sudah login dapat langsung <strong>mengajukan peminjaman</strong> dari halaman ini, lalu pengajuan akan diverifikasi oleh <strong>Petugas</strong> perpustakaan (Rak <strong><?= esc($komik['rak_lokasi']) ?></strong> &bull; Kode <strong><?= esc($komik['kode_komik']) ?></strong>).
                        </p>
                    <?php else: ?>
                        <p class="small text-danger mb-3">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i>
                            Stok komik ini sedang habis dipinjam seluruhnya.
                        </p>
                    <?php endif; ?>
                    <div class="d-flex flex-wrap gap-2">
                        <?php if (! session()->get('isLoggedIn')): ?>
                            <a href="<?= base_url('login') ?>" class="btn btn-kv-accent btn-sm fw-semibold"><i class="bi bi-box-arrow-in-right me-1"></i> Masuk untuk Ajukan Pinjam</a>
                            <a href="<?= base_url('register') ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-person-plus me-1"></i> Daftar Anggota</a>
                        <?php elseif ($role === 'petugas'): ?>
                            <a href="<?= base_url('peminjaman?status=menunggu') ?>" class="btn btn-kv-primary btn-sm"><i class="bi bi-clipboard-check me-1"></i> Cek Pengajuan Menunggu</a>
                            <a href="<?= base_url('peminjaman/create') ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-plus-circle me-1"></i> Catat Transaksi Langsung</a>
                        <?php else: ?>
                            <a href="<?= base_url('peminjaman') ?>" class="btn btn-kv-primary btn-sm"><i class="bi bi-arrow-left-right me-1"></i> Lihat Data Peminjaman</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
