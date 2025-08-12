<footer>
    <div class="footer clearfix mb-0 text-muted">
        <div class="float-start">
            <p><?php echo date('Y'); ?> &copy; Website CMS</p>
        </div>
        <div class="float-end">
            <p>Harits - Hergi</p>
        </div>
    </div>
</footer>
</div>
</div>

<!-- Core JS -->
<script src="<?php echo base_url('assets/static/js/components/dark.js'); ?>"></script>
<script src="<?php echo base_url('assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/compiled/js/app.js'); ?>"></script>

<!-- JQuery & Popper & Bootstrap Bundle -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Summernote lite -->
<link rel="stylesheet" href="<?php echo base_url('assets/extensions/summernote/summernote-lite.min.css'); ?>">
<script src="<?php echo base_url('assets/extensions/summernote/summernote-lite.min.js'); ?>"></script>

<!-- Inisialisasi Summernote -->
<script>
  $(document).ready(function () {
    $('#summernote').summernote({
      height: 300,
      placeholder: 'Tulis artikelmu di sini...',
      toolbar: [
        ['style', ['style']],
        ['font', ['bold', 'italic', 'underline', 'clear']],
        ['fontname', ['fontname']],
        ['fontsize', ['fontsize']],
        ['color', ['color']],
        ['para', ['ul', 'ol', 'paragraph']],
        ['table', ['table']],
        ['insert', ['link', 'picture', 'video']],
        ['view', ['fullscreen', 'codeview', 'help']]
      ]
    });
  });
</script>
</body>
</html>
