<section id="hero" class="hero section">
  <div class="hero-content">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6" data-aos="fade-right" data-aos-delay="100">
          <div class="hero-text">
            <h1><?php echo html_escape($pengaturan->nama); ?></h1>
            <p class="lead">I'm a Web Developer & IT Enthusiast</p>
            <p class="description"><?php echo html_escape($pengaturan->deskripsi); ?></p>
            <div class="hero-actions">
              <a href="#portfolio" class="btn btn-primary scrollto">Lihat Artikel</a>
              <a href="#contact" class="btn btn-outline scrollto">Hubungi Saya</a>
            </div>
          </div>
        </div>
        <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
          <div class="hero-visual">
            <div class="profile-container">
              <div class="profile-background"></div>
              <img src="<?php echo base_url('assets_frontend/img/profile/profile-2.webp'); ?>" alt="Profil" class="profile-image">
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section><section id="about" class="about section">
  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row">
      <div class="col-lg-5" data-aos="zoom-in" data-aos-delay="200">
        <div class="profile-card">
          <div class="profile-header">
            <div class="profile-image">
              <img src="<?php echo base_url('assets_frontend/img/profile/profile-square-3.webp'); ?>" alt="Profile Image" class="img-fluid">
            </div>
          </div>
          <div class="profile-content">
            <h3>Harits</h3> 
            <p class="profession">Content Writer</p>
            <div class="contact-links">
              <a href="mailto:emailnya.haritz@gmail.com" class="contact-item"><i class="bi bi-envelope"></i> emailnya.haritz@gmail.com</a>
              <a href="https://wa.me/6287776656158" class="contact-item"><i class="bi bi-envelope"></i> WhatsApp</a>
              <a href="https://www.google.com/maps/place/Kec.+Umbulharjo,+Kota+Yogyakarta,+Daerah+Istimewa+Yogyakarta/@-7.815214,110.3659804,14z/data=!3m1!4b1!4m6!3m5!1s0x2e7a57730547d829:0x4027a76e35300f0!8m2!3d-7.816772!4d110.3838939!16s%2Fg%2F1232pllb?entry=ttu&g_ep=EgoyMDI1MDYyOS4wIKXMDSoASAFQAw%3D%3D" class="contact-item"><i class="bi bi-geo-alt"></i> Yogyakarta, Indonesia</a>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-7" data-aos="fade-left" data-aos-delay="300">
        <div class="about-content">
          <div class="section-header">
            <span class="badge-text">Get to Know Me</span>
            <h2>Passionate About Creating Digital Experiences</h2>
          </div>
          <div class="description">
            <p>Saya adalah seorang Content Writer dan Mahasiswa Teknik Informatika yang punya semangat besar dalam menciptakan pengalaman digital yang bermakna. Latar belakang saya di dunia IT membuat saya terbiasa berpikir sistematis, sementara dunia menulis membantu saya menyampaikan pesan dengan gaya yang jelas, engaging, dan tepat sasaran.</p>
            <p>Selama beberapa tahun terakhir, saya aktif menulis konten mulai dari artikel blog, naskah kampanye media sosial, hingga teks untuk kebutuhan organisasi dan proyek pribadi. Saya percaya bahwa menulis bukan cuma tentang merangkai kata, tapi tentang bagaimana menyampaikan makna yang bisa nyambung dengan audiens.</p>
            <p>Saya terbiasa bekerja dengan tenggat waktu, menjaga kualitas tulisan, dan terbuka terhadap feedback. Di luar itu, saya juga terlibat aktif dalam organisasi kemahasiswaan, yang memperkuat kemampuan saya dalam berkomunikasi, memimpin, dan menyusun strategi konten.</p>
            <p>Bagi saya, menulis adalah tempat di mana logika bertemu dengan empati. Dan setiap tulisan yang saya buat, selalu saya mulai dengan satu pertanyaan sederhana: “Apa yang bisa saya bantu sampaikan dengan lebih baik hari ini?”</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section><section id="resume" class="resume section">
  <div class="container section-title" data-aos="fade-up">
    <h2>Resume</h2>
    <p>Ringkasan perjalanan profesional dan pendidikan saya.</p>
  </div>
  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row">
      <div class="col-lg-6">
        <h3 class="resume-title">Pendidikan</h3>
        <div class="resume-item">
          <h4>Software Engineering</h4>
          <h5>2019 - 2022</h5>
          <p><em>SMKS Muhammadiyah 1 Muntilan</em></p>
          <h4>Teknik Informatika</h4>
          <h5>2022 - now</h5>
          <p><em>STMIK Bina Patria</em></p>
        </div>
      </div>
      <div class="col-lg-6">
        <h3 class="resume-title">Pengalaman</h3>
        <div class="resume-item">
          <h4>Front-End Developer Assistant</h4>
          <h5>2023</h5>
          <p><em>Internship</em></p>
          <h4>Content Writer</h4>
          <h5>2020 - now</h5>
          <p><em>Freelance</em></p>
        </div>
      </div>
    </div>
  </div>

  </section><section id="#" class="portfolio section">
  <div class="container section-title" data-aos="fade-up">
    <h2>Latest Articles</h2>
    <p>Artikel terbaru dari blog kami.</p>
  </div>
  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row gy-4 portfolio-container">
      <?php if (!empty($artikel)): ?>
        <?php foreach($artikel as $a): ?>
        <div class="col-lg-4 col-md-6 portfolio-item">
          <a href="<?php echo base_url($a->artikel_slug); ?>"> 
            <div class="portfolio-wrap">
              <?php if($a->artikel_sampul): ?>
                <img src="<?php echo base_url('assets/sampul_pict/' . $a->artikel_sampul); ?>" class="img-fluid" alt="<?php echo html_escape($a->artikel_judul); ?>">
              <?php else: ?>
                <img src="<?php echo base_url('assets_frontend/img/portfolio/portfolio-1.webp'); ?>" class="img-fluid" alt="Default Image">
              <?php endif; ?>
              <div class="portfolio-info">
                <span class="category"><?php echo html_escape($a->kategori_nama); ?></span>
                <h4><?php echo html_escape($a->artikel_judul); ?></h4>
                <p><?php echo word_limiter(strip_tags($a->artikel_konten), 15); ?></p>
              </div>
            </div>
          </a>
        </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12"><p class="text-center text-muted">Belum ada artikel untuk ditampilkan.</p></div>
      <?php endif; ?>
    </div>
  </div>

