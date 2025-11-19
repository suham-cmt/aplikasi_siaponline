<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-lg-12">
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            <h5><i class="icon fas fa-check"></i> Selamat Datang!</h5>
            Panel admin ini telah berhasil diintegrasikan dengan CodeIgniter 4 dan AdminLTE.
        </div>
    </div>
</div>

<div class="row">
    <!-- Box 1: Proyek Aktif -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>12</h3>
                <p>Proyek Aktif (Bulan Ini)</p>
            </div>
            <div class="icon">
                <i class="fas fa-briefcase"></i>
            </div>
            <a href="#" class="small-box-footer">
                Lihat Semua <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
    
    <!-- Box 2: Klien Baru -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>4</h3>
                <p>Klien Baru</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-plus"></i>
            </div>
            <a href="#" class="small-box-footer">
                Lihat Detail <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
    
    <!-- Box 3: Pendapatan (Menggunakan Warna Hijau Tua/Success) -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>53<sup style="font-size: 20px">%</sup></h3>
                <p>Progres Kuartal (Target)</p>
            </div>
            <div class="icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <a href="#" class="small-box-footer">
                Laporan Keuangan <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Box 4: Tiket Bantuan -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>65</h3>
                <p>Tiket Bantuan Terbuka</p>
            </div>
            <div class="icon">
                <i class="fas fa-headset"></i>
            </div>
            <a href="#" class="small-box-footer">
                Lihat Tiket <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</div>
<!-- /.row -->

<div class="row">
    <div class="col-lg-6">
        <!-- Contoh Card AdminLTE (Proyek Terbaru) -->
        <div class="card card-primary card-outline">
            <div class="card-header bg-primary">
                <h5 class="m-0">Proyek SIAK Terbaru</h5>
            </div>
            <div class="card-body">
                <h6 class="card-title">Sistem Pendaftaran Siswa Baru Online</h6>
                <p class="card-text">
                    Pengembangan Modul pembayaran terintegrasi dengan Bank XYZ. Status: 80% Selesai.
                </p>
                <a href="#" class="btn btn-sm btn-primary">Lihat Proyek</a>
                <a href="#" class="btn btn-sm btn-secondary">Aktivitas</a>
            </div>
        </div>
        
        <!-- Contoh Card AdminLTE (Kontak Baru) -->
        <div class="card card-warning card-outline">
            <div class="card-header">
                <h5 class="m-0">Permintaan Konsultasi Baru</h5>
            </div>
            <div class="card-body">
                <h6 class="card-title text-warning">Retail ABC - Permintaan E-Commerce</h6>
                <p class="card-text">
                    Membutuhkan platform E-Commerce untuk 5000 SKU produk dengan integrasi POS.
                </p>
                <a href="#" class="btn btn-sm btn-warning">Hubungi</a>
            </div>
        </div>
    </div>
    <!-- /.col-md-6 -->

    <div class="col-lg-6">
        <!-- Peta Aktivitas Klien (Placeholder) -->
        <div class="card card-teal-custom card-outline">
            <div class="card-header bg-teal-custom">
                <h5 class="m-0">Aktivitas Klien Global</h5>
            </div>
            <div class="card-body">
                <p class="card-text">
                    [Placeholder untuk grafik atau peta interaktif di versi full CI4]
                </p>
                <img src="https://placehold.co/600x300/115E59/ffffff?text=Peta+Aktivitas+Proyek" alt="Aktivitas Peta" class="w-full rounded-lg">
            </div>
        </div>
    </div>
    <!-- /.col-md-6 -->
</div>
<!-- /.row -->
<?= $this->endSection() ?>