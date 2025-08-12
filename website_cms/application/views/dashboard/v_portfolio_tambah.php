<div class="page-heading">
  <h3>Tambah Portfolio Baru</h3>
</div>

<div class="page-content">
  <section class="row">
    <div class="col-12">
      <a href="<?= base_url('dashboard/portfolio'); ?>" class="btn btn-outline-primary mb-3">
        <i class="bi bi-arrow-left"></i> Kembali
      </a>
      <div class="card">
        <div class="card-header"><h4>Form Portfolio</h4></div>
        <div class="card-body">
          <form action="<?= base_url('dashboard/portfolio/aksi_tambah'); ?>" method="post" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-8">
                    <div class="form-group mb-3">
                        <label for="judul">Judul Proyek</label>
                        <input type="text" name="judul" class="form-control" value="<?= set_value('judul'); ?>" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="deskripsi">Deskripsi Singkat</label>
                        <textarea name="deskripsi" class="form-control" rows="4" required><?= set_value('deskripsi'); ?></textarea>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group mb-3">
                        <label for="klien">Nama Klien</label>
                        <input type="text" name="klien" class="form-control" value="<?= set_value('klien'); ?>">
                    </div>
                    <div class="form-group mb-3">
                        <label for="tanggal_proyek">Tanggal Proyek</label>
                        <input type="date" name="tanggal_proyek" class="form-control" value="<?= set_value('tanggal_proyek'); ?>">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="link_proyek">Link Proyek (Opsional)</label>
                        <input type="url" name="link_proyek" class="form-control" placeholder="https://" value="<?= set_value('link_proyek'); ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="id_kategori">Kategori Portfolio</label>
                        <select name="id_kategori" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach($kategori_portfolio as $k) { ?>
                                <option value="<?php echo $k->id; ?>"><?php echo $k->nama_kategori; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                     <div class="form-group mb-3">
                        <label for="tema">Pilih Tema Tampilan</label>
                        <select name="tema" class="form-select" required>
                            <option value="">-- Pilih Tema --</option>
                            <option value="light">Light Card</option>
                            <option value="dark">Dark Card</option>
                            <option value="gradient">Gradient Overlay</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="gambar_utama">Gambar Utama</label>
                        <input type="file" name="gambar_utama" class="form-control" required>
                        <?php if(isset($upload_error)) { echo '<small class="text-danger">'.$upload_error.'</small>'; } ?>
                    </div>
                </div>
            </div>
            <div class="form-group">
              <button type="submit" class="btn btn-primary w-100">Simpan Portfolio</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>
</div>