<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-lg-12">
        <div class="alert alert-info alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            <h5><i class="icon fas fa-graduation-cap"></i> Modul Siap Online (SIAK) Aktif!</h5>
            Gunakan panel ini untuk mengelola data akademik, siswa, dan guru.
        </div>
    </div>
</div>

<div class="row">
    <!-- Box 1: Jumlah Siswa Aktif -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>1.540</h3>
                <p>Siswa Aktif</p>
            </div>
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
            <a href="<?= base_url('siaponline/siswa'); ?>" class="small-box-footer">
                Manajemen Siswa <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
    
    <!-- Box 2: Jumlah Guru -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3>85</h3>
                <p>Guru dan Staf Pengajar</p>
            </div>
            <div class="icon">
                <i class="fas fa-chalkboard-teacher"></i>
            </div>
            <a href="#" class="small-box-footer">
                Manajemen Guru <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
    
    <!-- Box 3: Nilai Belum Terinput -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>42</h3>
                <p>Mata Pelajaran (Belum Input Nilai)</p>
            </div>
            <div class="icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <a href="#" class="small-box-footer">
                Input Nilai <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Box 4: Pembayaran Tertunda -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>Rp 12,5 Juta</h3>
                <p>Pembayaran SPP Tertunda</p>
            </div>
            <div class="icon">
                <i class="fas fa-wallet"></i>
            </div>
            <a href="#" class="small-box-footer">
                Laporan Keuangan <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</div>
<!-- /.row -->

<div class="row">
    <div class="col-lg-7">
        <!-- Aktivitas Terbaru Siswa -->
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h5 class="m-0">Aktivitas Absensi Terbaru</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Nama Siswa</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>07:05 WIB</td>
                            <td>Anisa Putri</td>
                            <td><span class="badge bg-success">Hadir</span></td>
                        </tr>
                        <tr>
                            <td>07:15 WIB</td>
                            <td>Budi Santoso</td>
                            <td><span class="badge bg-danger">Terlambat</span></td>
                        </tr>
                        <tr>
                            <td>08:00 WIB</td>
                            <td>Citra Dewi</td>
                            <td><span class="badge bg-warning">Izin</span></td>
                        </tr>
                        <tr>
                            <td>08:30 WIB</td>
                            <td>Dion Pamungkas</td>
                            <td><span class="badge bg-success">Hadir</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <!-- Pengumuman & Notifikasi -->
        <div class="card card-info card-outline">
            <div class="card-header bg-info">
                <h5 class="m-0">Pengumuman Penting</h5>
            </div>
            <div class="card-body">
                <p class="text-sm">
                    **Jadwal Ujian Akhir Semester** telah diunggah ke portal. Mohon informasikan kepada seluruh guru untuk segera memasukkan materi dan soal ujian.
                    <br><br>
                    *24 Oktober 2024 - Modul Pembayaran*
                </p>
                <a href="#" class="btn btn-sm btn-info">Lihat Semua Pengumuman</a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>