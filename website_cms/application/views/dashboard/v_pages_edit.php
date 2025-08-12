<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1><b>Data Halaman</b> <small>manajemen halaman website</small></h1>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="row">
      <div class="col-lg-12">
        <a href="<?php echo base_url('dashboard/page'); ?>">
          <button class="btn btn-sm btn-success mb-3">Kembali</button>
        </a>

        <div class="card card-outline card-info">
          <div class="card-header">
            <h3 class="card-title">
              <i class="nav-icon fas fa-copy"></i> Data Halaman <small>Edit Halaman Website</small>
            </h3>
          </div>

          <div class="card-body">
            <?php foreach ($halaman as $h) : ?>
              <form method="post" action="<?php echo base_url('dashboard/page_update'); ?>">
                <div class="row">
                  <div class="col-lg-12">
                    <div class="form-group">
                      <label>Judul Halaman</label>
                      <input type="hidden" name="id" class="form-control" value="<?php echo $h->halaman_id; ?>">
                      <input type="text" name="judul" class="form-control" placeholder="Masukan Judul Halaman..." value="<?php echo $h->halaman_judul; ?>">
                      <?php echo form_error('judul'); ?>
                    </div>

                    <div class="form-group">
                      <label>Konten Halaman</label>
                      <?php echo form_error('konten'); ?>
                      <textarea class="form-control" name="konten" id="summernote"><?php echo $h->halaman_konten; ?></textarea>
                    </div>
                  </div>

                  <div class="col-lg-12">
                    <div class="form-group">
                      <input type="submit" value="Update" class="btn btn-sm btn-success btn-block">
                    </div>
                  </div>
                </div>
              </form>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>