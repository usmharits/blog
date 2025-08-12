<div class="page-heading">
    <h3>Tambah Artikel</h3>
</div>

<section class="section">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Form Tambah Artikel</h5>
            <a href="<?= base_url('dashboard/artikel'); ?>" class="btn btn-sm btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="card-body">
            <form method="post" action="<?= base_url('dashboard/artikel_aksi'); ?>" enctype="multipart/form-data">
                <div class="row">
                    <!-- Kiri: Judul & Konten -->
                    <div class="col-lg-9">
                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul Artikel</label>
                            <input type="text" id="judul" name="judul" class="form-control" placeholder="Masukan Judul Artikel..." value="<?= set_value('judul'); ?>">
                            <small class="text-danger"><?= form_error('judul'); ?></small>
                        </div>

                        <div class="mb-3">
                            <label for="summernote" class="form-label">Konten Artikel</label>
                            <textarea id="summernote" name="konten" class="form-control"><?= set_value('konten'); ?></textarea>
                            <small class="text-danger"><?= form_error('konten'); ?></small>
                        </div>
                    </div>

                    <!-- Kanan: Kategori, Gambar, Submit -->
                    <div class="col-lg-3">
                        <div class="mb-3">
                            <label for="kategori" class="form-label">Kategori</label>
                            <select id="kategori" class="form-select" name="kategori">
                                <option value="">-- Pilih Kategori --</option>
                                <?php foreach ($kategori as $k): ?>
                                    <option value="<?= $k->kategori_id; ?>" <?= set_value('kategori') == $k->kategori_id ? 'selected' : ''; ?>>
                                        <?= $k->kategori_nama; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-danger"><?= form_error('kategori'); ?></small>
                        </div>

                        <div class="mb-3">
                            <label for="sampul" class="form-label">Gambar Sampul</label>
                            <input type="file" id="sampul" name="sampul" class="form-control">
                            <?php if (isset($gambar_error)) echo '<small class="text-danger">' . $gambar_error . '</small>'; ?>
                            <small class="text-danger"><?= form_error('sampul'); ?></small>
                        </div>

                        <div class="d-grid gap-2">
                            <input type="submit" name="status" value="Draft" class="btn btn-warning">
                            <input type="submit" name="status" value="Publish" class="btn btn-success">
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
