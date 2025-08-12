<div class="page-heading">
    <h3>Data Halaman</h3>
    <p class="text-subtitle text-muted">Manajemen halaman website seperti Tentang Kami, Kontak, dll.</p>
</div>

<section class="section">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title">Daftar Halaman</h4>
            <a href="<?php echo base_url('dashboard/page_tambah'); ?>" class="btn btn-sm btn-success">
                <i class="fas fa-plus"></i> Buat Halaman Baru
            </a>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover" id="table-pages">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Judul Halaman</th>
                        <th>URL Slug</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    foreach ($halaman as $h) {
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $h->halaman_judul; ?></td>
                            <td>
                                <a href="<?= base_url('page/' . $h->halaman_slug); ?>" target="_blank">
                                    <?= 'page/' . $h->halaman_slug; ?>
                                </a>
                            </td>
                            <td>
                                <a target="_blank" href="<?= base_url('page/' . $h->halaman_slug); ?>" class="btn btn-sm btn-success" title="Lihat">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="<?= base_url('dashboard/page_edit/' . $h->halaman_id); ?>" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="<?= base_url('dashboard/page_hapus/' . $h->halaman_id); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus halaman ini?')" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                    <?php if (count($halaman) === 0): ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted">Belum ada halaman ditambahkan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>