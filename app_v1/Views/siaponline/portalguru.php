<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            <h5><i class="icon fas fa-user-check"></i> Selamat Datang, <?= explode(',', $teacher_info['nama'])[0]; ?>!</h5>
            Ini adalah dashboard khusus Anda. Fokus pada jadwal dan tugas yang perlu diselesaikan.
        </div>
    </div>
</div>

<div class="row">
    <!-- Kolom Informasi Guru -->
    <div class="col-lg-4">
        <div class="card card-primary card-outline">
            <div class="card-body box-profile">
                <div class="text-center">
                    <img class="profile-user-img img-fluid img-circle"
                         src="https://placehold.co/128x128/115E59/ffffff?text=RG"
                         alt="Foto Profil Guru">
                </div>

                <h3 class="profile-username text-center"><?= $teacher_info['nama']; ?></h3>
                <p class="text-muted text-center"><?= $teacher_info['bidang']; ?></p>

                <ul class="list-group list-group-unbordered mb-3">
                    <li class="list-group-item">
                        <b>NIP</b> <span class="float-right"><?= $teacher_info['nip']; ?></span>
                    </li>
                    <li class="list-group-item">
                        <b>Wali Kelas</b> <span class="float-right text-warning font-weight-bold"><?= $teacher_info['kelas_wali'] ?: '-'; ?></span>
                    </li>
                    <li class="list-group-item">
                        <b>Email</b> <span class="float-right"><?= $teacher_info['email']; ?></span>
                    </li>
                </ul>
                <a href="#" class="btn btn-warning btn-block"><b>Ganti Password</b></a>
            </div>
        </div>
    </div>
    
    <!-- Kolom Tugas dan Jadwal -->
    <div class="col-lg-8">
        <!-- Jadwal Mengajar Hari Ini -->
        <div class="card card-info card-outline">
            <div class="card-header bg-info">
                <h3 class="card-title"><i class="fas fa-calendar-alt"></i> Jadwal Mengajar Hari Ini</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Mata Pelajaran</th>
                            <th>Kelas</th>
                            <th>Status</th>
                            <th>Aksi Cepat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($current_schedule as $item) : ?>
                            <tr>
                                <td><?= $item['waktu']; ?></td>
                                <td><?= $item['mapel']; ?></td>
                                <td><?= $item['kelas']; ?></td>
                                <td>
                                    <?php 
                                        $badge_class = ($item['status'] == 'Mengajar') ? 'bg-primary' : 'bg-secondary';
                                        echo "<span class='badge {$badge_class}'>{$item['status']}</span>";
                                    ?>
                                </td>
                                <td>
                                    <?php if ($item['status'] == 'Mengajar') : ?>
                                        <a href="<?= base_url('siaponline/absensi'); ?>" class="btn btn-xs btn-success"><i class="fas fa-clipboard-check"></i> Absensi</a>
                                    <?php else : ?>
                                        -
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tugas Prioritas -->
        <div class="card card-danger card-outline">
            <div class="card-header bg-danger">
                <h3 class="card-title"><i class="fas fa-exclamation-circle"></i> Tugas Prioritas (To-Do)</h3>
            </div>
            <div class="card-body p-0">
                <ul class="todo-list" data-widget="todo-list">
                    <?php foreach ($tasks as $task) : ?>
                        <li class="<?= ($task['status'] == 'Selesai' ? 'done' : ''); ?>">
                            <span class="handle"><i class="fas fa-ellipsis-v"></i> <i class="fas fa-ellipsis-v"></i></span>
                            <span class="text"><?= $task['tugas']; ?> (<?= $task['kelas']; ?>)</span>
                            <small class="badge <?= ($task['status'] == 'Urgent' ? 'badge-danger' : 'badge-primary'); ?>"><i class="far fa-clock"></i> <?= $task['status']; ?></small>
                            <div class="tools">
                                <i class="fas fa-edit"></i>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="card-footer text-center">
                <button class="btn btn-sm btn-outline-primary"><i class="fas fa-list-ul"></i> Lihat Semua Tugas</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>