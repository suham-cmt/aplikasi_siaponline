<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <!-- Panel Filter Pilihan Kelas/Semester -->
        <div class="card card-primary card-outline">
            <div class="card-header bg-warning">
                <h3 class="card-title"><i class="fas fa-filter"></i> Pilih Filter Input Nilai</h3>
            </div>
            <div class="card-body">
                <form>
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label for="semester">Semester</label>
                            <select class="form-control" id="semester" required>
                                <option>Ganjil 2024/2025</option>
                                <option>Genap 2024/2025</option>
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="kelas">Pilih Kelas</label>
                            <select class="form-control" id="kelas" required>
                                <option value="">-- Pilih Kelas --</option>
                                <?php foreach ($classes as $class) : ?>
                                    <option value="<?= $class; ?>"><?= $class; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4 form-group d-flex align-items-end">
                            <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-search"></i> Tampilkan Mata Pelajaran</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- /.card Filter -->

        <!-- Panel Daftar Mata Pelajaran untuk Kelas yang Dipilih -->
        <div class="card card-info card-outline">
            <div class="card-header bg-info">
                <h3 class="card-title"><i class="fas fa-book-open"></i> Daftar Mata Pelajaran [Kelas: XII IPA 1]</h3>
                <div class="card-tools">
                    <button class="btn btn-success btn-sm"><i class="fas fa-print"></i> Cetak Rapor Kelas Ini</button>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th style="width: 5%">No.</th>
                            <th>Kode MP</th>
                            <th>Nama Mata Pelajaran</th>
                            <th>Guru Pengampu</th>
                            <th style="width: 15%">Status Input</th>
                            <th style="width: 15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach ($subjects as $subject) : ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $subject['kode']; ?></td>
                                <td><?= $subject['nama']; ?></td>
                                <td><?= $subject['guru']; ?></td>
                                <td><span class="badge bg-danger">Belum Selesai</span></td>
                                <td>
                                    <button class="btn btn-warning btn-sm"><i class="fas fa-keyboard"></i> Input Nilai</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td>GEO</td>
                            <td>Geografi</td>
                            <td>Ibu Siti Aisyah, S.Pd.</td>
                            <td><span class="badge bg-success">Selesai</span></td>
                            <td>
                                <button class="btn btn-warning btn-sm"><i class="fas fa-pen"></i> Edit Nilai</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <!-- /.card Mata Pelajaran -->
    </div>
</div>
<?= $this->endSection() ?>