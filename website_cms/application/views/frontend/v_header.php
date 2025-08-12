<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title><?php $site_name = isset($pengaturan->nama) ? $pengaturan->nama : 'Judul Website'; echo isset($title) ? $title . ' - ' . $site_name : $site_name; ?></title>
  <meta name="description" content="<?php echo isset($meta_description) ? $meta_description : ''; ?>">
  <meta name="keywords" content="<?php echo isset($meta_keyword) ? $meta_keyword : ''; ?>">
  
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,300;0,400;0,500;700&family=Ubuntu:wght@400;500;700&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
  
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
          <li><a href="<?php echo base_url(); ?>#hero" class="active"><i class="bi bi-house navicon"></i><span>Home</span></a></li>
          <li><a href="<?php echo base_url(); ?>#about"><i class="bi bi-person navicon"></i><span>About</span></a></li>
          <li><a href="<?php echo base_url(); ?>#resume"><i class="bi bi-file-earmark-text navicon"></i><span>Resume</span></a></li>
          <li><a href="<?php echo base_url(); ?>#portfolio"><i class="bi bi-images navicon"></i><span>Portfolio</span></a></li>
          <li><a href="<?php echo base_url(); ?>#services"><i class="bi bi-hdd-stack navicon"></i><span>Services</span></a></li>
          <li><a href="<?php echo base_url('blog'); ?>"><i class="bi bi-journal-richtext navicon"></i><span>Blog</span></a></li>
          <li><a href="<?php echo base_url('login'); ?>"><i class="bi bi-box-arrow-in-right navicon"></i><span>Login</span></a></li>
        </ul>
      </nav>
      <div class="social-links text-center">
        </div>
    </div>
  </header>
  <main class="main">