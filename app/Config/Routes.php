<?php

use CodeIgniter\Router\RouteCollection;
// Import Controller yang relevan
use App\Controllers\Home;
use App\Controllers\Siaponline\UserController;
use App\Controllers\Siaponline\GuruController;
use App\Controllers\Siaponline\SiswaController;
use App\Controllers\Siaponline\PortalOrtuController;
use App\Controllers\Siaponline\KurikulumController; 
use App\Controllers\Siaponline\KelasController; 
use App\Controllers\Siaponline\JadwalController;

/**
 * @var RouteCollection $routes
 */

// Route Default - Mengarah ke Home Controller
$routes->get('/', 'Home::index');

// Rute Autentikasi (Tidak perlu filter auth)
$routes->get('login', 'Home::index');
$routes->post('login/action', 'Home::loginAction'); // Login via POST
$routes->get('logout', 'Home::logout');

// Rute Dashboard Utama (Memerlukan Filter Auth untuk semua level yang diizinkan)
// Level: Admin, Guru, Keuangan, Kepsek
$routes->get('dashboard', 'Home::dashboard', ['filter' => 'auth:Admin,Guru,Keuangan,Kepsek']);

// ==================================================================================
// RUTE MODUL SIAK (SIAP ONLINE) - DENGAN FILTER OTORISASI PER GRUP
// ==================================================================================

// Grup Rute MODUL SIAK
$routes->group('siaponline', function($routes) {
    
    // Rute Dashboard SIAK (Semua Level SIAK)
    $routes->get('/', 'Siaponline::index', ['filter' => 'auth:Admin,Guru,Keuangan,Kepsek']);
    
    // ----------------------------------------------------------------------
    // MODUL MANAJEMEN PENGGUNA (Khusus Admin)
    // Controller: Siaponline\UserController
    // ----------------------------------------------------------------------
    $routes->group('users', ['filter' => 'auth:Admin'], function($routes) {
        $routes->get('/', 'Siaponline\UserController::index'); // Tampil Data
        $routes->post('save', 'Siaponline\UserController::save'); // Tambah/Edit
        $routes->post('delete/(:num)', 'Siaponline\UserController::delete/$1'); // Hapus
    });

    // ----------------------------------------------------------------------
    // MODUL MANAJEMEN GURU (Admin, Guru)
    // Controller: Siaponline\GuruController
    // ----------------------------------------------------------------------
    $routes->group('guru', ['filter' => 'auth:Admin,Guru'], function($routes) {
        $routes->get('/', 'Siaponline\GuruController::index'); // Tampil Data
        $routes->post('save', 'Siaponline\GuruController::save'); // Tambah/Edit
        $routes->post('delete/(:num)', 'Siaponline\GuruController::delete/$1'); // Hapus
    });

    // ----------------------------------------------------------------------
    // MODUL MANAJEMEN SISWA (Admin, Guru)
    // Controller: Siaponline\SiswaController
    // ----------------------------------------------------------------------
    $routes->group('siswa', ['filter' => 'auth:Admin,Guru'], function($routes) {
        $routes->get('/', 'Siaponline\SiswaController::index'); // Tampil Data
        $routes->post('save', 'Siaponline\SiswaController::save'); // Tambah/Edit
        $routes->post('delete/(:num)', 'Siaponline\SiswaController::delete/$1'); // Hapus
    });
    
    // ----------------------------------------------------------------------
    // MODUL MANAJEMEN KURIKULUM (Mata Pelajaran) [CRUD DITAMBAHKAN]
    // Controller: Siaponline\KurikulumController
    // ----------------------------------------------------------------------
    $routes->group('kurikulum', ['filter' => 'auth:Admin,Guru'], function($routes) {
        $routes->get('/', 'Siaponline\KurikulumController::index'); // Tampil Data Mapel (READ)
        $routes->post('save', 'Siaponline\KurikulumController::save'); // Tambah/Edit Mapel (CREATE/UPDATE)
        $routes->post('delete/(:num)', 'Siaponline\KurikulumController::delete/$1'); // Hapus Mapel (DELETE)
    });
    
    // ----------------------------------------------------------------------
    // MODUL MANAJEMEN KELAS / ROMBEL [CRUD DITAMBAHKAN]
    // Controller: Siaponline\KelasController
    // ----------------------------------------------------------------------
    $routes->group('kelas', ['filter' => 'auth:Admin,Guru'], function($routes) {
        $routes->get('/', 'Siaponline\KelasController::index'); // Tampil Data Kelas (READ)
        $routes->post('save', 'Siaponline\KelasController::save'); // Tambah/Edit Kelas (CREATE/UPDATE)
        $routes->post('delete/(:num)', 'Siaponline\KelasController::delete/$1'); // Hapus Kelas (DELETE)
    });
    
    // ----------------------------------------------------------------------
    // MODUL MANAJEMEN JADWAL (BARU) [CRUD & GROUPING DITAMBAHKAN]
    // Controller: Siaponline\JadwalController
    // ----------------------------------------------------------------------
    $routes->group('jadwal', ['filter' => 'auth:Admin,Guru'], function($routes) {
        // Rute Utama (CRUD)
        $routes->get('/', 'Siaponline\JadwalController::index'); 
        $routes->post('save', 'Siaponline\JadwalController::save'); 
        $routes->post('delete/(:num)', 'Siaponline\JadwalController::delete/$1'); 
        
        // Rute Pengelompokan
        $routes->get('perkelas', 'Siaponline\JadwalController::jadwalPerKelas');
        $routes->get('perguru', 'Siaponline\JadwalController::jadwalPerGuru');
		$routes->get('harian', 'Siaponline\JadwalController::jadwalHarian'); 

    });
	
    $routes->group('absensi', ['filter' => 'auth:Admin,Guru'], function($routes) {
        // Rute Utama (CRUD)
		$routes->get('absensi', 'Siaponline\AbsensiController::index');
		$routes->get('absensi/create/(:num)', 'Siaponline\AbsensiController::absensiForm/$1');
		$routes->post('absensi/save', 'Siaponline\AbsensiController::save');

    });
    	$routes->get('absensi', 'Siaponline\AbsensiController::index');
		$routes->get('absensi/create/(:num)', 'Siaponline\AbsensiController::create/$1');
		$routes->post('absensi/save', 'Siaponline\AbsensiController::save');
		$routes->get('absensi/rekap', 'Siaponline\AbsensiController::rekapAbsensi');

    // Rute lain yang menggunakan Controller Siaponline::

   // Manajemen Nilai (NILAI) -- MODUL BARU
    $routes->get('nilai', 'Siaponline\NilaiController::index');
    $routes->post('nilai/form', 'Siaponline\NilaiController::nilaiForm'); // POST request to show the form
    $routes->post('nilai/save', 'Siaponline\NilaiController::save');

    $routes->get('portalguru', 'Siaponline::portalguru', ['filter' => 'auth:Admin,Guru']);

    // ----------------------------------------------------------------------
    // MODUL KEUANGAN (Admin, Keuangan)
    // Controller: Siaponline::keuangan
    // ----------------------------------------------------------------------
    $routes->get('keuangan', 'Siaponline::keuangan', ['filter' => 'auth:Admin,Keuangan']);

    // ----------------------------------------------------------------------
    // MODUL ORANG TUA/SISWA (Admin, Siswa, Kepsek)
    // Controller: Siaponline\PortalOrtuController
    // ----------------------------------------------------------------------
    $routes->get('portalortu', 'Siaponline\PortalOrtuController::index', ['filter' => 'auth:Admin,Siswa,Kepsek']);

});


// Rute ini harus selalu berada di bagian akhir
if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}