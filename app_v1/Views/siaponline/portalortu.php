<?php $this->extend('layout/main') ?>

<?php $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="alert alert-warning alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            <h5><i class="icon fas fa-info-circle"></i> Mode Simulasi!</h5>
            Halaman ini adalah simulasi tampilan yang akan dilihat oleh Orang Tua siswa. (Level: Siswa)
        </div>
    </div>
</div>

<?php if (empty($siswa)): ?>
<div class="row">
    <div class="col-12">
        <div class="alert alert-danger">
            <h4><i class="icon fas fa-times-circle"></i> Akses Ditolak!</h4>
            Akun Anda (<?= session()->get('user_email'); ?>) tidak terhubung dengan data Siswa mana pun. Silakan hubungi Administrator Sistem.
        </div>
    </div>
</div>
<?php else: ?>

<div class="row">
    <div class="col-lg-4">
        <!-- Profil Siswa -->
        <div class="card card-primary card-outline">
            <div class="card-header bg-primary">
                <h3 class="card-title"><i class="fas fa-user-circle"></i> Profil Siswa</h3>
            </div>
            <div class="card-body box-profile">
                <div class="text-center">
                    <img class="profile-user-img img-fluid img-circle"
                        src="https://placehold.co/128x128/9CA3AF/ffffff?text=BC"
                        alt="User profile picture">
                </div>

                <h3 class="profile-username text-center"><?= esc($siswa['nama']); ?></h3>
                <p class="text-muted text-center"><?= esc($siswa['kelas']); ?></p>

                <ul class="list-group list-group-unbordered mb-3">
                    <li class="list-group-item">
                        <b>NIS</b> <span class="float-right"><?= esc($siswa['nis']); ?></span>
                    </li>
                    <li class="list-group-item">
                        <!-- Perlu data Wali Kelas dari Controller/Database di implementasi nyata -->
                        <b>Wali Kelas</b> <span class="float-right"><?= esc($siswa['wali'] ?? 'Belum Ditetapkan'); ?></span>
                    </li>
                    <li class="list-group-item">
                        <!-- Status Keuangan (Simulasi) -->
                        <b>Keuangan</b> <span class="float-right text-success font-weight-bold"><?= esc($siswa['status_keuangan'] ?? 'Lunas'); ?></span>
                    </li>
                </ul>
                <a href="#" class="btn btn-warning btn-block"><b>Hubungi Wali Kelas</b></a>
            </div>
        </div>
        <!-- Kartu Absensi -->
        <div class="card card-danger card-outline">
            <div class="card-header bg-danger">
                <h3 class="card-title"><i class="fas fa-calendar-times"></i> Rekap Absensi Bulan Ini</h3>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-3">
                        <span class="text-success text-lg"><?= esc($kehadiran_bulan_ini['Hadir']); ?></span>
                        <p class="text-sm">Hadir</p>
                    </div>
                    <div class="col-3">
                        <span class="text-warning text-lg"><?= esc($kehadiran_bulan_ini['Sakit']); ?></span>
                        <p class="text-sm">Sakit</p>
                    </div>
                    <div class="col-3">
                        <span class="text-info text-lg"><?= esc($kehadiran_bulan_ini['Izin']); ?></span>
                        <p class="text-sm">Izin</p>
                    </div>
                    <div class="col-3">
                        <span class="text-danger text-lg"><?= esc($kehadiran_bulan_ini['Alpa']); ?></span>
                        <p class="text-sm">Alpa</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-8">
        <!-- Panel Nilai Siswa -->
        <div class="card card-info card-outline">
            <div class="card-header bg-info">
                <h3 class="card-title"><i class="fas fa-chart-line"></i> Nilai Terbaru (Semester Ganjil)</h3>
                <div class="card-tools">
                    <button class="btn btn-sm btn-success"><i class="fas fa-download"></i> Unduh Rapor</button>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Mata Pelajaran</th>
                            <th>Nilai Akhir</th>
                            <th>Guru Pengampu</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($student_grades)) : ?>
                            <?php foreach ($student_grades as $grade) : ?>
                                <tr>
                                    <td><?= esc($grade['mapel']); ?></td>
                                    <td><span class="badge bg-primary text-lg"><?= esc($grade['nilai']); ?></span></td>
                                    <td><?= esc($grade['guru']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <tr>
                                <td>** Rata-rata Nilai **</td>
                                <?php 
                                    $total_nilai = array_sum(array_column($student_grades, 'nilai'));
                                    $rata_rata = count($student_grades) > 0 ? round($total_nilai / count($student_grades), 1) : 0;
                                ?>
                                <td><span class="badge bg-warning text-lg font-weight-bold"><?= $rata_rata; ?></span></td>
                                <td></td>
                            </tr>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="text-center">Belum ada data nilai yang diterbitkan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                
                <h5 class="mt-4 text-primary">Catatan Wali Kelas:</h5>
                <p class="text-muted">Ananda <?= esc($siswa['nama']); ?> menunjukkan perkembangan baik. Terus tingkatkan fokus belajar!</p>
            </div>
        </div>
        
        <!-- Panel Jadwal Pelajaran -->
        <div class="card card-success card-outline">
            <div class="card-header bg-success">
                <h3 class="card-title"><i class="fas fa-clock"></i> Jadwal Pelajaran</h3>
            </div>
            <div class="card-body">
                <p class="text-center text-muted">Akan ditampilkan jadwal pelajaran khusus untuk kelas <?= esc($siswa['kelas']); ?> di sini.</p>
            </div>
        </div>
    </div>
</div>

<?php endif; ?>

<?= $this->endSection() ?>