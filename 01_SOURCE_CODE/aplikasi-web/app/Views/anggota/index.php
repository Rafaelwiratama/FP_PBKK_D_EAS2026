<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="mb-3 text-end"><a href="<?= base_url('anggota/create') ?>" class="btn btn-kv-primary btn-sm">+ Tambah Anggota</a></div>
<div class="card kv-card p-3">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-dark"><tr><th>Kode</th><th>Nama</th><th>Email</th><th>No. HP</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
            <?php foreach ($anggotaList as $a): ?>
                <tr>
                    <td class="fw-semibold"><?= esc($a['kode_anggota']) ?></td>
                    <td><?= esc($a['nama_lengkap']) ?></td>
                    <td><?= esc($a['email']) ?></td>
                    <td><?= esc($a['no_hp']) ?></td>
                    <td><span class="badge bg-<?= $a['status'] === 'aktif' ? 'success' : 'secondary' ?>"><?= esc($a['status']) ?></span></td>
                    <td>
                        <a href="<?= base_url('anggota/edit/' . $a['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
                        <form action="<?= base_url('anggota/delete/' . $a['id']) ?>" method="post" class="d-inline">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-danger btn-sm btn-confirm-delete" data-label="<?= esc($a['nama_lengkap']) ?>">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
