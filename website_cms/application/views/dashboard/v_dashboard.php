<div class="page-heading">
    <h3><i class="bi bi-house-fill"></i> Dashboard</h3>
    <p class="text-subtitle text-muted">Welcome to your dashboard panel.</p>
</div>

<div class="page-content">
    <section class="row">
        <!-- Ringkasan Data -->
        <div class="row">
            <div class="col-6 col-lg-3 col-md-6">
                <a href="<?= base_url('dashboard/artikel'); ?>" style="text-decoration: none;">
                    <div class="card shadow-sm">
                        <div class="card-body d-flex align-items-center">
                            <div class="avatar bg-primary me-3">
                                <span class="avatar-content"><i class="bi bi-file-earmark-text text-white fs-4"></i></span>
                            </div>
                            <div>
                                <h6 class="text-muted mb-0">Artikel</h6>
                                <h5 class="mb-0"><?php echo $jumlah_artikel; ?></h5>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-6 col-lg-3 col-md-6">
                <a href="<?= base_url('dashboard/kategori'); ?>" style="text-decoration: none;">
                    <div class="card shadow-sm">
                        <div class="card-body d-flex align-items-center">
                            <div class="avatar bg-success me-3">
                                <span class="avatar-content"><i class="bi bi-grid-1x2-fill text-white fs-4"></i></span>
                            </div>
                            <div>
                                <h6 class="text-muted mb-0">Kategori</h6>
                                <h5 class="mb-0"><?php echo $jumlah_kategori; ?></h5>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-6 col-lg-3 col-md-6">
                <a href="<?= base_url('pengguna'); ?>" style="text-decoration: none;">
                    <div class="card shadow-sm">
                        <div class="card-body d-flex align-items-center">
                            <div class="avatar bg-warning me-3">
                                <span class="avatar-content"><i class="bi bi-people-fill text-white fs-4"></i></span>
                            </div>
                            <div>
                                <h6 class="text-muted mb-0">Pengguna</h6>
                                <h5 class="mb-0"><?php echo $jumlah_pengguna; ?></h5>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-6 col-lg-3 col-md-6">
                <a href="<?= base_url('pages'); ?>" style="text-decoration: none;">
                    <div class="card shadow-sm">
                        <div class="card-body d-flex align-items-center">
                            <div class="avatar bg-danger me-3">
                                <span class="avatar-content"><i class="bi bi-files text-white fs-4"></i></span>
                            </div>
                            <div>
                                <h6 class="text-muted mb-0">Halaman</h6>
                                <h5 class="mb-0"><?php echo $jumlah_halaman; ?></h5>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Info Login -->
        <div class="card">
            <div class="card-body">
                <h4>You've successfully logged in</h4>
                <p>You're logged in as <strong><?php echo ucfirst($this->session->userdata('nama')); ?></strong></p>
                <hr>
                <p><b>User ID:</b> <?php echo $this->session->userdata('id'); ?></p>
                <p><b>Username:</b> <?php echo $this->session->userdata('username'); ?></p>
                <p><b>Level:</b> <?php echo ucfirst($this->session->userdata('level')); ?></p>
            </div>
        </div>
    </section>
</div>
