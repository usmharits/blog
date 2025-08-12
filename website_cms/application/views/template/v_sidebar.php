<style>
#sidebar {
    position: fixed;
    top: 0;
    left: 0;
    height: 100vh;
    width: 260px; /* adjust as needed */
    z-index: 1030;
    background: #fff;
    box-shadow: 2px 0 8px rgba(0,0,0,0.05);
    overflow-y: auto;
    transition: all 0.2s;
}
.sidebar-wrapper.active {
    height: 100vh;
    overflow-y: auto;
}
body {
    margin-left: 260px; /* match sidebar width */
}
@media (max-width: 991.98px) {
    #sidebar {
        position: absolute;
        width: 100%;
        height: auto;
        margin-left: 0;
    }
    body {
        margin-left: 0;
    }
}
</style>
<div id="sidebar">
    <div class="sidebar-wrapper active">
        <div class="sidebar-header position-relative">
            <div class="d-flex justify-content-between align-items-center">
                <div class="logo">
                    <a href="<?php echo base_url('dashboard'); ?>">
                        <img src="<?php echo base_url('assets/compiled/svg/logo.svg'); ?>" alt="Logo">
                    </a>
                </div>
                <div class="form-check form-switch fs-6">
                        <input class="form-check-input me-0" type="checkbox" id="toggle-dark" style="cursor: pointer">
                        <label class="form-check-label" for="toggle-dark"></label>
                    </div>
                <div class="sidebar-toggler x">
                    <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                </div>
            </div>
        </div>

        <div class="sidebar-menu">
            <?php $level = $this->session->userdata('level'); ?>
            <ul class="menu">
                <li class="sidebar-item <?php if($this->uri->segment(1)=='dashboard' && $this->uri->segment(2)==''){echo 'active';} ?>">
                    <a href="<?php echo base_url('dashboard'); ?>" class="sidebar-link">
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                    </a>
                </li>

                <?php if ($level == 'admin') : ?>
                    <li class="sidebar-item <?php if($this->uri->segment(2) == 'kategori'){echo 'active';} ?>">
                        <a href="<?php echo base_url('dashboard/kategori'); ?>" class="sidebar-link">
                            <i class="bi bi-grid-1x2-fill"></i>
                            <span>Category</span>
                        </a>
                    </li>

                    <li class="sidebar-item <?php echo strpos(uri_string(), 'page') === 0 ? 'active' : ''; ?>">
                        <a href="<?php echo base_url('page'); ?>" class="sidebar-link">
                            <i class="bi bi-files"></i>
                            <span>Pages</span>
                        </a>
                    </li>

                    <li class="sidebar-item <?php echo strpos(uri_string(), 'pengguna') === 0 ? 'active' : ''; ?>">
                        <a href="<?php echo base_url('pengguna'); ?>" class="sidebar-link">
                            <i class="bi bi-people-fill"></i>
                            <span>User</span>
                        </a>
                    </li>

                    <li class="sidebar-item <?php echo strpos(uri_string(), 'pengaturan') === 0 ? 'active' : ''; ?>">
                        <a href="<?php echo base_url('pengaturan'); ?>" class="sidebar-link">
                            <i class="bi bi-gear-fill"></i>
                            <span>Website Settings</span>
                        </a>
                    </li>

                                    <li class="sidebar-item <?php if($this->uri->segment(2) == 'portfolio'){echo 'active';} ?>">
                    <a href="<?php echo base_url('dashboard/portfolio'); ?>" class='sidebar-link'>
                        <i class="bi bi-briefcase-fill"></i>
                        <span>Portfolio</span>
                    </a>
                </li>
                <li class="sidebar-item <?php if($this->uri->segment(2) == 'portfolio-kategori'){echo 'active';} ?>">
                    <a href="<?php echo base_url('dashboard/portfolio-kategori'); ?>" class='sidebar-link'>
                        <i class="bi bi-tags-fill"></i>
                        <span>Portfolio Category</span>
                    </a>
                </li>

                <li class="sidebar-item <?php if($this->uri->segment(2) == 'layanan'){echo 'active';} ?>">
                    <a href="<?php echo base_url('dashboard/layanan'); ?>" class='sidebar-link'>
                        <i class="bi bi-hdd-stack-fill"></i>
                        <span>Layanan</span>
                    </a>
                </li>
                <?php endif; ?>

                <li class="sidebar-item <?php echo strpos(uri_string(), 'artikel') === 0 ? 'active' : ''; ?>">
                    <a href="<?php echo base_url('artikel'); ?>" class="sidebar-link">
                        <i class="bi bi-file-earmark-text-fill"></i>
                        <span>Article</span>
                    </a>
                </li>

                <li class="sidebar-item <?php if($this->uri->segment(2) == 'portfolio'){echo 'active';} ?>">
                    <a href="<?php echo base_url('dashboard/portfolio'); ?>" class='sidebar-link'>
                        <i class="bi bi-briefcase-fill"></i>
                        <span>Portfolio</span>
                    </a>
                </li>
                <li class="sidebar-item <?php if($this->uri->segment(2) == 'portfolio-kategori'){echo 'active';} ?>">
                    <a href="<?php echo base_url('dashboard/portfolio-kategori'); ?>" class='sidebar-link'>
                        <i class="bi bi-tags-fill"></i>
                        <span>Portfolio Category</span>
                    </a>
                </li>

                <li class="sidebar-item <?php if($this->uri->segment(2) == 'layanan'){echo 'active';} ?>">
                    <a href="<?php echo base_url('dashboard/layanan'); ?>" class='sidebar-link'>
                        <i class="bi bi-hdd-stack-fill"></i>
                        <span>Layanan</span>
                    </a>
                </li>
                
                <li class="sidebar-title">Account</li>

                <li class="sidebar-item <?php echo strpos(uri_string(), 'profil') === 0 ? 'active' : ''; ?>">
                    <a href="<?php echo base_url('profil'); ?>" class="sidebar-link">
                        <i class="bi bi-person-fill"></i>
                        <span>Profile</span>
                    </a>
                </li>

                <li class="sidebar-item <?php echo strpos(uri_string(), 'dashboard/password') === 0 ? 'active' : ''; ?>">
                    <a href="<?php echo base_url('dashboard/password'); ?>" class="sidebar-link">
                        <i class="bi bi-shield-lock-fill"></i>
                        <span>Change Password</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="<?php echo base_url('login/logout'); ?>" class="sidebar-link">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Logout</span>
                    </a>
                </li>

            </ul>
        </div>
    </div>
</div>
