<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="mb-3 text-end"><a href="<?= base_url('genre/create') ?>" class="btn btn-kv-primary btn-sm">+ Tambah Genre</a></div>
<div class="card kv-card p-3">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-dark"><tr><th>Nama Genre</th><th>Slug</th><th>Deskripsi</th><th>Jumlah Komik</th><th>Aksi</th></tr></thead>
        <tbody>
            <?php foreach ($genres as $g): ?>
                <tr>
                    <td class="fw-bold"><?= esc($g['nama_genre']) ?></td>
                    <td><code><?= esc($g['slug']) ?></code></td>
                    <td><?= esc($g['deskripsi']) ?></td>
                    <td><span class="badge bg-primary"><?= $g['total_komik'] ?></span></td>
                    <td>
                        <a href="<?= base_url('genre/edit/' . $g['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
                        <form action="<?= base_url('genre/delete/' . $g['id']) ?>" method="post" class="d-inline">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-danger btn-sm btn-confirm-delete" data-label="<?= esc($g['nama_genre']) ?>">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
