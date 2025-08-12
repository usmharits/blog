<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php $site_name = isset($pengaturan->nama) ? $pengaturan->nama : 'Judul Website'; echo isset($title) ? $title . ' - ' . $site_name : $site_name; ?></title>
  <meta name="description" content="<?php echo isset($meta_description) ? $meta_description : (isset($pengaturan->deskripsi) ? $pengaturan->deskripsi : ''); ?>">
  <meta name="keywords" content="<?php echo isset($meta_keyword) ? $meta_keyword : (isset($pengaturan->keyword) ? $pengaturan->keyword : ''); ?>">
  <?php if (isset($pengaturan->logo) && $pengaturan->logo): ?>
    <link href="<?php echo base_url('assets/website_pict/' . $pengaturan->logo); ?>" rel="icon">
    <link href="<?php echo base_url('assets/website_pict/' . $pengaturan->logo); ?>" rel="apple-touch-icon">
  <?php endif; ?>
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&family=Nunito:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
  <link href="<?php echo base_url('assets_frontend/vendor/bootstrap/css/bootstrap.min.css'); ?>" rel="stylesheet">
  <link href="<?php echo base_url('assets_frontend/vendor/bootstrap-icons/bootstrap-icons.css'); ?>" rel="stylesheet">
  <link href="<?php echo base_url('assets_frontend/vendor/aos/aos.css'); ?>" rel="stylesheet">
  <link href="<?php echo base_url('assets_frontend/vendor/glightbox/css/glightbox.min.css'); ?>" rel="stylesheet">
  <link href="<?php echo base_url('assets_frontend/vendor/swiper/swiper-bundle.min.css'); ?>" rel="stylesheet">
  <link href="<?php echo base_url('assets_frontend/css/main.css'); ?>" rel="stylesheet">
</head>
<body class="index-page">
  <header id="header" class="header dark-background d-flex flex-column justify-content-center">
    <i class="header-toggle d-xl-none bi bi-list"></i>
    <div class="header-container d-flex flex-column align-items-start">
      <nav id="navmenu" class="navmenu">
        <ul>
          <li class="<?php if($this->uri->segment(1) == '' || $this->uri->segment(1) == 'welcome'){echo 'active';} ?>">
            <a href="<?php echo base_url(); ?>"><i class="bi bi-house navicon"></i><span>Home</span></a>
          </li>
          <?php if (isset($menu_halaman) && is_array($menu_halaman)): ?>
            <?php foreach ($menu_halaman as $h) { ?>
              <li class="<?php if($this->uri->segment(1) == 'page' && $this->uri->segment(2) == $h->halaman_slug) { echo 'active'; } ?>">
                <a href="<?php echo base_url('page/' . $h->halaman_slug); ?>">
                    <i class="bi bi-file-earmark-text navicon"></i> <span><?php echo $h->halaman_judul; ?></span>
                </a>
              </li>
            <?php } ?>
          <?php endif; ?>
          <li class="<?php if($this->uri->segment(1) == 'blog') { echo 'active'; } ?>">
            <a href="<?php echo base_url('blog'); ?>"><i class="bi bi-journal-richtext navicon"></i><span>Blog</span></a>
          </li>
          <li><a href="<?php echo base_url('login'); ?>"><i class="bi bi-box-arrow-in-right navicon"></i><span>Login</span></a></li>
        </ul>
      </nav>
      <div class="social-links text-center">
        <?php if (isset($pengaturan->link_twitter) && $pengaturan->link_twitter): ?>
          <a href="<?= (strpos($pengaturan->link_twitter, 'http') === 0) ? $pengaturan->link_twitter : 'https://' . $pengaturan->link_twitter ?>" target="_blank" class="twitter"><i class="bi bi-twitter-x"></i></a>
        <?php endif; ?>
        <?php if (isset($pengaturan->link_facebook) && $pengaturan->link_facebook): ?>
          <a href="<?= (strpos($pengaturan->link_facebook, 'http') === 0) ? $pengaturan->link_facebook : 'https://' . $pengaturan->link_facebook ?>" target="_blank" class="facebook"><i class="bi bi-facebook"></i></a>
        <?php endif; ?>
        <?php if (isset($pengaturan->link_instagram) && $pengaturan->link_instagram): ?>
            <a href="<?= (strpos($pengaturan->link_instagram, 'http') === 0) ? $pengaturan->link_instagram : 'https://' . $pengaturan->link_instagram ?>" target="_blank" class="instagram"><i class="bi bi-instagram"></i></a>
        <?php endif; ?>
        <?php if (isset($pengaturan->link_github) && $pengaturan->link_github): ?>
          <a href="<?= (strpos($pengaturan->link_github, 'http') === 0) ? $pengaturan->link_github : 'https://' . $pengaturan->link_github ?>" target="_blank" class="github"><i class="bi bi-github"></i></a>
        <?php endif; ?>
      </div>
    </div>
  </header>
  <main class="main">
