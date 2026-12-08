<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="<?= base_url('/') ?>" class="brand-link">
        <span class="brand-text font-weight-light text-center d-block">CI4_Project_0036</span>
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="<?= base_url('assets/img/profile.jpeg') ?>" class="img-circle elevation-2" alt="Foto Shinta Aura">
            </div>
            <div class="info">
                <a href="#" class="d-block">Shinta Aura Natagama Negara</a>
            </div>
        </div>

        <nav class="mt-2">
                        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                <!-- Menu Dashboard -->
                <li class="nav-item">
                    <a href="<?= base_url('/') ?>" class="nav-link <?= (uri_string() == '' || uri_string() == '/') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                
                <!-- Menu Profil Mahasiswa -->
                <li class="nav-item">
                    <a href="<?= base_url('/profil-mahasiswa') ?>" class="nav-link <?= (uri_string() == 'profil-mahasiswa') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-user-graduate"></i>
                        <p>Profil Mahasiswa</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>