<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - Mazer Admin Dashboard</title>

  <link rel="shortcut icon" href="<?= base_url('assets/compiled/svg/favicon.svg') ?>" type="image/x-icon">
  <link rel="stylesheet" href="<?= base_url('assets/compiled/css/app.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/compiled/css/app-dark.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/compiled/css/auth.css') ?>">
</head>

<body>
  <script src="<?= base_url('assets/static/js/initTheme.js') ?>"></script>
  <div id="auth">
    <div class="row h-100">
      <div class="col-lg-7 col-md-2 col-0 mx-auto">
        <div id="auth-left">
          <div class="auth-logo">
            <a href="<?= base_url() ?>"><img src="<?= base_url('assets/compiled/svg/logo.svg') ?>" alt="Logo"></a>
          </div>
          <h1 class="auth-title">Sign Up</h1>
          <p class="auth-subtitle mb-5">Input your data to register to our website.</p>

                <form action="<?= base_url('auth/register_aksi') ?>" method="post">
            <div class="form-group position-relative has-icon-left mb-4">
                <input type="text" class="form-control form-control-xl" name="nama" placeholder="Full Name" required>
                <div class="form-control-icon">
                    <i class="bi bi-person-badge"></i>
                </div>
            </div>
            <div class="form-group position-relative has-icon-left mb-4">
                <input type="text" class="form-control form-control-xl" name="email" placeholder="Email" required>
                <div class="form-control-icon">
                    <i class="bi bi-envelope"></i>
                </div>
            </div>
            <div class="form-group position-relative has-icon-left mb-4">
                <input type="text" class="form-control form-control-xl" name="username" placeholder="Username" required>
                <div class="form-control-icon">
                    <i class="bi bi-person"></i>
                </div>
            </div>
            <div class="form-group position-relative has-icon-left mb-4">
                <input type="password" class="form-control form-control-xl" name="password" placeholder="Password" required>
                <div class="form-control-icon">
                    <i class="bi bi-shield-lock"></i>
                </div>
            </div>
            <div class="form-group position-relative has-icon-left mb-4">
                <input type="password" class="form-control form-control-xl" name="konfirmasi_password" placeholder="Confirm Password" required>
                <div class="form-control-icon">
                    <i class="bi bi-shield-lock"></i>
                </div>
            </div>
            <div class="form-group position-relative has-icon-left mb-4">
                <select class="form-control form-control-xl" name="level">
                <option value="penulis">Penulis</option>
                <option value="admin">Admin</option>
            </select>
            <div class="form-control-icon">
                <i class="bi bi-person-badge"></i>
            </div>
            </div>
            <button class="btn btn-primary btn-block btn-lg shadow-lg mt-5">Sign Up</button>
        </form>


          <div class="text-center mt-5 text-lg fs-4">
            <p class='text-gray-600'>Already have an account? <a href="<?= base_url('index.php/login') ?>" class="font-bold">Log in</a>.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-7 d-none d-lg-block">
        <div id="auth-right"></div>
      </div>
    </div>
  </div>
</body>

</html>
