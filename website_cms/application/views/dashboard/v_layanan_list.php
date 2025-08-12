<div class="page-heading"><h3>Manajemen Layanan</h3></div>
<section class="section">
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h4 class="card-title">Daftar Layanan</h4>
            <a href="<?= base_url('dashboard/layanan/tambah'); ?>" class="btn btn-sm btn-success"><i class="fas fa-plus"></i> Tambah Layanan</a>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead><tr><th>No</th><th>Ikon</th><th>Judul</th><th>Urutan</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    <?php $no=1; foreach($layanan as $l): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><i class="bi <?= $l->icon_layanan; ?> fs-4"></i></td>
                        <td><?= $l->judul_layanan; ?></td>
                        <td><?= $l->urutan; ?></td>
                        <td>
                            <?php if($l->status == 'tampil'): ?>
                                <span class="badge bg-success">Tampil</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Sembunyi</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="<?= base_url('dashboard/layanan/edit/' . $l->id); ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                            <a href="<?= base_url('dashboard/layanan/hapus/' . $l->id); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>