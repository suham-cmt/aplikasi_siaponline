<?php $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>
<div class="row">
    <div class="col-12">
        <!-- Flash Messages -->
        <?= view('layout/partials/flash_messages') ?>

        <div class="card card-primary card-outline">
            <div class="card-header bg-success">
                <h3 class="card-title"><i class="fas fa-calendar-check"></i> Jadwal Mengajar Hari Ini - <strong><?= $today_indo; ?>, <?= date('d M Y', strtotime($today_date)); ?></strong></h3>
               <div class="card-tools">
                    <a href="<?= base_url('siaponline/absensi/rekap'); ?>" class="btn btn-sm btn-light"><i class="fas fa-calendar-check"></i> Rekap Absensi</a>
                </div>
            </div>
            <div class="card-body">
                <?php if (isset($error_message)): ?>
                    <div class="alert alert-danger text-center">
                        <i class="icon fas fa-times-circle"></i> <?= $error_message; ?>
                    </div>
                <?php elseif (empty($jadwal)): ?>
                    <div class="alert alert-info text-center">
                        <i class="icon fas fa-info-circle"></i> Tidak ada jadwal yang terdaftar pada hari **<?= $today_indo; ?>**.
                    </div>
                <?php else: ?>
                    <p class="text-muted">Berikut adalah daftar jadwal yang harus diabsen untuk hari ini. Silakan klik **Absen** untuk memasukkan data kehadiran siswa.</p>
                    
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr class="bg-success text-white">
                                <th style="width: 5%">#</th>
                                <th>Waktu</th>
                                <th>Kelas</th>
                                <th>Mata Pelajaran</th>
                                <th>Guru Pengajar</th>
                                <th style="width: 20%" class="text-center">Status Absensi</th>
                                <th style="width: 15%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; ?>
                            <?php foreach ($jadwal as $j): ?>
                            <tr>
                                <td><?= $i++; ?></td>
                                <td><?= substr($j['jam_mulai'], 0, 5); ?> - <?= substr($j['jam_selesai'], 0, 5); ?></td>
                                <td><?= $j['nama_kelas']; ?></td>
                                <td><?= $j['mapel_alias'] ?? $j['mapel_nama']; ?></td>
                                <td><?= $j['nama_guru']; ?></td>
                                <td class="text-center">
                                    <?php if ($j['sudah_absen']): ?>
                                        <span class="badge badge-success"><i class="fas fa-check-circle"></i> Selesai Diabsen</span>
                                    <?php else: ?>
                                        <span class="badge badge-warning"><i class="fas fa-exclamation-triangle"></i> Belum Diabsen</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <a href="<?= base_url('siaponline/absensi/create/' . $j['id']); ?>" 
                                       class="btn btn-<?= $j['sudah_absen'] ? 'info' : 'success'; ?> btn-sm">
                                        <i class="fas fa-clipboard-list"></i> <?= $j['sudah_absen'] ? 'Lihat/Edit Absen' : 'Absen Sekarang'; ?>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>