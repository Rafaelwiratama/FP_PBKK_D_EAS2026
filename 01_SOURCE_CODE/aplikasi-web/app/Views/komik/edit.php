<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card kv-card p-4">
    <form method="post" action="<?= base_url('komik/update/' . $komik['id']) ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label">Kode Komik</label><input type="text" name="kode_komik" value="<?= esc(old('kode_komik', $komik['kode_komik'])) ?>" class="form-control" required></div>
            <div class="col-md-8"><label class="form-label">Judul Komik</label><input type="text" name="judul" value="<?= esc(old('judul', $komik['judul'])) ?>" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Penulis</label><input type="text" name="penulis" value="<?= esc(old('penulis', $komik['penulis'])) ?>" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Penerbit</label><input type="text" name="penerbit" value="<?= esc(old('penerbit', $komik['penerbit'])) ?>" class="form-control" required></div>
            <div class="col-md-2"><label class="form-label">Tahun</label><input type="number" name="tahun_terbit" value="<?= esc(old('tahun_terbit', $komik['tahun_terbit'])) ?>" class="form-control" required></div>
            <div class="col-md-2"><label class="form-label">Volume</label><input type="text" name="volume" value="<?= esc(old('volume', $komik['volume'])) ?>" class="form-control" required></div>
            <div class="col-md-3">
                <label class="form-label">Genre</label>
                <?php $selectedGenreVal = (string) old('genre_id', $komik['genre_id']); ?>
                <select name="genre_id" id="genreSelect" class="form-select" required>
                    <?php foreach ($genres as $g): ?>
                        <option value="<?= $g['id'] ?>" <?= $selectedGenreVal === (string) $g['id'] ? 'selected' : '' ?>><?= esc($g['nama_genre']) ?></option>
                    <?php endforeach; ?>
                    <option value="__new__" <?= $selectedGenreVal === '__new__' ? 'selected' : '' ?>>+ Tambah Genre Baru...</option>
                </select>
                <div id="genreBaruWrapper" class="mt-2 <?= $selectedGenreVal === '__new__' ? '' : 'd-none' ?>">
                    <input type="text" name="genre_baru" id="genreBaruInput" value="<?= esc(old('genre_baru')) ?>" class="form-control form-control-sm" placeholder="Ketik nama genre baru" maxlength="60" <?= $selectedGenreVal === '__new__' ? 'required' : '' ?>>
                </div>
            </div>
            <div class="col-md-3"><label class="form-label">Stok Total</label><input type="number" name="stok_total" value="<?= esc($komik['stok_total']) ?>" class="form-control" required></div>
            <div class="col-md-3"><label class="form-label">Stok Tersedia</label><input type="number" name="stok_tersedia" value="<?= esc($komik['stok_tersedia']) ?>" class="form-control" required></div>
            <div class="col-md-3"><label class="form-label">Rak Lokasi</label><input type="text" name="rak_lokasi" value="<?= esc($komik['rak_lokasi']) ?>" class="form-control" required></div>
            <div class="col-12"><label class="form-label">Sinopsis</label><textarea name="sinopsis" class="form-control" rows="3"><?= esc($komik['sinopsis']) ?></textarea></div>
            <div class="col-md-6">
                <label class="form-label">Cover Komik (Opsional, max 2MB)</label>
                <input type="file" name="cover" class="form-control" accept="image/*">
                <?php if (! empty($komik['cover']) && is_file(FCPATH . 'uploads/covers/' . $komik['cover'])): ?>
                    <div class="mt-2 d-flex align-items-center gap-2">
                        <img src="<?= base_url('uploads/covers/' . rawurlencode($komik['cover'])) ?>" alt="<?= esc($komik['judul']) ?>" class="kv-table-thumb">
                        <small class="text-muted">Cover saat ini: <?= esc($komik['cover']) ?></small>
                    </div>
                <?php endif; ?>
            </div>
            <div class="col-md-6 d-flex align-items-center">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" id="isHotSwitch" name="is_hot" value="1" <?= old('is_hot', $komik['is_hot'] ?? 0) ? 'checked' : '' ?>>
                    <label class="form-check-label fw-semibold" for="isHotSwitch">
                        <i class="bi bi-fire text-danger"></i> Tandai sebagai Hot Comic (tampil di Hot Comics)
                    </label>
                </div>
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-kv-primary">Perbarui Komik</button>
            <a href="<?= base_url('komik') ?>" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
<script>
(function () {
    const select = document.getElementById('genreSelect');
    const wrapper = document.getElementById('genreBaruWrapper');
    const input = document.getElementById('genreBaruInput');
    if (!select || !wrapper || !input) return;

    function toggleGenreBaru() {
        const isNew = select.value === '__new__';
        wrapper.classList.toggle('d-none', !isNew);
        input.required = isNew;
        if (isNew) input.focus();
    }

    select.addEventListener('change', toggleGenreBaru);
})();
</script>
<?= $this->endSection() ?>
