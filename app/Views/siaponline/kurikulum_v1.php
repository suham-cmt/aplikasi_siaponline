<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <!-- Status Kurikulum Aktif -->
        <div class="alert alert-info alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            <h5><i class="icon fas fa-cogs"></i> Kurikulum Aktif:</h5>
            Saat ini sistem menggunakan Kurikulum: <strong><?= $current_curriculum; ?></strong>.
        </div>
    </div>
    
    <div class="col-lg-6">
        <!-- Panel Manajemen Mata Pelajaran -->
        <div class="card card-primary card-outline">
            <div class="card-header bg-primary">
                <h3 class="card-title"><i class="fas fa-book"></i> Manajemen Mata Pelajaran</h3>
                <div class="card-tools">
                    <button class="btn btn-sm btn-warning"><i class="fas fa-plus"></i> Tambah MP</button>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped table-sm">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Mata Pelajaran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>MTK</td><td>Matematika Wajib</td><td><button class="btn btn-xs btn-info">Edit</button></td></tr>
                        <tr><td>BIN</td><td>Bahasa Indonesia</td><td><button class="btn btn-xs btn-info">Edit</button></td></tr>
                        <tr><td>INF</td><td>Informatika</td><td><button class="btn btn-xs btn-info">Edit</button></td></tr>
                        <tr><td>ENG</td><td>Bahasa Inggris</td><td><button class="btn btn-xs btn-info">Edit</button></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Panel Manajemen Kelas -->
        <div class="card card-info card-outline">
            <div class="card-header bg-info">
                <h3 class="card-title"><i class="fas fa-door-open"></i> Daftar Kelas Aktif</h3>
            </div>
            <div class="card-body">
                <ul class="list-group">
                    <?php foreach ($classes as $class) : ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <?= $class; ?>
                            <button class="btn btn-sm btn-outline-info">Detail</button>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6">
        <!-- Panel Jadwal Pelajaran -->
        <div class="card card-success card-outline">
            <div class="card-header bg-success">
                <h3 class="card-title"><i class="fas fa-clock"></i> Jadwal Pelajaran (Preview)</h3>
                <div class="card-tools">
                    <button class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Atur Jadwal</button>
                </div>
            </div>
            <div class="card-body">
                <?php foreach ($schedule as $daily_schedule) : ?>
                    <h5 class="mt-2 text-primary font-weight-bold"><?= $daily_schedule['hari']; ?></h5>
                    <table class="table table-sm table-bordered">
                        <thead>
                            <tr>
                                <th style="width: 25%">Jam</th>
                                <th>Mata Pelajaran</th>
                                <th>Kelas</th>
                                <th>Guru</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($daily_schedule['jadwal'] as $item) : ?>
                                <tr>
                                    <td><?= $item['jam']; ?></td>
                                    <td><?= $item['mapel']; ?></td>
                                    <td><?= $item['kelas']; ?></td>
                                    <td><?= $item['guru']; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endforeach; ?>
                <p class="text-sm text-muted mt-4">Jadwal ini adalah contoh, dapat diatur penuh di bagian "Atur Jadwal".</p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>