<div class="page-heading">
  <h3>Tambah Halaman Baru</h3>
</div>

<div class="page-content">
  <section class="row">
    <div class="col-12 col-md-12">
      <a href="<?= base_url('dashboard/page'); ?>" class="btn btn-outline-primary mb-3">
        <i class="bi bi-arrow-left"></i> Kembali
      </a>

      <div class="card">
        <div class="card-header">
          <h4>Form Halaman Baru</h4>
        </div>
        <div class="card-body">
          <form action="<?= base_url('dashboard/page_aksi'); ?>" method="post">
            <div class="form-group mb-3">
              <label for="judul">Judul Halaman</label>
              <input type="text" name="judul" class="form-control <?= form_error('judul') ? 'is-invalid' : ''; ?>" value="<?= set_value('judul'); ?>" placeholder="Masukkan judul halaman...">
              <div class="invalid-feedback"><?= form_error('judul'); ?></div>
            </div>

            <div class="form-group mb-3">
              <label for="konten">Konten Halaman</label>
              <textarea name="konten" id="summernote" class="form-control <?= form_error('konten') ? 'is-invalid' : ''; ?>" rows="10"><?= set_value('konten'); ?></textarea>
              <div class="invalid-feedback"><?= form_error('konten'); ?></div>
            </div>

            <div class="form-group">
              <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-save"></i> Simpan Halaman
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>
</div>