<section id="portfolio" class="portfolio section">
  <div class="container section-title" data-aos="fade-up">
    <h2>Portfolio</h2>
    <p>Beberapa proyek pilihan yang merepresentasikan keahlian dan dedikasi saya.</p>
  </div>

  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">
      <div class="row">
        <div class="col-lg-3 filter-sidebar">
          <div class="filters-wrapper" data-aos="fade-right" data-aos-delay="150">
            <ul class="portfolio-filters isotope-filters">
              <li data-filter="*" class="filter-active">All Projects</li>
              <?php if(!empty($portfolio_kategori)): ?>
                <?php foreach($portfolio_kategori as $kat): ?>
                  <li data-filter=".filter-<?php echo html_escape($kat->slug_kategori); ?>"><?php echo html_escape($kat->nama_kategori); ?></li>
                <?php endforeach; ?>
              <?php endif; ?>
            </ul>
          </div>
        </div>

        <div class="col-lg-9">
          <div class="row gy-4 portfolio-container isotope-container" data-aos="fade-up" data-aos-delay="200">
            
            <?php if (!empty($portfolio_items)): ?>
              <?php foreach($portfolio_items as $item): ?>
                <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-<?php echo html_escape($item->slug_kategori); ?>">
                  <div class="portfolio-wrap">
                    <img src="<?php echo base_url('assets/portfolio_pict/' . $item->gambar_utama); ?>" class="img-fluid" alt="">
                    <div class="portfolio-info">
                      <div class="content">
                        <span class="category"><?php echo html_escape($item->nama_kategori); ?></span>
                        <h4><?php echo html_escape($item->judul); ?></h4>
                        <div class="portfolio-links">
                          <a href="<?php echo base_url('assets/portfolio_pict/' . $item->gambar_utama); ?>" class="glightbox" title="<?php echo html_escape($item->judul); ?>"><i class="bi bi-plus-lg"></i></a>
                          <a href="<?php echo base_url('portfolio/' . $item->id); ?>" title="More Details"><i class="bi bi-arrow-right"></i></a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div><?php endforeach; ?>
            <?php else: ?>
              <div class="col-12"><p class="text-center text-muted">Belum ada portfolio untuk ditampilkan.</p></div>
            <?php endif; ?>

          </div></div>
      </div>
    </div>
  </div>
</section>

<section id="services" class="services section">
  <div class="container section-title" data-aos="fade-up"><h2>Services</h2><p>Layanan yang saya tawarkan untuk membantu kebutuhan digital Anda.</p></div>
  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row justify-content-center gy-4">
      <?php if(!empty($layanan_items)): ?>
        <?php foreach($layanan_items as $layanan): ?>
          <div class="col-lg-4 col-md-6">
            <div class="service-card position-relative z-1">
              <div class="service-icon"><i class="bi <?= html_escape($layanan->icon_layanan); ?>"></i></div>
              <a href="#" class="stretched-link"><h3><?= html_escape($layanan->judul_layanan); ?></h3></a>
              <p><?= html_escape($layanan->deskripsi_layanan); ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</section>

<section id="contact" class="contact section light-background">
  <div class="container section-title" data-aos="fade-up"><h2>Contact</h2></div>
  <div class="container"><div class="row justify-content-center"><div class="col-lg-7"><div class="contact-form">
    <form action="#" method="post" class="php-email-form">
      <div class="row gy-4"><div class="col-md-6"><input type="text" name="name" class="form-control" placeholder="Nama Anda" required></div><div class="col-md-6 "><input type="email" class="form-control" name="email" placeholder="Email Anda" required></div><div class="col-12"><input type="text" class="form-control" name="subject" placeholder="Subjek" required></div><div class="col-12"><textarea class="form-control" name="message" rows="6" placeholder="Pesan" required></textarea></div><div class="col-12 text-center"><button type="submit" class="btn">Kirim Pesan</button></div></div>
    </form>
  </div></div></div></div>
</section>