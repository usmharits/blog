<section id="blog-page" class="portfolio section">
  <div class="container section-title" data-aos="fade-up">
    <h2>Blog</h2>
    <p>Telusuri semua artikel, berita, dan tulisan terbaru dari kami.</p>
  </div>
  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row justify-content-center">
      <div class="col-lg-6">
        <div class="search-form">
          <form action="<?php echo base_url('search'); ?>" method="get" class="mb-5">
              <input type="text" name="q" placeholder="Ketik kata kunci lalu tekan Enter...">
          </form>
        </div>
      </div>
    </div>
    <div class="row gy-4 portfolio-container">
      <?php if (count($artikel) > 0) : ?>
          <?php foreach ($artikel as $a) : ?>
            <div class="col-lg-4 col-md-6 portfolio-item">
              <a href="<?php echo base_url($a->artikel_slug); ?>"> 
                <div class="portfolio-wrap">
                  <?php if($a->artikel_sampul): ?><img src="<?php echo base_url('assets/sampul_pict/' . $a->artikel_sampul); ?>" class="img-fluid" alt="<?php echo html_escape($a->artikel_judul); ?>"><?php else: ?><img src="<?php echo base_url('assets_frontend/img/portfolio/portfolio-1.jpg'); ?>" class="img-fluid" alt="Default Image"><?php endif; ?>
                  <div class="portfolio-info">
                    <span class="category"><?php echo html_escape($a->kategori_nama); ?></span>
                    <h4><?php echo html_escape($a->artikel_judul); ?></h4>
                    <p><?php echo word_limiter(strip_tags($a->artikel_konten), 15); ?></p>
                  </div>
                </div>
              </a>
            </div>
          <?php endforeach; ?>
      <?php else : ?>
          <div class="col-12"><div class="alert alert-info text-center">Belum ada artikel yang dipublikasikan.</div></div>
      <?php endif; ?>
    </div>
    <div class="pagination d-flex justify-content-center mt-5">
      <?php echo $this->pagination->create_links(); ?>
    </div>
  </div>
</section>