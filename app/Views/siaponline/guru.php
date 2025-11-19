<?php $this->extend('layout/main') ?>

<?php $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button> <?= session()->getFlashdata('success'); ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button> <?= session()->getFlashdata('error'); ?></div>
        <?php endif; ?>
        
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-chalkboard-teacher"></i> Daftar Guru dan Staf Pengajar</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-add">
                        <i class="fas fa-plus"></i> Tambah Guru Baru
                    </button>
                </div>
            </div>
            <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th style="width: 5%">ID</th>
                            <th>NIP</th>
                            <th>Nama Guru</th>
                            <th>Bidang Studi</th>
                            <th>Email Akun</th>
                            <th>Status</th>
                            <th style="width: 15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($teachers)): ?>
                            <?php foreach ($teachers as $teacher): ?>
                                <tr>
                                    <td><?= $teacher['id']; ?></td>
                                    <td><?= $teacher['nip']; ?></td>
                                    <td><?= $teacher['nama']; ?></td>
                                    <td><?= $teacher['bidang_studi']; ?></td>
                                    <td><?= $teacher['email'] ?: '— (Belum memiliki akun login)'; ?></td>
                                    <td>
                                        <?php $badge_class = ($teacher['status'] == 'Aktif') ? 'bg-success' : 'bg-danger'; ?>
                                        <span class="badge <?= $badge_class; ?>"><?= $teacher['status']; ?></span>
                                    </td>
                                    <td>
                                        <button class="btn btn-info btn-sm btn-edit" 
                                            data-id="<?= $teacher['id']; ?>"
                                            data-user-id="<?= $teacher['user_id']; ?>"
                                            data-email="<?= $teacher['email']; ?>"
                                            data-nip="<?= $teacher['nip']; ?>"
                                            data-nama="<?= $teacher['nama']; ?>"
                                            data-bidang="<?= $teacher['bidang_studi']; ?>"
                                            data-status="<?= $teacher['status']; ?>"
                                            data-toggle="modal" data-target="#modal-edit">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <button class="btn btn-danger btn-sm btn-delete" data-id="<?= $teacher['id']; ?>" data-toggle="modal" data-target="#modal-delete">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center">Belum ada data Guru yang terdaftar.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ============================================= -->
