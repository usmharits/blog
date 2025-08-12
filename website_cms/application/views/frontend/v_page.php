<section id="dynamic-page" class="section" style="padding-top: 60px; padding-bottom: 60px;">

  <div class="container section-title" data-aos="fade-up">
    <h2><?php echo $halaman->halaman_judul; ?></h2>
  </div>

  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row">
      <div class="col-lg-10 mx-auto">
        <div class="card card-body shadow-sm p-4 p-md-5">
            <div class="page-content-wrapper">
                
                <?php echo html_entity_decode($halaman->halaman_konten); ?>

            </div>
        </div>
      </div>
    </div>
  </div>

</section>