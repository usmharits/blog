<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <?php
    if (!function_exists('base_url')) {
        $this->load->helper('url');
    }
    $page_title = isset($title) ? $title : 'Dashboard';
    $site_name = isset($pengaturan->nama) ? $pengaturan->nama : 'CMS';
  ?>
  <title><?= $page_title; ?> | <?= $site_name; ?></title>
  <meta content="" name="description">
  <meta content="" name="keywords">
  <link href="<?= base_url('assets_frontend/img/favicon.png'); ?>" rel="icon">
  <link href="<?= base_url('assets_frontend/img/apple-touch-icon.png'); ?>" rel="apple-touch-icon">
  <link href="<?= base_url('assets_frontend/vendor/bootstrap/css/bootstrap.min.css'); ?>" rel="stylesheet">
  <link href="<?= base_url('assets_frontend/vendor/bootstrap-icons/bootstrap-icons.css'); ?>" rel="stylesheet">
  <link href="<?= base_url('assets_frontend/vendor/aos/aos.css'); ?>" rel="stylesheet">
  <link href="<?= base_url('assets_frontend/vendor/glightbox/css/glightbox.min.css'); ?>" rel="stylesheet">
  <link href="<?= base_url('assets_frontend/vendor/swiper/swiper-bundle.min.css'); ?>" rel="stylesheet">
  <link href="<?= base_url('assets_frontend/css/main.css'); ?>" rel="stylesheet">
  <!-- To add custom admin CSS, create your CSS file in 'assets_frontend/css/', then include it below. Example: -->
  <!-- <link href="<?= base_url('assets_frontend/css/custom-admin.css'); ?>" rel="stylesheet"> -->
</head>
  <?php
    $CI =& get_instance();
    $CI->load->view('template/sidebar');
  ?>
<?php endif; ?>
<?php if (isset($show_sidebar) && $show_sidebar): ?>
  <?php $this->load->view('template/sidebar'); ?>
<?php endif; ?>
<main id="main" class="main">
