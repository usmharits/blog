<div class="page-heading">
    <h3>Tambah Pengguna</h3>
    <p class="text-subtitle text-muted">Form untuk menambahkan pengguna baru ke dalam sistem.</p>
</div>

<div class="page-content">
    <section class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title m-0">Form Tambah Pengguna</h4>
                    <a href="<?= base_url('dashboard/pengguna'); ?>" class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form method="post" action="<?= base_url('dashboard/pengguna_tambah_aksi'); ?>">
                        <div class="form-group mb-3">
                            <label for="nama">Nama Pengguna</label>
                            <input type="text" class="form-control" name="nama" placeholder="Masukkan nama pengguna..." required>
                            <?= form_error('nama'); ?>
                        </div>

                        <div class="form-group mb-3">
                            <label for="email">Email Pengguna</label>
                            <input type="email" class="form-control" name="email" placeholder="Masukkan email pengguna..." required>
                            <?= form_error('email'); ?>
                        </div>

                        <div class="form-group mb-3">
                            <label for="username">Username Pengguna</label>
                            <input type="text" class="form-control" name="username" placeholder="Masukkan username pengguna..." required>
                            <?= form_error('username'); ?>
                        </div>

                        <div class="form-group mb-3">
                            <label for="password">Password Pengguna</label>
                            <input type="password" class="form-control" name="password" placeholder="Masukkan password pengguna..." required>
                            <?= form_error('password'); ?>
                        </div>

                        <div class="form-group mb-3">
                            <label for="level">Level Pengguna</label>
                            <select class="form-select" name="level" required>
                                <option value="">-- Pilih Level --</option>
                                <option value="admin">Admin</option>
                                <option value="penulis">Penulis</option>
                            </select>
                            <?= form_error('level'); ?>
                        </div>

                        <div class="form-group mb-4">
                            <label for="status">Status Pengguna</label>
                            <select class="form-select" name="status" required>
                                <option value="">-- Pilih Status --</option>
                                <option value="1">Aktif</option>
                                <option value="0">Tidak Aktif</option>
                            </select>
                            <?= form_error('status'); ?>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-save"></i> Simpan Pengguna
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
