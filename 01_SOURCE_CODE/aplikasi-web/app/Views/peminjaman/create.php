<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card kv-card p-4">
    <form method="post" action="<?= base_url('peminjaman/store') ?>">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Pilih Anggota</label>
                <select name="anggota_id" class="form-select" required>
                    <?php foreach ($anggotaList as $a): ?>
                        <option value="<?= $a['id'] ?>"><?= esc($a['kode_anggota'] . ' - ' . $a['nama_lengkap']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3"><label class="form-label">Tanggal Pinjam</label><input type="date" name="tanggal_pinjam" value="<?= date('Y-m-d') ?>" class="form-control" required></div>
            <div class="col-md-3"><label class="form-label">Jatuh Tempo</label><input type="date" name="tanggal_jatuh_tempo" value="<?= date('Y-m-d', strtotime('+7 days')) ?>" class="form-control" required></div>
            <div class="col-12">
                <label class="form-label">Pilih Komik yang Dipinjam (bisa pilih lebih dari satu)</label>
                <select name="komik_id[]" class="form-select" multiple size="6" required>
                    <?php foreach ($komikList as $k): ?>
                        <option value="<?= $k['id'] ?>"><?= esc($k['kode_komik'] . ' - ' . $k['judul'] . ' Vol. ' . $k['volume'] . ' (Stok: ' . $k['stok_tersedia'] . ')') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12"><label class="form-label">Catatan (Opsional)</label><input type="text" name="catatan" class="form-control" placeholder="Contoh: Kondisi komik baik, pinjam mingguan"></div>
        </div>
        <div class="mt-3"><button class="btn btn-kv-primary">Simpan Transaksi</button> <a href="<?= base_url('peminjaman') ?>" class="btn btn-secondary">Batal</a></div>
    </form>
</div>
<?= $this->endSection() ?>
