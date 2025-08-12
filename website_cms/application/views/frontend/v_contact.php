<section id="contact" class="contact section">

  <div class="container section-title" data-aos="fade-up">
    <h2><?php echo $halaman->halaman_judul; ?></h2>
    <p><?php echo html_entity_decode($halaman->halaman_konten); ?></p>
  </div>

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row g-4 g-lg-5">
      <div class="col-lg-5">
        <div class="info-box">
          <h3>Info Kontak</h3>
          <p>Jangan ragu untuk menghubungi saya melalui detail di bawah ini.</p>

          <div class="info-item">
            <div class="icon-box"><i class="bi bi-geo-alt"></i></div>
            <div class="content">
              <h4>Lokasi:</h4>
              <p>Yogyakarta, Indonesia</p>
            </div>
          </div>

          <div class="info-item">
            <div class="icon-box"><i class="bi bi-telephone"></i></div>
            <div class="content">
              <h4>Telepon:</h4>
              <p>+62 812 3456 7890</p>
            </div>
          </div>

          <div class="info-item">
            <div class="icon-box"><i class="bi bi-envelope"></i></div>
            <div class="content">
              <h4>Email:</h4>
              <p>email.anda@example.com</p>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="contact-form">
          <h3>Hubungi Saya</h3>
          <p>Silakan isi form di bawah untuk mengirim pesan.</p>

          <form action="<?php echo base_url('welcome/kirim_pesan'); ?>" method="post" class="php-email-form">
            <div class="row gy-4">

              <div class="col-md-6">
                <input type="text" name="name" class="form-control" placeholder="Nama Anda" required>
              </div>

              <div class="col-md-6 ">
                <input type="email" class="form-control" name="email" placeholder="Email Anda" required>
              </div>

              <div class="col-12">
                <input type="text" class="form-control" name="subject" placeholder="Subjek" required>
              </div>

              <div class="col-12">
                <textarea class="form-control" name="message" rows="6" placeholder="Pesan" required></textarea>
              </div>

              <div class="col-12 text-center">
                <div class="loading">Loading</div>
                <div class="error-message"></div>
                <div class="sent-message">Your message has been sent. Thank you!</div>
                <button type="submit" class="btn">Kirim Pesan</button>
              </div>

            </div>
          </form>

        </div>
      </div>
    </div>
  </div>
</section>