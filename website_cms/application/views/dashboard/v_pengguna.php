<div class="page-heading">
    <h3>Data Pengguna</h3>
    <p class="text-subtitle text-muted">Manajemen pengguna yang terdaftar di sistem.</p>
</div>

<div class="page-content">
    <section class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title m-0">Daftar Pengguna</h4>
                    <a href="<?= base_url('dashboard/pengguna_tambah'); ?>" class="btn btn-success btn-sm">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Pengguna
                    </a>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-hover table-striped" id="tabel-pengguna">
                        <thead class="thead-dark">
                            <tr>
                                <th width="5%">No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Username</th>
                                <th>Level</th>
                                <th>Status</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($pengguna as $p): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $p->pengguna_nama; ?></td>
                                <td><?= $p->pengguna_email; ?></td>
                                <td><?= $p->pengguna_username; ?></td>
                                <td><?= ucfirst($p->pengguna_level); ?></td>
                                <td>
                                    <?php if ($p->pengguna_status == 1): ?>
                                        <span class="badge bg-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Tidak Aktif</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="<?= base_url('dashboard/pengguna_edit/' . $p->pengguna_id); ?>" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="<?= base_url('dashboard/pengguna_hapus/' . $p->pengguna_id); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus pengguna ini?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($pengguna)): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted">Belum ada data pengguna.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
