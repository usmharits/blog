<main class="main">
  <section id="portfolio-details" class="portfolio-details section">
    <div class="container" data-aos="fade-up">

      <div class="row justify-content-between gy-4 mt-4">
        <div class="col-lg-8" data-aos="fade-up">
          <div class="portfolio-details-slider swiper">
            <div class="swiper-wrapper align-items-center">

              <div class="swiper-slide">
                <img src="<?php echo base_url('assets/portfolio_pict/' . $portfolio->gambar_utama); ?>" alt="<?php echo html_escape($portfolio->judul); ?>" class="img-fluid">
              </div>

              <?php if(!empty($gallery_images)): ?>
                <?php foreach($gallery_images as $img): ?>
                  <div class="swiper-slide">
                    <img src="<?php echo base_url('assets/portfolio_pict/' . $img->nama_file); ?>" alt="Detail Proyek" class="img-fluid">
                  </div>
                <?php endforeach; ?>
              <?php endif; ?>

            </div>
            <div class="swiper-pagination"></div>
          </div>
        </div>

        <div class="col-lg-4" data-aos="fade-up">
          <div class="portfolio-info">
            <h3>Informasi Proyek</h3>
            <ul>
              <li><strong>Kategori</strong>: <?php echo html_escape($portfolio->nama_kategori); ?></li>
              <li><strong>Klien</strong>: <?php echo html_escape($portfolio->klien); ?></li>
              <li><strong>Tanggal Proyek</strong>: <?php echo date('d M Y', strtotime($portfolio->tanggal_proyek)); ?></li>
              <?php if($portfolio->link_proyek): ?>
                <li><strong>URL Proyek</strong>: <a href="<?php echo $portfolio->link_proyek; ?>" target="_blank"><?php echo $portfolio->link_proyek; ?></a></li>
              <?php endif; ?>
            </ul>
          </div>
        </div>
      </div>

      <div class="row justify-content-center">
        <div class="col-lg-12" data-aos="fade-up" data-aos-delay="100">
          <div class="portfolio-description">
            <h2><?php echo html_escape($portfolio->judul); ?></h2>
            <p><?php echo nl2br(html_escape($portfolio->deskripsi)); ?></p>
          </div>
        </div>
      </div>
      
    </div>
  </section>
</main>