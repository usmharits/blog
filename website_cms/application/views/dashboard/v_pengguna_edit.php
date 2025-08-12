<div class="page-heading">
    <h3>Edit Pengguna</h3>
    <p class="text-subtitle text-muted">Ubah data pengguna yang sudah ada di sistem.</p>
</div>

<div class="page-content">
    <section class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title m-0">Form Edit Pengguna</h4>
                    <a href="<?= base_url('dashboard/pengguna'); ?>" class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <?php foreach ($pengguna as $p) : ?>
                        <form method="post" action="<?= base_url('dashboard/pengguna_update'); ?>">
                            <input type="hidden" name="id" value="<?= $p->pengguna_id ?>">

                            <div class="form-group mb-3">
                                <label for="nama">Nama Pengguna</label>
                                <input type="text" class="form-control" name="nama" placeholder="Masukkan nama pengguna..." value="<?= $p->pengguna_nama; ?>" required>
                                <?= form_error('nama'); ?>
                            </div>

                            <div class="form-group mb-3">
                                <label for="email">Email Pengguna</label>
                                <input type="email" class="form-control" name="email" placeholder="Masukkan email pengguna..." value="<?= $p->pengguna_email; ?>" required>
                                <?= form_error('email'); ?>
                            </div>

                            <div class="form-group mb-3">
                                <label for="username">Username Pengguna</label>
                                <input type="text" class="form-control" name="username" placeholder="Masukkan username pengguna..." value="<?= $p->pengguna_username; ?>" required>
                                <?= form_error('username'); ?>
                            </div>

                            <div class="form-group mb-3">
                                <label for="password">Password Pengguna</label>
                                <input type="password" class="form-control" name="password" placeholder="Kosongkan jika tidak ingin mengubah password">
                                <small class="text-muted">Kosongkan jika tidak ingin mengubah password.</small>
                                <?= form_error('password'); ?>
                            </div>

                            <div class="form-group mb-3">
                                <label for="level">Level Pengguna</label>
                                <select class="form-select" name="level" required>
                                    <option value="">-- Pilih Level --</option>
                                    <option value="admin" <?= ($p->pengguna_level == "admin") ? "selected" : ""; ?>>Admin</option>
                                    <option value="penulis" <?= ($p->pengguna_level == "penulis") ? "selected" : ""; ?>>Penulis</option>
                                </select>
                                <?= form_error('level'); ?>
                            </div>

                            <div class="form-group mb-4">
                                <label for="status">Status Pengguna</label>
                                <select class="form-select" name="status" required>
                                    <option value="">-- Pilih Status --</option>
                                    <option value="1" <?= ($p->pengguna_status == "1") ? "selected" : ""; ?>>Aktif</option>
                                    <option value="0" <?= ($p->pengguna_status == "0") ? "selected" : ""; ?>>Tidak Aktif</option>
                                </select>
                                <?= form_error('status'); ?>
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-save"></i> Update Pengguna
                                </button>
                            </div>
                        </form>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
</div>
