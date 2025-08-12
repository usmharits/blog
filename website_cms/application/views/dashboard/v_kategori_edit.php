<div class="page-heading">
    <h3>Edit Kategori</h3>
</div>

<section class="section">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Form Edit Kategori</span>
            <a href="<?php echo base_url('dashboard/kategori'); ?>" class="btn btn-sm btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
        <div class="card-body">
            <?php foreach ($kategori as $k) { ?>
                <form method="post" action="<?php echo base_url('dashboard/kategori_update'); ?>">
                    <form method="post" action="<?php echo base_url('dashboard/kategori_update'); ?>">
    <input type="hidden" name="id" value="<?php echo $k->kategori_id; ?>">

    <div class="form-group mb-3">
        <label for="kategori">Nama Kategori</label>
        <input type="text" name="kategori" id="kategori" class="form-control" 
               placeholder="Masukkan Nama Kategori..." 
               value="<?php echo $k->kategori_nama; ?>" required>
        <?php echo form_error('kategori'); ?>
    </div>

    <div class="form-group mb-3">
        <label for="slug">Slug</label>
        <input type="text" name="slug" id="slug" class="form-control" 
               placeholder="Masukkan Slug Kategori..." 
               value="<?php echo $k->kategori_slug; ?>" required>
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            <?php } ?>
        </div>
    </div>
</section>
