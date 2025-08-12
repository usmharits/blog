<div class="page-heading">
    <h3>Dashboard <small class="text-muted">Control Panel</small></h3>
</div>

<div class="page-content">
    <section class="row">
        <!-- Ringkasan 4 box -->
        <div class="col-12 col-lg-9">
            <div class="row">

                <!-- Artikel -->
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-body px-3 py-4-5 d-flex align-items-center">
                            <div class="avatar avatar-xl bg-info me-3">
                                <i class="bi bi-file-earmark-text fs-4 text-white"></i>
                            </div>
                            <div>
                                <h6 class="text-muted font-semibold">Artikel</h6>
                                <h6 class="font-extrabold mb-0"><?php echo $jumlah_artikel; ?></h6>
                                <a href="<?php echo base_url('dashboard/artikel'); ?>" class="text-primary small d-block mt-1">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kategori -->
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-body px-3 py-4-5 d-flex align-items-center">
                            <div class="avatar avatar-xl bg-success me-3">
                                <i class="bi bi-grid-1x2-fill fs-4 text-white"></i>
                            </div>
                            <div>
                                <h6 class="text-muted font-semibold">Kategori</h6>
                                <h6 class="font-extrabold mb-0"><?php echo $jumlah_kategori; ?></h6>
                                <a href="<?php echo base_url('dashboard/kategori'); ?>" class="text-success small d-block mt-1">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pengguna -->
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-body px-3 py-4-5 d-flex align-items-center">
                            <div class="avatar avatar-xl bg-warning me-3">
                                <i class="bi bi-people-fill fs-4 text-white"></i>
                            </div>
                            <div>
                                <h6 class="text-muted font-semibold">Pengguna</h6>
                                <h6 class="font-extrabold mb-0"><?php echo $jumlah_pengguna; ?></h6>
                                <a href="<?php echo base_url('dashboard/pengguna'); ?>" class="text-warning small d-block mt-1">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Halaman -->
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-body px-3 py-4-5 d-flex align-items-center">
                            <div class="avatar avatar-xl bg-danger me-3">
                                <i class="bi bi-files fs-4 text-white"></i>
                            </div>
                            <div>
                                <h6 class="text-muted font-semibold">Halaman</h6>
                                <h6 class="font-extrabold mb-0"><?php echo $jumlah_halaman; ?></h6>
                                <a href="<?php echo base_url('dashboard/page'); ?>" class="text-danger small d-block mt-1">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Selamat Datang Card -->
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h4>Selamat Datang!</h4>
                </div>
                <div class="card-body">
                    <?php
                        $id_user = $this->session->userdata('id');
                        $user = $this->db->query("SELECT * FROM pengguna WHERE pengguna_id='$id_user'")->row();
                    ?>
                    <div class="table-responsive">
                        <table class="table table-borderless">
                            <tr>
                                <th width="20%">Nama</th>
                                <td>: <?php echo $user->pengguna_nama; ?></td>
                            </tr>
                            <tr>
                                <th>Username</th>
                                <td>: <?php echo $this->session->userdata('username'); ?></td>
                            </tr>
                            <tr>
                                <th>Hak Akses</th>
                                <td>: <?php echo $this->session->userdata('level'); ?></td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>: Aktif</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </section>
</div>
