<style>
  /* 1. [TAMBAHAN] CSS untuk Kartu Artikel (disalin dari v_blog.php) */
  .portfolio-wrap {
    position: relative;
    overflow: hidden;
    border-radius: 10px;
    background: #1a1a1a;
    height: 100%;
  }
  .portfolio-wrap .portfolio-info {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    z-index: 2;
    padding: 20px;
    background: linear-gradient(to top, rgba(0, 0, 0, 0.95) 25%, transparent 100%);
  }
  .portfolio-wrap .portfolio-info h4,
  .portfolio-wrap .portfolio-info p,
  .portfolio-wrap .portfolio-info .category {
    color: #ffffff;
    text-shadow: 0px 1px 3px rgba(0, 0, 0, 0.7);
  }
  .portfolio-wrap .portfolio-info h4 {
    font-weight: 700;
    font-size: 1.1rem;
    margin-bottom: 8px;
  }
  .portfolio-wrap .portfolio-info p {
    color: rgba(255, 255, 255, 0.85);
    font-size: 14px;
    line-height: 1.5;
  }
  .portfolio-wrap .portfolio-info .category {
    display: inline-block;
    background-color: rgb(255, 217, 0);
    color: rgb(0, 0, 0);
    padding: 4px 10px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    border-radius: 1px;
    margin-bottom: 12px;
    text-shadow: none;
  }
  .portfolio-wrap img {
    height: 100%;
    width: 100%;
    object-fit: cover;
  }
  .portfolio-item a {
    text-decoration: none;
    display: block;
    height: 100%;
  }

  /* 2. CSS untuk Halaman Hasil Pencarian */
  .highlight {
    background-color: rgb(255, 217, 0);
    color: #000;
    padding: 0 2px;
    border-radius: 3px;
    font-weight: 700;
  }
  .search-form-page {
    margin-bottom: 40px;
  }
  .search-form-page input[type="text"] {
    width: 100%;
    border: 1px solid #e0e0e0;
    padding: 12px 20px;
    border-radius: 50px;
    font-size: 1rem;
    transition: all 0.3s;
  }
  .search-form-page input[type="text"]:focus {
    outline: none;
    border-color: var(--accent-color);
    box-shadow: 0 0 0 3px rgba(var(--accent-color-rgb), 0.2);
  }
  .search-empty-state {
    position: relative;
    overflow: hidden;
    background-color: #ffffff;
    border: 1px solid #f0f0f0;
    border-radius: 15px;
    padding: 50px 40px;
    text-align: center;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.07);
  }
  .search-empty-state .icon-container {
    width: 80px;
    height: 80px;
    background: rgba(var(--accent-color-rgb), 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 25px auto;
  }
  .search-empty-state .icon-container i {
    font-size: 3rem;
    color: var(--accent-color);
  }
  .search-empty-state h3 {
    font-size: 1.75rem;
    font-weight: 700;
    color: #333;
    margin-bottom: 10px;
  }
  .search-empty-state p {
    color: #6c757d;
    font-size: 1.1rem;
    max-width: 500px;
    margin-left: auto;
    margin-right: auto;
  }
  .search-empty-state .bg-circle-sm {
    position: absolute;
    background: linear-gradient(45deg, var(--accent-color), var(--secondary-color));
    opacity: 0.05;
    border-radius: 50%;
    z-index: 0;
    pointer-events: none;
  }
  .search-empty-state .circle-1 {
    width: 150px;
    height: 150px;
    top: -50px;
    left: -50px;
  }
  .search-empty-state .circle-2 {
    width: 120px;
    height: 120px;
    bottom: -60px;
    right: -40px;
  }
</style>

<section id="search-result-page" class="portfolio section light-background">

  <div class="container section-title" data-aos="fade-up">
    <h2>Hasil Pencarian untuk: "<?php echo html_escape($keyword); ?>"</h2>
    <p>Menampilkan <?php echo count($artikel); ?> artikel yang ditemukan.</p>
  </div>

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="search-form-page">
          <form action="<?php echo base_url('search'); ?>" method="get" class="mb-5">
              <input type="text" name="q" placeholder="Coba cari dengan kata kunci lain..." value="<?php echo html_escape($keyword); ?>">
          </form>
        </div>
      </div>
    </div>


    <div class="row gy-4 portfolio-container">

      <?php if (count($artikel) > 0) : ?>
          <?php 
              function highlight_text($text, $keyword) {
                if(empty($keyword)) return $text;
                return preg_replace('/(' . preg_quote($keyword, '/') . ')/i', '<span class="highlight">$1</span>', $text);
              }
          ?>
          <?php foreach ($artikel as $a) : ?>
            <div class="col-lg-4 col-md-6 portfolio-item">
              <a href="<?php echo base_url($a->artikel_slug); ?>"> 
                <div class="portfolio-wrap">
                  <?php if($a->artikel_sampul): ?>
                  <img src="<?php echo base_url('assets/sampul_pict/' . $a->artikel_sampul); ?>" class="img-fluid" alt="<?php echo $a->artikel_judul; ?>">
                  <?php else: ?>
                  <img src="<?php echo base_url('assets_frontend/img/portfolio/portfolio-1.jpg'); ?>" class="img-fluid" alt="Default Image">
                  <?php endif; ?>
                  <div class="portfolio-info">
                    <span class="category"><?php echo $a->kategori_nama; ?></span>
                    <h4><?php echo highlight_text(html_escape($a->artikel_judul), $keyword); ?></h4>
                    <p><?php echo highlight_text(word_limiter(strip_tags($a->artikel_konten), 15), $keyword); ?></p>
                  </div>
                </div>
              </a>
            </div>
          <?php endforeach; ?>

      <?php else : ?>
          <div class="col-12" data-aos="fade-up" data-aos-delay="200">
            <div class="search-empty-state">
              <div class="bg-circle-sm circle-1"></div>
              <div class="bg-circle-sm circle-2"></div>
              
              <div class="icon-container">
                <i class="bi bi-search"></i>
              </div>

              <h3>Oops! Tidak Ada Hasil</h3>
              <p>Kami tidak bisa menemukan artikel dengan kata kunci "<strong><?php echo html_escape($keyword); ?></strong>".</p>
              
              <div class="row justify-content-center mt-4">
                  <div class="col-lg-8">
                      <p class="text-muted mb-3">Silakan coba dengan kata kunci yang lain:</p>
                      <div class="search-form-page">
                        <form action="<?php echo base_url('search'); ?>" method="get">
                            <input type="text" name="q" placeholder="Cari lagi di sini...">
                        </form>
                      </div>
                  </div>
                </div>
            </div>
          </div>
      <?php endif; ?>

    </div>
  </div>

</section>