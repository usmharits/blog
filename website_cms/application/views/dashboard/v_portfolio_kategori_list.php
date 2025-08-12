<div class="page-heading"><h3>Kategori Portfolio</h3></div>
<section class="section">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title">Daftar Kategori</h4>
            <a href="<?php echo base_url('dashboard/portfolio-kategori/tambah'); ?>" class="btn btn-sm btn-success"><i class="fas fa-plus"></i> Tambah Kategori</a>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead><tr><th width="5%">No</th><th>Nama Kategori</th><th>Slug</th><th width="15%">Aksi</th></tr></thead>
                <tbody>
                    <?php $no=1; foreach ($kategori as $k): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $k->nama_kategori; ?></td>
                        <td><?= $k->slug_kategori; ?></td>
                        <td>
                            <a href="<?= base_url('dashboard/portfolio-kategori/edit/' . $k->id); ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                            <a href="<?= base_url('dashboard/portfolio-kategori/hapus/' . $k->id); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>