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
            <ul class="menu">
                <li class="sidebar-title">Menu Utama</li>

                <li class="sidebar-item <?php if($this->uri->segment(2) == ''){echo 'active';} ?>">
                    <a href="<?php echo base_url('dashboard'); ?>" class='sidebar-link'>
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="sidebar-item <?php if($this->uri->segment(2) == 'artikel'){echo 'active';} ?>">
                    <a href="<?php echo base_url('dashboard/artikel'); ?>" class='sidebar-link'>
                        <i class="bi bi-file-earmark-text-fill"></i>
                        <span>Article</span>
                    </a>
                </li>

                <?php if ($this->session->userdata('pengguna_level') == 'admin'): ?>
                    
                    <li class="sidebar-title">Manajemen Konten</li>

                    <li class="sidebar-item <?php if($this->uri->segment(2) == 'kategori'){echo 'active';} ?>">
                        <a href="<?php echo base_url('dashboard/kategori'); ?>" class='sidebar-link'>
                            <i class="bi bi-tags-fill"></i>
                            <span>Kategori Artikel</span>
                        </a>
                    </li>

                    <li class="sidebar-item <?php if($this->uri->segment(2) == 'pages'){echo 'active';} ?>">
                        <a href="<?php echo base_url('dashboard/pages'); ?>" class='sidebar-link'>
                            <i class="bi bi-file-earmark-richtext-fill"></i>
                            <span>Pages</span>
                        </a>
                    </li>
                    
                    <li class="sidebar-item <?php if($this->uri->segment(2) == 'layanan'){echo 'active';} ?>">
                        <a href="<?php echo base_url('dashboard/layanan'); ?>" class='sidebar-link'>
                            <i class="bi bi-hdd-stack-fill"></i>
                            <span>Layanan</span>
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
                            <span>Kategori Portfolio</span>
                        </a>
                    </li>

                    <li class="sidebar-title">Manajemen Website</li>

                    <li class="sidebar-item <?php if($this->uri->segment(2) == 'pengguna'){echo 'active';} ?>">
                        <a href="<?php echo base_url('dashboard/pengguna'); ?>" class='sidebar-link'>
                            <i class="bi bi-people-fill"></i>
                            <span>User</span>
                        </a>
                    </li>
                    
                    <li class="sidebar-item <?php if($this->uri->segment(2) == 'pengaturan'){echo 'active';} ?>">
                        <a href="<?php echo base_url('dashboard/pengaturan'); ?>" class='sidebar-link'>
                            <i class="bi bi-gear-fill"></i>
                            <span>Website Settings</span>
                        </a>
                    </li>

                <?php endif; ?>
                <li class="sidebar-title">Akun</li>
                
                <li class="sidebar-item <?php if($this->uri->segment(2)=='profil'){echo 'active';} ?>">
                    <a href="<?php echo base_url('dashboard/profil'); ?>" class='sidebar-link'>
                        <i class="bi bi-person-circle"></i>
                        <span>Profil</span>
                    </a>
                </li>
                
                <li class="sidebar-item <?php if($this->uri->segment(2)=='password'){echo 'active';} ?>">
                    <a href="<?php echo base_url('dashboard/password'); ?>" class='sidebar-link'>
                        <i class="bi bi-shield-lock-fill"></i>
                        <span>Ganti Password</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="<?php echo base_url('dashboard/logout'); ?>" class='sidebar-link'>
                        <i class="bi bi-box-arrow-left"></i>
                        <span>Logout</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>