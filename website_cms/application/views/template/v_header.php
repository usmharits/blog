<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo isset($title) ? $title . ' - ' : 'Dashboard - '; ?>Admin Website</title>
    <link rel="shortcut icon" href="<?php echo base_url('assets/compiled/svg/favicon.svg'); ?>" type="image/x-icon">
    <link rel="shortcut icon" href="<?php echo base_url('assets/img/favicon.png'); ?>" type="image/png">

    <link rel="stylesheet" href="<?php echo base_url('assets/compiled/css/app.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/compiled/css/app-dark.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/compiled/css/iconly.css'); ?>">
</head>

<body>
<script src="<?php echo base_url('assets/static/js/initTheme.js'); ?>"></script>

<div id="app">
    <div id="main">
        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </header>