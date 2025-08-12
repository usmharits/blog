<div class="page-heading">
    <h3>Add Category</h3>
</div>

<section class="section">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Add Category Form</span>
            <a href="<?php echo base_url('dashboard/kategori'); ?>" class="btn btn-sm btn-secondary">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
        <div class="card-body">
            <form action="<?php echo base_url('dashboard/kategori_tambah_aksi'); ?>" method="post">
                <div class="form-group mb-3">
                    <label for="kategori_nama">Name of Category</label>
                    <input type="text" name="kategori_nama" id="kategori_nama" class="form-control" placeholder="Enter a Category Name" required>
                    <?php echo form_error('kategori_nama'); ?>
                </div>

                <div class="form-group mb-3">
                    <label for="kategori_slug">Category Slug</label>
                    <input type="text" name="kategori_slug" id="kategori_slug" class="form-control" placeholder="example: web-technology" required>
                    <small class="text-muted">Slug is URL-friendly (e.g. learn-html-basics)</small>
                    <?php echo form_error('kategori_slug'); ?>
                </div>

                <button type="submit" class="btn btn-primary">Save</button>
            </form>
        </div>
    </div>
</section>
