<div class="page-heading">
  <h3>Edit Portfolio</h3>
</div>

<div class="page-content">
  <section class="row">
    <div class="col-12">
      <a href="<?= base_url('dashboard/portfolio'); ?>" class="btn btn-outline-primary mb-3">
        <i class="bi bi-arrow-left"></i> Kembali
      </a>
      <div class="card">
        <div class="card-header"><h4>Form Edit Portfolio</h4></div>
        <div class="card-body">
          <form action="<?= base_url('dashboard/portfolio/aksi_update'); ?>" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $portfolio->id; ?>">
            <div class="row">
                <div class="col-md-8">
                    <div class="form-group mb-3">
                        <label>Judul Proyek</label>
                        <input type="text" name="judul" class="form-control" value="<?= html_escape($portfolio->judul); ?>" required>
                    </div>
                    <div class="form-group mb-3">
                        <label>Deskripsi Singkat</label>
                        <textarea name="deskripsi" class="form-control" rows="4" required><?= html_escape($portfolio->deskripsi); ?></textarea>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group mb-3">
                        <label>Nama Klien</label>
                        <input type="text" name="klien" class="form-control" value="<?= html_escape($portfolio->klien); ?>">
                    </div>
                    <div class="form-group mb-3">
                        <label>Tanggal Proyek</label>
                        <input type="date" name="tanggal_proyek" class="form-control" value="<?= $portfolio->tanggal_proyek; ?>">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label>Link Proyek (Opsional)</label>
                        <input type="url" name="link_proyek" class="form-control" value="<?= $portfolio->link_proyek; ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="id_kategori">Kategori Portfolio</label>
                        <select name="id_kategori" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach($kategori_portfolio as $k) { ?>
                                <option value="<?php echo $k->id; ?>" <?php if($portfolio->id_kategori == $k->id){echo "selected";} ?>>
                                    <?php echo $k->nama_kategori; ?>
                                </option>
                            <?php } ?>
                        </select>
                        <?= form_error('id_kategori', '<small class="text-danger">', '</small>'); ?>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                     <div class="form-group mb-3">
                        <label>Pilih Tema Tampilan</label>
                        <select name="tema" class="form-select" required>
                            <option value="">-- Pilih Tema --</option>
                            <option value="light" <?= ($portfolio->tema == 'light') ? 'selected' : ''; ?>>Light Card</option>
                            <option value="dark" <?= ($portfolio->tema == 'dark') ? 'selected' : ''; ?>>Dark Card</option>
                            <option value="gradient" <?= ($portfolio->tema == 'gradient') ? 'selected' : ''; ?>>Gradient Overlay</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label>Ganti Gambar Utama (Opsional)</label>
                        <input type="file" name="gambar_utama" class="form-control">
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
                    </div>
                </div>
            </div>
            <div class="form-group mb-2">
                <img src="<?= base_url('assets/portfolio_pict/' . $portfolio->gambar_utama); ?>" width="200" class="mt-2 img-thumbnail">
            </div>
            <div class="form-group mt-4">
              <button type="submit" class="btn btn-primary w-100">Update Portfolio</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>
</div>