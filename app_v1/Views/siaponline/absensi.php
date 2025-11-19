<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-lg-6">
        <!-- Panel Input Absensi Harian -->
        <div class="card card-primary card-outline">
            <div class="card-header bg-warning">
                <h3 class="card-title"><i class="fas fa-calendar-check"></i> Input Absensi Harian</h3>
            </div>
            <div class="card-body">
                <form>
                    <div class="form-group">
                        <label for="tanggal_absen">Tanggal Absensi</label>
                        <input type="date" class="form-control" id="tanggal_absen" value="<?= date('Y-m-d'); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="kelas_absen">Pilih Kelas</label>
                        <select class="form-control" id="kelas_absen" required>
                            <option value="">-- Pilih Kelas untuk Absen --</option>
                            <?php foreach ($classes as $class) : ?>
                                <option value="<?= $class; ?>"><?= $class; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <p class="text-muted mt-4">Setelah memilih kelas, tombol di bawah akan mengarahkan Anda ke halaman input detail siswa.</p>
                    <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-list-ol"></i> Mulai Input Absensi</button>
                </form>
            </div>
        </div>
        <!-- /.card Input Absensi -->
    </div>
    
    <div class="col-lg-6">
        <!-- Panel Rekap Absensi Terbaru -->
        <div class="card card-info card-outline">
            <div class="card-header bg-info">
                <h3 class="card-title"><i class="fas fa-history"></i> Rekap Absensi Terbaru (Hari Ini)</h3>
                <div class="card-tools">
                    <button class="btn btn-sm btn-success"><i class="fas fa-file-export"></i> Export Rekap</button>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped table-sm">
                    <thead>
                        <tr>
                            <th>Kelas</th>
                            <th>Hadir</th>
                            <th>Izin/Sakit</th>
                            <th>Alpa</th>
                            <th>Guru Input</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($daily_records)) : ?>
                            <?php foreach ($daily_records as $record) : ?>
                                <tr>
                                    <td><?= $record['kelas']; ?></td>
                                    <td><span class="badge bg-success"><?= $record['hadir']; ?></span></td>
                                    <td><span class="badge bg-warning"><?= $record['izin'] + $record['sakit']; ?></span></td>
                                    <td><span class="badge bg-danger"><?= $record['alpa']; ?></span></td>
                                    <td><?= $record['guru']; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr><td colspan="5" class="text-center">Belum ada data absensi hari ini.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <!-- /.card Rekap Absensi -->
    </div>
</div>
<?= $this->endSection() ?>