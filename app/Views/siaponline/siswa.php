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
                <h3 class="card-title"><i class="fas fa-users"></i> Daftar Siswa Aktif</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-add">
                        <i class="fas fa-user-plus"></i> Tambah Siswa Baru
                    </button>
                </div>
            </div>
            <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th style="width: 5%">ID</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Status</th>
                            <th>Email Akun</th>
                            <th style="width: 15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($students)): ?>
                            <?php foreach ($students as $student): ?>
                                <tr>
                                    <td><?= $student['id']; ?></td>
                                    <td><?= $student['nis']; ?></td>
                                    <td><?= $student['nama']; ?></td>
                                    <td><?= $student['kelas']; ?></td>
                                    <td>
                                        <?php $badge_class = ($student['status'] == 'Aktif') ? 'bg-success' : 'bg-danger'; ?>
                                        <span class="badge <?= $badge_class; ?>"><?= $student['status']; ?></span>
                                    </td>
                                    <td><?= $student['email'] ?: '— (Belum memiliki akun login)'; ?></td>
                                    <td>
                                        <button class="btn btn-info btn-sm btn-edit" 
                                            data-id="<?= $student['id']; ?>"
                                            data-user-id="<?= $student['user_id'] ?? ''; ?>"
                                            data-email="<?= $student['email'] ?? ''; ?>"
                                            data-nis="<?= $student['nis']; ?>"
                                            data-nama="<?= $student['nama']; ?>"
                                            data-kelas="<?= $student['kelas']; ?>"
                                            data-status="<?= $student['status']; ?>"
                                            data-toggle="modal" data-target="#modal-edit">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <button class="btn btn-danger btn-sm btn-delete" data-id="<?= $student['id']; ?>" data-toggle="modal" data-target="#modal-delete">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center">Belum ada data Siswa yang terdaftar.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ============================================= -->
<!-- MODAL KHUSUS TAMBAH SISWA (#modal-add)        -->
<!-- ============================================= -->
<div class="modal fade" id="modal-add">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h4 class="modal-title">Tambah Siswa Baru</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('siaponline/siswa/save'); ?>" method="post">
                <div class="modal-body">
                    <input type="hidden" name="id" value="">
                    
                    <h5 class="mt-3 mb-2 text-primary"><i class="fas fa-user-circle"></i> Data Akun Login (Portal Ortu/Siswa)</h5>
                    <p class="text-muted small">Akun akan dibuat dengan Level Akses 'Portal Ortu'.</p>

                    <div class="form-group">
                        <label for="email_add">Email (Akun Login)</label>
                        <input type="email" name="email" class="form-control" id="email_add" placeholder="Email unik untuk login" required>
                    </div>
                    <div class="form-group">
                        <label for="password_add">Password Awal</label>
                        <input type="password" name="password" class="form-control" id="password_add" placeholder="Password untuk akun login" required>
                    </div>
                    
                    <h5 class="mt-4 mb-2 text-primary"><i class="fas fa-info-circle"></i> Data Siswa</h5>

                    <div class="form-group">
                        <label for="nis_add">NIS (Nomor Induk Siswa)</label>
                        <input type="text" name="nis" class="form-control" id="nis_add" placeholder="Nomor Induk Siswa" required>
                    </div>
                    <div class="form-group">
                        <label for="nama_add">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" id="nama_add" placeholder="Nama Siswa" required>
                    </div>
                    <div class="form-group">
                        <label for="kelas_add">Kelas</label>
                        <input type="text" name="kelas" class="form-control" id="kelas_add" placeholder="Contoh: X MIPA 1" required>
                    </div>
                    <div class="form-group">
                        <label for="status_add">Status</label>
                        <select name="status" class="form-control" id="status_add" required>
                            <option value="Aktif">Aktif</option>
                            <option value="Lulus">Lulus</option>
                            <option value="Pindah">Pindah</option>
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
<!-- MODAL KHUSUS EDIT SISWA (#modal-edit)         -->
<!-- ============================================= -->
<div class="modal fade" id="modal-edit">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h4 class="modal-title">Edit Data Siswa dan Akun Login</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('siaponline/siswa/save'); ?>" method="post">
                <div class="modal-body">
                    <!-- ID SISWA (Hidden Input) -->
                    <input type="hidden" name="id" id="siswa_id_edit"> 
                    <input type="hidden" name="user_id" id="user_id_edit"> 
                    
                    <h5 class="mt-3 mb-2 text-primary"><i class="fas fa-user-circle"></i> Data Akun Login (Portal Ortu/Siswa)</h5>

                    <div class="form-group">
                        <label for="email_edit">Email (Akun Login)</label>
                        <input type="email" name="email" class="form-control" id="email_edit" placeholder="Email unik untuk login" required>
                        <small class="text-muted">Email ini akan digunakan untuk login (Level: Portal Ortu).</small>
                    </div>
                    <div class="form-group">
                        <label for="password_edit">Password</label>
                        <input type="password" name="password" class="form-control" id="password_edit" placeholder="Isi hanya jika ingin mengubah password">
                        <small class="text-muted">Kosongkan jika tidak ingin mengubah password saat Edit.</small>
                    </div>
                    
                    <h5 class="mt-4 mb-2 text-primary"><i class="fas fa-info-circle"></i> Data Siswa</h5>

                    <div class="form-group">
                        <label for="nis_edit">NIS (Nomor Induk Siswa)</label>
                        <input type="text" name="nis" class="form-control" id="nis_edit" placeholder="Nomor Induk Siswa" required>
                    </div>
                    <div class="form-group">
                        <label for="nama_edit">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" id="nama_edit" placeholder="Nama Siswa" required>
                    </div>
                    <div class="form-group">
                        <label for="kelas_edit">Kelas</label>
                        <input type="text" name="kelas" class="form-control" id="kelas_edit" placeholder="Contoh: X MIPA 1" required>
                    </div>
                    <div class="form-group">
                        <label for="status_edit">Status</label>
                        <select name="status" class="form-control" id="status_edit" required>
                            <option value="Aktif">Aktif</option>
                            <option value="Lulus">Lulus</option>
                            <option value="Pindah">Pindah</option>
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


<!-- Modal Hapus Siswa -->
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
                    <p>Apakah Anda yakin ingin menghapus data Siswa ini secara permanen?</p>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Ya, Hapus!</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $this->endSection(); ?>

<?php $this->section('js'); ?>
<script>
$(document).ready(function() {
    
    // Handler KHUSUS untuk Tombol Edit
    $(document).on('click', '.btn-edit', function() {
        var button = $(this); 
        var modal = $('#modal-edit');
        
        // Mengisi HIDDEN INPUT (PENTING untuk Controller)
        modal.find('#siswa_id_edit').val(button.data('id')); 
        modal.find('#user_id_edit').val(button.data('user-id'));
        
        // Mengisi data akun user
        modal.find('#email_edit').val(button.data('email'));
        modal.find('#password_edit').val(''); // Selalu kosongkan password saat modal edit dibuka

        // Mengisi data siswa
        modal.find('#nis_edit').val(button.data('nis'));
        modal.find('#nama_edit').val(button.data('nama'));
        modal.find('#kelas_edit').val(button.data('kelas'));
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
        form.attr('action', '<?= base_url('siaponline/siswa/delete'); ?>/' + id);
    });
});
</script>
<?php $this->endSection(); ?>