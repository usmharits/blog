</main>
<footer id="footer" class="footer position-relative">
  <div class="container">
    <div class="copyright text-center">
      <p>© <span>Copyright</span> <strong class="px-1"><?= isset($pengaturan->nama) ? $pengaturan->nama : 'CMS'; ?></strong>. <span>All Rights Reserved</span></p>
    </div>
  </div>
</footer>
<a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
<div id="preloader"></div>
<script src="<?= base_url('assets_frontend/vendor/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>
<script src="<?= base_url('assets_frontend/vendor/php-email-form/validate.js'); ?>"></script>
<script src="<?= base_url('assets_frontend/vendor/aos/aos.js'); ?>"></script>
<script src="<?= base_url('assets_frontend/vendor/typed.js/typed.umd.js'); ?>"></script>
<script src="<?= base_url('assets_frontend/vendor/purecounter/purecounter_vanilla.js'); ?>"></script>
<script src="<?= base_url('assets_frontend/vendor/waypoints/noframework.waypoints.js'); ?>"></script>
<script src="<?= base_url('assets_frontend/vendor/isotope-layout/isotope.pkgd.min.js'); ?>"></script>
<script src="<?= base_url('assets_frontend/vendor/imagesloaded/imagesloaded.pkgd.min.js'); ?>"></script>
<script src="<?= base_url('assets_frontend/vendor/glightbox/js/glightbox.min.js'); ?>"></script>
<script src="<?= base_url('assets_frontend/vendor/swiper/swiper-bundle.min.js'); ?>"></script>
<script src="<?= base_url('assets_frontend/js/main.js'); ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
  "use strict";
  const preloader = document.getElementById('preloader');
  if (preloader) {
    window.addEventListener('load', function() {
      preloader.style.display = 'none';
    });
  }
  if (typeof AOS !== 'undefined') {
    AOS.init({
      duration: 800,
      easing: 'ease-in-out',
      once: true,
      mirror: false
    });
  }
  const scrollToLinks = document.querySelectorAll('.scrollto');
  scrollToLinks.forEach(link => {
    link.addEventListener('click', function(e) {
      e.preventDefault();
      let targetId = this.getAttribute('href');
      let targetElement = document.querySelector(targetId);
      if (targetElement) {
        window.scrollTo({
          top: targetElement.offsetTop,
          behavior: 'smooth'
        });
      }
    });
  });
});
</script>
</body>
</html>
