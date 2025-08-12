<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>

    <link rel="shortcut icon" href="<?= base_url('assets/compiled/svg/favicon.svg') ?>" type="image/x-icon">
    <link rel="stylesheet" href="<?= base_url('assets/compiled/css/app.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/compiled/css/app-dark.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/compiled/css/auth.css') ?>">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>

<body>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="<?= base_url('assets/static/js/initTheme.js') ?>"></script>
    <div id="auth">

        <div class="row h-100">
            <div class="col-lg-7 col-md-2 col-0 mx-auto">
                <div id="auth-left">
                    <div class="auth-logo">
                       <a href="<?= base_url() ?>"><img src="<?= base_url('assets/compiled/svg/logo.svg') ?>" alt="Logo"></a>
                    </div>
                    <h1 class="auth-title">Log in.</h1>
                    <p class="auth-subtitle mb-5">Log in with your data that you entered during registration.</p>

                    <!-- PHP Alert Message (Popup) -->
                    <?php
                    if (isset($_GET['alert'])) {
                        $message = '';
                        $icon = '';
                        if ($_GET['alert'] == 'gagal') {
                            $message = 'Maaf! Username & Password Salah.';
                            $icon = 'error';
                        } elseif ($_GET['alert'] == 'belum_login') {
                            $message = 'Anda Harus Login Terlebih Dulu!';
                            $icon = 'warning';
                        } elseif ($_GET['alert'] == 'logout') {
                            $message = 'Anda Telah Logout!';
                            $icon = 'success';
                        }
                        if ($message) {
                            echo "<script src=\"https://cdn.jsdelivr.net/npm/sweetalert2@11\"></script>";
                            echo "<script>Swal.fire({icon: '$icon', title: '$message', confirmButtonColor: '#435ebe'});</script>";
                        }
                    }
                    ?>

                        <form action="<?= site_url('login/aksi') ?>" method="post">

                        <div class="form-group position-relative has-icon-left mb-4">
                            <input type="text" name="username" class="form-control form-control-xl" placeholder="Username" required>
                            <div class="form-control-icon">
                                <i class="bi bi-person"></i>
                            </div>
                        </div>
                        <div class="form-group position-relative has-icon-left mb-4">
                            <input type="password" name="password" class="form-control form-control-xl" placeholder="Password" required>
                            <div class="form-control-icon">
                                <i class="bi bi-shield-lock"></i>
                            </div>
                        </div>
                        <div class="form-check form-check-lg d-flex align-items-end">
                            <input class="form-check-input me-2" type="checkbox" name="remember" id="flexCheckDefault">
                            <label class="form-check-label text-gray-600" for="flexCheckDefault">
                                Keep me logged in
                            </label>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block btn-lg shadow-lg mt-5">Log in</button>
                    </form>
                    <div class="text-center mt-5 text-lg fs-4">
                        <p class="text-gray-600">Don't have an account? <a href="auth/register" class="font-bold">Sign
                                up</a>.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-7 d-none d-lg-block">
                <div id="auth-right">

                </div>
            </div>
        </div>

    </div>
    <?php if ($this->session->flashdata('success')) : ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: '<?= $this->session->flashdata('success') ?>',
    showConfirmButton: false,
    timer: 2000
});
</script>
<?php endif; ?>
</body>

</html>
