<div class="page-heading">
    <h3>Edit Artikel</h3>
</div>
<section class="section">
    <div class="card">
        <div class="card-header">
            <a href="<?php echo base_url('dashboard/artikel'); ?>" class="btn btn-outline-success">
                <i class="bi bi-arrow-left-circle"></i> Kembali
            </a>
        </div>
        <div class="card-body">
            <?php foreach ($artikel as $a) { ?>
                <form method="post" action="<?php echo base_url('dashboard/artikel_update'); ?>" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo $a->artikel_id; ?>">
                    
                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul Artikel</label>
                        <input type="text" name="judul" class="form-control" value="<?php echo $a->artikel_judul; ?>">
                        <?php echo form_error('judul'); ?>
                    </div>

                    <div class="mb-3">
                        <label for="konten" class="form-label">Konten Artikel</label>
                        <textarea class="form-control" name="konten" rows="6"><?php echo $a->artikel_konten; ?></textarea>
                        <?php echo form_error('konten'); ?>
                    </div>

                    <div class="mb-3">
                        <label for="kategori" class="form-label">Kategori</label>
                        <select name="kategori" class="form-select">
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($kategori as $k) { ?>
                                <option value="<?php echo $k->kategori_id; ?>" <?php echo ($a->artikel_kategori == $k->kategori_id) ? 'selected' : ''; ?>>
                                    <?php echo $k->kategori_nama; ?>
                                </option>
                            <?php } ?>
                        </select>
                        <?php echo form_error('kategori'); ?>
                    </div>

                    <div class="mb-3">
                        <label for="sampul" class="form-label">Gambar Sampul</label>
                        <input type="file" name="sampul" class="form-control">
                        <?php if (isset($gambar_error)) echo $gambar_error; ?>
                        <?php echo form_error('sampul'); ?>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" name="status" value="draft" class="btn btn-outline-warning">Simpan sebagai Draft</button>
                        <button type="submit" name="status" value="publish" class="btn btn-success">Publish</button>
                    </div>
                </form>
            <?php } ?>
        </div>
    </div>
</section>
