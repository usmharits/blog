<div class="page-heading">
  <h3>Pengaturan Website</h3>
  <p class="text-subtitle text-muted">Ubah informasi nama, deskripsi, logo, dan sosial media</p>
</div>

<section class="section">
  <div class="card">
    <div class="card-header">
      <h4 class="card-title">Form Pengaturan</h4>
    </div>
    <div class="card-body">
      <?php if (isset($_GET['alert']) && $_GET['alert'] == "sukses"): ?>
        <div class="alert alert-success">
          Pengaturan berhasil diupdate!
        </div>
      <?php endif; ?>

      <div class="row">
        <div class="col-md-8">
          <form action="<?= base_url('dashboard/pengaturan_update'); ?>" method="post" enctype="multipart/form-data">
            <div class="form-group">
              <label for="nama">Nama Website</label>
              <input type="text" name="nama" class="form-control" value="<?= $pengaturan->nama; ?>" placeholder="Masukkan nama website">
              <?= form_error('nama'); ?>
            </div>

            <div class="form-group">
              <label for="deskripsi">Deskripsi Website</label>
              <input type="text" name="deskripsi" class="form-control" value="<?= $pengaturan->deskripsi; ?>" placeholder="Masukkan deskripsi website">
              <?= form_error('deskripsi'); ?>
            </div>

            <div class="form-group">
              <label for="logo">Logo Website</label>
              <input type="file" name="logo" class="form-control">
              <small class="text-muted">Kosongkan jika tidak ingin mengganti logo</small>
            </div>

            <div class="form-group">
              <label for="link_facebook">Link Facebook</label>
              <input type="text" name="link_facebook" class="form-control" value="<?= $pengaturan->link_facebook; ?>" placeholder="https://facebook.com/namamu">
              <?= form_error('link_facebook'); ?>
            </div>

            <div class="form-group">
              <label for="link_twitter">Link Twitter</label>
              <input type="text" name="link_twitter" class="form-control" value="<?= $pengaturan->link_twitter; ?>" placeholder="https://twitter.com/namamu">
              <?= form_error('link_twitter'); ?>
            </div>

            <div class="form-group">
              <label for="link_instagram">Link Instagram</label>
              <input type="text" name="link_instagram" class="form-control" value="<?= $pengaturan->link_instagram; ?>" placeholder="https://instagram.com/evryuare">
              <?= form_error('link_instagram'); ?>
            </div>

            <div class="form-group">
              <label for="link_github">Link GitHub</label>
              <input type="text" name="link_github" class="form-control" value="<?= $pengaturan->link_github; ?>" placeholder="https://github.com/namamu">
              <?= form_error('link_github'); ?>
            </div>

            <div class="form-group">
              <button type="submit" class="btn btn-primary btn-block">Update</button>
            </div>
          </form>
        </div>

        <div class="col-md-4 text-center">
          <label class="mb-2">Logo Website Saat Ini</label>
          <img src="<?= base_url('assets/website_pict/' . $pengaturan->logo); ?>" class="img-fluid rounded shadow" alt="Logo Website" width="70%">
        </div>
      </div>
    </div>
  </div>
</section>
