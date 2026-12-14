<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card kv-card p-4">
    <form method="post" action="<?= base_url('komik/store') ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label">Kode Komik</label><input type="text" name="kode_komik" value="<?= old('kode_komik') ?>" class="form-control" placeholder="KMK-040" required></div>
            <div class="col-md-8"><label class="form-label">Judul Komik</label><input type="text" name="judul" value="<?= old('judul') ?>" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Penulis / Mangaka</label><input type="text" name="penulis" value="<?= old('penulis') ?>" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Penerbit</label><input type="text" name="penerbit" value="<?= old('penerbit') ?>" class="form-control" required></div>
            <div class="col-md-2"><label class="form-label">Tahun</label><input type="number" name="tahun_terbit" value="<?= old('tahun_terbit', date('Y')) ?>" class="form-control" required></div>
            <div class="col-md-2"><label class="form-label">Volume</label><input type="text" name="volume" value="<?= old('volume', '1') ?>" class="form-control" required></div>
            <div class="col-md-4">
                <label class="form-label">Genre</label>
                <select name="genre_id" id="genreSelect" class="form-select" required>
                    <?php foreach ($genres as $g): ?>
                        <option value="<?= $g['id'] ?>" <?= (string) old('genre_id') === (string) $g['id'] ? 'selected' : '' ?>><?= esc($g['nama_genre']) ?></option>
                    <?php endforeach; ?>
                    <option value="__new__" <?= old('genre_id') === '__new__' ? 'selected' : '' ?>>+ Tambah Genre Baru...</option>
                </select>
                <div id="genreBaruWrapper" class="mt-2 <?= old('genre_id') === '__new__' ? '' : 'd-none' ?>">
                    <input type="text" name="genre_baru" id="genreBaruInput" value="<?= esc(old('genre_baru')) ?>" class="form-control form-control-sm" placeholder="Ketik nama genre baru (mis. Manga, Boom! Studios)" maxlength="60" <?= old('genre_id') === '__new__' ? 'required' : '' ?>>
                </div>
            </div>
            <div class="col-md-4"><label class="form-label">Stok Total</label><input type="number" name="stok_total" value="<?= old('stok_total', 3) ?>" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Rak Lokasi</label><input type="text" name="rak_lokasi" value="<?= old('rak_lokasi', 'A-01') ?>" class="form-control" required></div>
            <div class="col-12"><label class="form-label">Sinopsis</label><textarea name="sinopsis" class="form-control" rows="3"><?= old('sinopsis') ?></textarea></div>
            <div class="col-md-6"><label class="form-label">Cover Komik (Opsional, max 2MB)</label><input type="file" name="cover" class="form-control" accept="image/*"></div>
            <div class="col-md-6 d-flex align-items-end">
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" role="switch" id="isHotSwitch" name="is_hot" value="1" <?= old('is_hot') ? 'checked' : '' ?>>
                    <label class="form-check-label fw-semibold" for="isHotSwitch">
                        <i class="bi bi-fire text-danger"></i> Tandai sebagai Hot Comic (tampil di Hot Comics)
                    </label>
                </div>
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-kv-primary">Simpan Komik</button>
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
