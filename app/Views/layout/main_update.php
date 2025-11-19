<?php 
// Helper function untuk menentukan apakah tautan aktif
$uri = service('uri');
function is_active($segment, $value) {
    global $uri;
    // Periksa apakah segmen URI sesuai dengan nilai yang diberikan
    $path = $uri->getPath();

    // Jika segmen adalah 'siaponline', cek segmen kedua (controller)
    if ($segment == 'siaponline' && $uri->getTotalSegments() >= 2) {
        if ($uri->getSegment(2) == $value) {
            return 'active';
        }
    }
    // Untuk tautan lain, cek segmen pertama (home atau lainnya)
    elseif ($segment == 'home') {
        if ($path == '/' || $path == 'index.php') {
            return 'active';
        }
    }
    return '';
}

// Skema Warna: Primer (Hijau Tua) dan Sekunder (Kuning Amber)
// Custom AdminLTE Class: .bg-teal-custom (didefinisikan di style.css jika ada)
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title ?? 'CMT Centre Admin'; ?></title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/css/adminlte.min.css">

    <style>
        /* Definisi Warna Hijau Tua (Teal 800) untuk AdminLTE */
        .bg-teal-custom {
            background-color: #115E59 !important; /* Teal 800 */
            color: #ffffff !important;
        }
        .navbar-teal-custom {
            background-color: #115E59 !important;
        }
        .btn-primary, .bg-primary {
            background-color: #115E59 !important;
            border-color: #115E59 !important;
            color: #ffffff !important;
        }
        .btn-warning, .bg-warning {
             /* Kuning Amber 400 */
            background-color: #FBBF24 !important; 
            border-color: #FBBF24 !important;
            color: #000000 !important;
        }
        .sidebar-dark-primary .nav-sidebar>.nav-item>.nav-link.active, 
        .sidebar-light-primary .nav-sidebar>.nav-item>.nav-link.active {
            background-color: #115E59; /* Menu aktif tetap Teal */
        }
        /* Style tambahan untuk tampilan profil siswa */
        .profile-user-img {
            margin: 0 auto;
            width: 100px;
            padding: 3px;
            border: 3px solid #adb5bd;
        }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-teal-custom navbar-dark">
        <!-- Left navbar links -->
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="<?= base_url(); ?>" class="nav-link">CMT Centre Admin</a>
            </li>
        </ul>
        
        <!-- Right navbar links -->
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                    <i class="fas fa-expand-arrows-alt"></i>
                </a>
            </li>
             <!-- Tombol Logout -->
            <li class="nav-item">
                <a class="nav-link btn btn-sm btn-warning text-dark font-weight-bold" href="<?= base_url('logout'); ?>" role="button" title="Logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>
    </nav>
    <!-- /.navbar -->

    <!-- Main Sidebar Container -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <!-- Brand Logo -->
        <a href="<?= base_url('dashboard'); ?>" class="brand-link bg-teal-custom">
            <i class="fas fa-desktop ml-3 mr-2"></i>
            <span class="brand-text font-weight-light">CMT Centre</span>
        </a>

        <!-- Sidebar -->
        <div class="sidebar">
            <!-- Sidebar Menu -->
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                    
                    <!-- Menu Utama -->
                    <li class="nav-item">
                        <a href="<?= base_url('dashboard'); ?>" class="nav-link <?= is_active('home', ''); ?>">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard Utama</p>
                        </a>
                    </li>
                    
                    <!-- Header: Manajemen Internal -->
                    <li class="nav-header">Manajemen Internal Agensi</li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-briefcase"></i>
                            <p>Manajemen Proyek</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Manajemen Klien</p>
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a href="<?= base_url('siaponline/users'); ?>" class="nav-link <?= is_active('siaponline', 'users'); ?>">
                            <i class="nav-icon fas fa-user-shield"></i>
                            <p>Manajemen Pengguna</p>
                        </a>
                    </li>

                    <!-- Header: MODUL SIAK -->
                    <li class="nav-header">MODUL SIAK (Siap Online)</li>
                    
                    <li class="nav-item has-treeview 
                        <?php if ($uri->getSegment(1) == 'siaponline') echo 'menu-open'; ?>">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-graduation-cap"></i>
                            <p>
                                Modul SIAK
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="<?= base_url('siaponline'); ?>" class="nav-link <?= is_active('siaponline', 'index'); ?>">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Dashboard SIAK</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('siaponline/siswa'); ?>" class="nav-link <?= is_active('siaponline', 'siswa'); ?>">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Manajemen Siswa</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('siaponline/guru'); ?>" class="nav-link <?= is_active('siaponline', 'guru'); ?>">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Manajemen Guru</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('siaponline/kurikulum'); ?>" class="nav-link <?= is_active('siaponline', 'kurikulum'); ?>">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Manajemen Kurikulum</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('siaponline/absensi'); ?>" class="nav-link <?= is_active('siaponline', 'absensi'); ?>">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Manajemen Absensi</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('siaponline/nilai'); ?>" class="nav-link <?= is_active('siaponline', 'nilai'); ?>">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Input Nilai & Rapor</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('siaponline/keuangan'); ?>" class="nav-link <?= is_active('siaponline', 'keuangan'); ?>">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Manajemen Keuangan</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('siaponline/portalortu'); ?>" class="nav-link <?= is_active('siaponline', 'portalortu'); ?>">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Portal Orang Tua (Simulasi)</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('siaponline/portalguru'); ?>" class="nav-link <?= is_active('siaponline', 'portalguru'); ?>">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Portal Khusus Guru</p>
                                </a>
                            </li>
                            
                        </ul>
                    </li>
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
                        <h1 class="m-0"><?= $page_title ?? ''; ?></h1>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <!-- Breadcrumb Placeholder -->
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="<?= base_url('dashboard'); ?>">Home</a></li>
                            <?php if (isset($page_title)): ?>
                                <li class="breadcrumb-item active"><?= $page_title; ?></li>
                            <?php endif; ?>
                        </ol>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <div class="content">
            <div class="container-fluid">
                <?= $this->renderSection('content') ?>
            </div>
            <!-- /.container-fluid -->
        </div>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->

    <!-- Main Footer -->
    <footer class="main-footer">
        <!-- To the right -->
        <div class="float-right d-none d-sm-inline">
            Version 1.0.0
        </div>
        <!-- Default to the left -->
        <strong>Hak Cipta &copy; 2024 <a href="http://cmtc.co.id">CMT Centre</a>.</strong> Semua Hak Dilindungi.
    </footer>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->

<!-- jQuery -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/js/adminlte.min.js"></script>
</body>
</html>