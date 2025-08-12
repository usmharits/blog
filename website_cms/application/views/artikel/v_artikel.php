<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><b>Articles Data</b></h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <a href="<?php echo base_url('dashboard/artikel_tambah'); ?>">
                                <button class="btn btn-sm btn-success">
                                    Create New Article <i class="fas fa-plus"></i>
                                </button>
                            </a>
                        </div>

                        <div class="card-body">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th width="1%">No</th>
                                        <th>Date</th>
                                        <th>Title</th>
                                        <th>Author</th>
                                        <th>Category</th>
                                        <th width="10%">Image</th>
                                        <th>Status</th>
                                        <th width="15%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; foreach ($artikel as $a) { ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><?php echo date('d/m/y H:i', strtotime($a->artikel_tanggal)); ?></td>
                                            <td>
                                                <?php echo $a->artikel_judul; ?><br>
                                                <small class="text-muted">URL: <?php echo base_url().$a->artikel_slug; ?></small>
                                            </td>
                                            <td><?php echo $a->pengguna_nama; ?></td>
                                            <td><?php echo $a->kategori_nama; ?></td>
                                            <td>
                                                <img width="100%" class="img-responsive" src="<?php echo base_url('assets/sampul_pict/'.$a->artikel_sampul); ?>">
                                            </td>
                                            <td>
                                                <?php if ($a->artikel_status == "publish") {
                                                    echo "<span class='badge bg-success'>Publish</span>";
                                                } else {
                                                    echo "<span class='badge bg-danger'>Draft</span>";
                                                } ?>
                                            </td>
                                            <td>
                                                <!-- Tombol view selalu ditampilkan -->
                                                <a target="_blank" href="<?php echo base_url().$a->artikel_slug; ?>">
                                                    <button class="btn btn-sm btn-success" title="View"><i class="bi bi-eye"></i></button>
                                                </a>

                                                <?php
                                                $level = $this->session->userdata('level');
                                                $id_login = $this->session->userdata('id');

                                                if ($level == 'penulis') {
                                                    // Jika penulis dan artikelnya milik sendiri
                                                    if ($id_login == $a->artikel_author) {
                                                ?>
                                                        <a href="<?php echo base_url('dashboard/artikel_edit/' . $a->artikel_id); ?>">
                                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil-square"></i></button>
                                                        </a>
                                                        <a href="<?php echo base_url('dashboard/artikel_hapus/'.$a->artikel_id); ?>" onclick="return confirm('Yakin Hapus Data Ini ?')">
                                                            <button class="btn btn-sm btn-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                                        </a>
                                                <?php
                                                    }
                                                } else {
                                                    // Jika admin, tampilkan semua aksi
                                                ?>
                                                    <a href="<?php echo base_url('dashboard/artikel_edit/' . $a->artikel_id); ?>">
                                                        <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil-square"></i></button>
                                                    </a>
                                                    <a href="<?php echo base_url('dashboard/artikel_hapus/'.$a->artikel_id); ?>" onclick="return confirm('Yakin Hapus Data Ini ?')">
                                                        <button class="btn btn-sm btn-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                                    </a>
                                                <?php } ?>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