<!-- MODAL KHUSUS TAMBAH GURU (#modal-add)         -->
<!-- ============================================= -->
<div class="modal fade" id="modal-add">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h4 class="modal-title">Tambah Guru Baru</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('siaponline/guru/save'); ?>" method="post">
                <div class="modal-body">
                    <input type="hidden" name="id" value="">
                    
                    <h5 class="mt-3 mb-2 text-primary"><i class="fas fa-user-circle"></i> Data Akun Login</h5>
                    <p class="text-muted small">Akun akan dibuat dengan Level Akses 'Guru'.</p>

                    <div class="form-group">
                        <label for="email_add">Email (Akun Login)</label>
                        <input type="email" name="email" class="form-control" id="email_add" placeholder="Email unik untuk login" required>
                    </div>
                    <div class="form-group">
                        <label for="password_add">Password Awal</label>
                        <input type="password" name="password" class="form-control" id="password_add" placeholder="Password untuk akun login" required>
                    </div>

                    <h5 class="mt-4 mb-2 text-primary"><i class="fas fa-info-circle"></i> Data Kepegawaian</h5>

                    <div class="form-group">
                        <label for="nip_add">NIP</label>
                        <input type="text" name="nip" class="form-control" id="nip_add" placeholder="Nomor Induk Pegawai" required>
                    </div>
                    <div class="form-group">
                        <label for="nama_add">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" id="nama_add" placeholder="Nama Guru" required>
                    </div>
                    <div class="form-group">
                        <label for="bidang_studi_add">Bidang Studi/Jabatan</label>
                        <input type="text" name="bidang_studi" class="form-control" id="bidang_studi_add" placeholder="Contoh: Matematika, Kepala Sekolah" required>
                    </div>
                    <div class="form-group">
                        <label for="status_add">Status Kepegawaian</label>
                        <select name="status" class="form-control" id="status_add" required>
                            <option value="Aktif">Aktif</option>
                            <option value="Cuti">Cuti</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================= -->
<!-- MODAL KHUSUS EDIT GURU (#modal-edit)          -->
<!-- ============================================= -->
<div class="modal fade" id="modal-edit">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h4 class="modal-title">Edit Data Guru dan Akun Login</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('siaponline/guru/save'); ?>" method="post">
                <div class="modal-body">
                    <input type="hidden" name="id" id="guru_id_edit">
                    <input type="hidden" name="user_id" id="user_id_edit"> 

                    <h5 class="mt-3 mb-2 text-primary"><i class="fas fa-user-circle"></i> Data Akun Login</h5>
                    
                    <div class="form-group">
                        <label for="email_edit">Email (Akun Login)</label>
                        <input type="email" name="email" class="form-control" id="email_edit" placeholder="Email unik untuk login" required>
                        <small class="text-muted">Email ini akan digunakan untuk login (Level: Guru).</small>
                    </div>
                    <div class="form-group">
                        <label for="password_edit">Password</label>
                        <input type="password" name="password" class="form-control" id="password_edit" placeholder="Isi hanya jika ingin mengubah password">
                        <small class="text-muted">Kosongkan jika tidak ingin mengubah password saat Edit.</small>
                    </div>

                    <h5 class="mt-4 mb-2 text-primary"><i class="fas fa-info-circle"></i> Data Kepegawaian</h5>

                    <div class="form-group">
                        <label for="nip_edit">NIP</label>
                        <input type="text" name="nip" class="form-control" id="nip_edit" placeholder="Nomor Induk Pegawai" required>
                    </div>
                    <div class="form-group">
                        <label for="nama_edit">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" id="nama_edit" placeholder="Nama Guru" required>
                    </div>
                    <div class="form-group">
                        <label for="bidang_studi_edit">Bidang Studi/Jabatan</label>
                        <input type="text" name="bidang_studi" class="form-control" id="bidang_studi_edit" placeholder="Contoh: Matematika, Kepala Sekolah" required>
                    </div>
                    <div class="form-group">
                        <label for="status_edit">Status Kepegawaian</label>
                        <select name="status" class="form-control" id="status_edit" required>
                            <option value="Aktif">Aktif</option>
                            <option value="Cuti">Cuti</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-info">Update Data</button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- Modal Hapus Guru -->
<div class="modal fade" id="modal-delete">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h4 class="modal-title">Konfirmasi Hapus</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="" method="post" id="form-delete">
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus data Guru ini secara permanen?</p>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Ya, Hapus!</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $this->endSection() ?>

<?php $this->section('js') ?>
<script>
$(document).ready(function() {
    
    // Handler KHUSUS untuk Tombol Edit
    $(document).on('click', '.btn-edit', function() {
        var button = $(this); 
        var modal = $('#modal-edit');
        
        // Mengisi HIDDEN INPUT (PENTING untuk Controller)
        modal.find('#guru_id_edit').val(button.data('id')); 
        modal.find('#user_id_edit').val(button.data('user-id')); // Mengisi user_id

        // Mengisi data akun user
        modal.find('#email_edit').val(button.data('email'));
        modal.find('#password_edit').val(''); // Selalu kosongkan password saat modal edit dibuka

        // Mengisi data kepegawaian
        modal.find('#nip_edit').val(button.data('nip'));
        modal.find('#nama_edit').val(button.data('nama'));
        modal.find('#bidang_studi_edit').val(button.data('bidang'));
        modal.find('#status_edit').val(button.data('status'));
    });

    // Handler untuk Tombol Tambah (memastikan form di modal Tambah bersih)
    $(document).on('click', '[data-target="#modal-add"]', function() {
        $('#modal-add form')[0].reset();
    });
    
    // Setup Modal Hapus
    $('.btn-delete').on('click', function() {
        var id = $(this).data('id');
        var form = $('#form-delete');
        // Set action form untuk delete
        form.attr('action', '<?= base_url('siaponline/guru/delete'); ?>/' + id);
    });
});
</script>
<?php $this->endSection() ?>