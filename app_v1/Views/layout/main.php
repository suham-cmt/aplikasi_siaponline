<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title ?? 'CMT Centre Admin' ?></title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    
    <!-- CDN Link: Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <!-- CDN Link: Theme style (AdminLTE) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <style>
        /* CSS Kustom untuk Tema Hijau Tua/Teal */
        .main-header .navbar-nav .nav-link,
        .sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link.active,
        .bg-teal-custom {
            background-color: #115E59 !important; /* Teal 800 */
        }
        .sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link.active {
            color: #FBBF24 !important; /* Amber 400 */
        }
        .small-box.bg-success, .badge.bg-success {
            background-color: #115E59 !important; /* Ganti success default menjadi Teal 800 */
        }
    </style>
    <?= $this->renderSection('css') ?>
</head>
<body class="hold-transition sidebar-mini">
<?php
// Ambil level user dari sesi
$userLevel = session()->get('user_level'); 
?>
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-dark bg-teal-custom">
        <!-- Left navbar links -->
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="<?= base_url(); ?>dashboard" class="nav-link">CMT Centre Admin</a>
            </li>
        </ul>

        <!-- Right navbar links -->
        <ul class="navbar-nav ml-auto">
             <li class="nav-item">
                <a class="nav-link" href="<?= base_url('logout'); ?>" role="button">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>
    </nav>
    <!-- /.navbar -->

    <!-- Main Sidebar Container -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <!-- Brand Logo -->
        <a href="<?= base_url(); ?>" class="brand-link bg-teal-custom">
            <span class="brand-text font-weight-light">CMT Centre</span>
        </a>

        <!-- Sidebar -->
        <div class="sidebar">
            <!-- Sidebar user panel (optional) -->
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <img src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
                </div>
                <div class="info">
                    <a href="#" class="d-block"><?= session()->get('user_email') ?: 'Guest User'; ?></a>
                    <small class="badge bg-warning"><?= session()->get('user_level') ?: 'N/A'; ?></small>
                </div>
            </div>

            <!-- Sidebar Menu -->
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                    
                    <!-- Menu Utama / Dashboard Ortu -->
                    <li class="nav-item">
                        <?php if ($userLevel == 'Siswa'): ?>
                        <a href="<?= base_url('siaponline/portalortu'); ?>" class="nav-link <?= (uri_string() == 'siaponline/portalortu' ? 'active' : ''); ?>">
                            <i class="nav-icon fas fa-chalkboard"></i>
                            <p>Dashboard Ortu</p>
                        </a>
                        <?php else: ?>
                        <a href="<?= base_url('dashboard'); ?>" class="nav-link <?= (uri_string() == 'dashboard' ? 'active' : ''); ?>">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard Utama</p>
                        </a>
                        <?php endif; ?>
                    </li>
                    
                    <!-- Menu Manjemen Internal Agensi (Khusus Admin) -->
                    <?php if (in_array($userLevel, ['Admin'])) : ?>
                    <li class="nav-header">Manajemen Internal Agensi</li>
                    <li class="nav-item has-treeview <?= (uri_string() == 'siaponline/users' ? 'menu-open' : ''); ?>">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-tasks"></i>
                            <p>
                                Manajemen Proyek
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Dashboard Proyek</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Manajemen Klien</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a href="<?= base_url('siaponline/users'); ?>" class="nav-link  <?= (uri_string() == 'siaponline/users' ? 'active' : ''); ?>">
                            <i class="nav-icon fas fa-user-shield"></i>
                            <p>Manajemen Pengguna</p>
                        </a>
                    </li>
                    <?php endif; ?>

                    <!-- MODUL SIAK (SIAP ONLINE) -->
                    <?php 
                    $isSiakOpen = strpos(uri_string(), 'siaponline') !== false;
                    $isKurikulumOpen = in_array(uri_string(), ['siaponline/kurikulum', 'siaponline/kelas', 'siaponline/jadwal', 'siaponline/jadwal/perkelas', 'siaponline/jadwal/perguru']);
                    
                    if (in_array($userLevel, ['Admin', 'Guru', 'Keuangan', 'Kepsek'])) : 
                    ?>
                    <li class="nav-header">MODUL SIAK (Siap Online)</li>
                    <li class="nav-item has-treeview <?= $isSiakOpen ? 'menu-open' : ''; ?>">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-graduation-cap"></i>
                            <p>
                                Modul SIAK
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            
                            <!-- Submenu Dashboard SIAK -->
                            <li class="nav-item">
                                <a href="<?= base_url('siaponline'); ?>" class="nav-link <?= (uri_string() == 'siaponline' ? 'active' : ''); ?>">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Dashboard SIAK</p>
                                </a>
                            </li>
                            
                            <!-- MODUL KURIKULUM GROUP -->
                            <?php if (in_array($userLevel, ['Admin', 'Guru'])) : ?>
                            <li class="nav-item has-treeview <?= $isKurikulumOpen ? 'menu-open' : ''; ?>">
                                <a href="#" class="nav-link <?= $isKurikulumOpen ? 'active' : ''; ?>">
                                    <i class="nav-icon fas fa-book-reader"></i>
                                    <p>
                                        Kurikulum & Jadwal
                                        <i class="right fas fa-angle-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="<?= base_url('siaponline/kurikulum'); ?>" class="nav-link <?= (uri_string() == 'siaponline/kurikulum' ? 'active' : ''); ?>">
                                            <i class="far fa-dot-circle nav-icon"></i>
                                            <p>Mata Pelajaran</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="<?= base_url('siaponline/kelas'); ?>" class="nav-link <?= (uri_string() == 'siaponline/kelas' ? 'active' : ''); ?>">
                                            <i class="far fa-dot-circle nav-icon"></i>
                                            <p>Kelas/Rombel</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="<?= base_url('siaponline/jadwal'); ?>" class="nav-link <?= (uri_string() == 'siaponline/jadwal' || uri_string() == 'siaponline/jadwal/perkelas' || uri_string() == 'siaponline/jadwal/perguru' ? 'active' : ''); ?>">
                                            <i class="far fa-dot-circle nav-icon"></i>
                                            <p>Jadwal</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <?php endif; ?>
                            <!-- END MODUL KURIKULUM GROUP -->

                            <!-- Submenu Manajemen Siswa (Admin, Guru) -->
                            <?php if (in_array($userLevel, ['Admin', 'Guru'])) : ?>
                            <li class="nav-item">
                                <a href="<?= base_url('siaponline/siswa'); ?>" class="nav-link <?= (uri_string() == 'siaponline/siswa' ? 'active' : ''); ?>">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Manajemen Siswa</p>
                                </a>
                            </li>
                            <?php endif; ?>

                            <!-- Submenu Manajemen Guru (Admin, Guru) -->
                            <?php if (in_array($userLevel, ['Admin', 'Guru'])) : ?>
                            <li class="nav-item">
                                <a href="<?= base_url('siaponline/guru'); ?>" class="nav-link <?= (uri_string() == 'siaponline/guru' ? 'active' : ''); ?>">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Manajemen Guru</p>
                                </a>
                            </li>
                            <?php endif; ?>

                            <!-- Submenu Manajemen Absensi (Admin, Guru) -->
                            <?php if (in_array($userLevel, ['Admin', 'Guru'])) : ?>
                            <li class="nav-item">
                                <a href="<?= base_url('siaponline/absensi'); ?>" class="nav-link <?= (uri_string() == 'siaponline/absensi' ? 'active' : ''); ?>">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Manajemen Absensi</p>
                                </a>
                            </li>
                            <?php endif; ?>

                            <!-- Submenu Input Nilai (Admin, Guru) -->
                            <?php if (in_array($userLevel, ['Admin', 'Guru'])) : ?>
                            <li class="nav-item">
                                <a href="<?= base_url('siaponline/nilai'); ?>" class="nav-link <?= (uri_string() == 'siaponline/nilai' ? 'active' : ''); ?>">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Input Nilai & Rapor</p>
                                </a>
                            </li>
                            <?php endif; ?>
                            
                            <!-- Submenu Manajemen Keuangan (Admin, Keuangan) -->
                            <?php if (in_array($userLevel, ['Admin', 'Keuangan'])) : ?>
                            <li class="nav-item">
                                <a href="<?= base_url('siaponline/keuangan'); ?>" class="nav-link <?= (uri_string() == 'siaponline/keuangan' ? 'active' : ''); ?>">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Manajemen Keuangan</p>
                                </a>
                            </li>
                            <?php endif; ?>
                            
                            <!-- Submenu Portal Orang Tua (Admin, Guru, Kepsek) -->
                            <?php if (in_array($userLevel, ['Admin', 'Guru', 'Kepsek'])) : ?>
                            <li class="nav-item">
                                <a href="<?= base_url('siaponline/portalortu'); ?>" class="nav-link <?= (uri_string() == 'siaponline/portalortu' ? 'active' : ''); ?>">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Portal Orang Tua (Simulasi)</p>
                                </a>
                            </li>
                            <?php endif; ?>

                            <!-- Submenu Portal Guru (Admin, Guru) -->
                            <?php if (in_array($userLevel, ['Admin', 'Guru'])) : ?>
                            <li class="nav-item">
                                <a href="<?= base_url('siaponline/portalguru'); ?>" class="nav-link <?= (uri_string() == 'siaponline/portalguru' ? 'active' : ''); ?>">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Portal Khusus Guru</p>
                                </a>
                            </li>
                            <?php endif; ?>

                        </ul>
                    </li>
                    <?php endif; ?>
                    
                </ul>
            </nav>
            <!-- /.sidebar-menu -->
        </div>
        <!-- /.sidebar -->
    </aside>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0 text-dark"><?= $page_title ?? 'Dashboard' ?></h1>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="<?= base_url(); ?>dashboard">Home</a></li>
                            <li class="breadcrumb-item active"><?= $page_title ?? 'Dashboard' ?></li>
                        </ol>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <div class="content">
            <div class="container-fluid">
                <!-- Konten halaman dimuat di sini -->
                <?= $this->renderSection('content') ?>
            </div><!-- /.container-fluid -->
        </div>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->

    <!-- Main Footer -->
    <footer class="main-footer">
        <div class="float-right d-none d-sm-inline">
            Version 1.0.0
        </div>
        Hak Cipta &copy; 2024 <a href="<?= base_url(); ?>">CMT Centre</a>. Semua Hak Dilindungi.
    </footer>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->

<!-- jQuery (PENTING) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<!-- Bootstrap 4 (PENTING) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App (PENTING) -->
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<?= $this->renderSection('js') ?>

</body>
</html>