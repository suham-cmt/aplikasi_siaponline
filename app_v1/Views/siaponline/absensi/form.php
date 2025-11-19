<?php $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>
<div class="row">
    <div class="col-12">
        <!-- Flash Messages -->
        <?= view('layout/partials/flash_messages') ?>

        <div class="card card-info card-outline">
            <div class="card-header bg-info">
                <h3 class="card-title"><i class="fas fa-clipboard-list"></i> Form Absensi</h3>
                <div class="card-tools">
                    <a href="<?= base_url('siaponline/absensi'); ?>" class="btn btn-sm btn-light"><i class="fas fa-arrow-left"></i> Kembali ke Daftar Jadwal</a>
                </div>
            </div>
            <form action="<?= base_url('siaponline/absensi/save'); ?>" method="post">
                <?= csrf_field(); ?>
                
                <!-- Hidden Data Absensi -->
                <input type="hidden" name="jadwal_id" value="<?= esc($jadwal['id']); ?>">
                <!-- FIX PENTING: Menggunakan kelas_id_for_save yang dikirim dari Controller -->
                <input type="hidden" name="kelas_id" value="<?= esc($kelas_id_for_save); ?>"> 
                <input type="hidden" name="tanggal" value="<?= esc($today_date); ?>">

                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Kelas:</strong> <span class="badge badge-primary text-lg"><?= esc($jadwal['nama_kelas']); ?></span>
                        </div>
                        <div class="col-md-6 text-right">
                            <strong>Tanggal:</strong> <?= date('d M Y', strtotime($today_date)); ?>
                        </div>
                        <div class="col-12 mt-2">
                            <strong>Mata Pelajaran:</strong> <?= esc($jadwal['mapel_alias']); ?> - <?= esc($jadwal['mapel_nama']); ?> (<?= substr($jadwal['jam_mulai'], 0, 5); ?> - <?= substr($jadwal['jam_selesai'], 0, 5); ?>)
                        </div>
                    </div>
                    
                    <table class="table table-bordered table-striped table-sm">
                        <thead>
                            <tr class="bg-light">
                                <th style="width: 5%">#</th>
                                <th style="width: 15%">NIS</th>
                                <th>Nama Siswa</th>
                                <th style="width: 15%">Status Kehadiran</th>
                                <th style="width: 40%">Keterangan (Opsional)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; ?>
                            <?php foreach ($students as $student): ?>
                                <?php 
                                    $siswa_id = $student['id'];
                                    $current_status = $absensi_map[$siswa_id]['status'] ?? 'Hadir';
                                    $current_keterangan = $absensi_map[$siswa_id]['keterangan'] ?? '';
                                ?>
                                <tr>
                                    <td><?= $i++; ?></td>
                                    <td><?= esc($student['nis']); ?></td>
                                    <td><?= esc($student['nama']); ?></td>
                                    <td>
                                        <select name="absensi[<?= $siswa_id; ?>][status]" class="form-control form-control-sm" required>
                                            <?php foreach ($status_options as $status): ?>
                                                <option value="<?= $status; ?>" <?= ($current_status == $status ? 'selected' : ''); ?>>
                                                    <?= $status; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" name="absensi[<?= $siswa_id; ?>][keterangan]" class="form-control form-control-sm" value="<?= esc($current_keterangan); ?>" placeholder="Contoh: Surat dokter, Izin keluarga">
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer text-right">
                    <button type="submit" class="btn btn-info"><i class="fas fa-save"></i> Simpan Absensi</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>