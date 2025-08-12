<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">
                        <b>Change Password</b>
                    </h1>
                </div></div></div></div>
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-6">
                    
                    <?php 
                    // Menampilkan pesan alert setelah submit form
                    if (isset($_GET['alert'])) {
                        if ($_GET['alert'] == "gagal") {
                            echo "<div class='alert alert-danger font-weight-bold text-center'>Maaf, password lama yang Anda masukkan salah!</div>";
                        } elseif ($_GET['alert'] == "sukses") {
                            echo "<div class='alert alert-success font-weight-bold text-center'>Password Berhasil Diperbaharui!</div>";
                        }
                    }
                    ?>

                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Password Change Form</h3>
                        </div>
                        <form method="post" action="<?php echo base_url('dashboard/ganti_password_aksi'); ?>">
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="password_lama">Old Password</label>
                                    <input type="password" class="form-control" id="password_lama" name="password_lama" placeholder="Enter Your Old Password" required="required">
                                    <?php echo form_error('password_lama'); ?>
                                </div>
                                <hr>
                                <div class="form-group">
                                    <label for="password_baru">New Password</label>
                                    <input type="password" class="form-control" id="password_baru" name="password_baru" placeholder="Enter Your New Password" required="required">
                                    <?php echo form_error('password_baru'); ?>
                                </div>
                                <div class="form-group">
                                    <label for="konfirmasi_password">Confirm New Password</label>
                                    <input type="password" class="form-control" id="konfirmasi_password" name="konfirmasi_password" placeholder="Repeat Your New Password" required="required">
                                    <?php echo form_error('konfirmasi_password'); ?>
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Save Changes</button>
                            </div>
                        </form>
                    </div>
                    </div>
            </div>
        </div>
    </section>
    </div>