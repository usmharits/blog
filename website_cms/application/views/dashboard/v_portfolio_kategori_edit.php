<div class="page-heading">
    <h3>Edit Kategori Portfolio</h3>
</div>

<section class="section">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title">Form Edit Kategori</h4>
            <a href="<?= base_url('dashboard/portfolio-kategori'); ?>" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
        <div class="card-body">
            <form action="<?= base_url('dashboard/portfolio-kategori/aksi_update'); ?>" method="post">
                <input type="hidden" name="id" value="<?= $kategori->id; ?>">
                
                <div class="form-group mb-3">
                    <label for="nama_kategori">Nama Kategori</label>
                    <input type="text" name="nama_kategori" id="nama_kategori" class="form-control" value="<?= html_escape($kategori->nama_kategori); ?>" required>
                    <?= form_error('nama_kategori', '<small class="text-danger">', '</small>'); ?>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-primary w-100">Update Kategori</button>
                </div>
            </form>
        </div>
    </div>
</section>