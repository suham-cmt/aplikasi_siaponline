<?php $this->extend('layout/main'); ?>

<?php $this->section('content'); ?>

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
                <h3 class="card-title"><i class="fas fa-users-cog"></i> Daftar Pengguna Sistem</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-add">
                        <i class="fas fa-plus"></i> Tambah Pengguna
                    </button>
                </div>
            </div>
            <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th style="width: 5%">ID</th>
                            <th>Email</th>
                            <th>Level Akses</th>
                            <th>Status</th>
                            <th style="width: 15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($system_users)): ?>
                            <?php foreach ($system_users as $user): ?>
                                <tr>
                                    <td><?= $user['id']; ?></td>
                                    <td><?= $user['email']; ?></td>
                                    <td>
                                        <?php 
                                            $level = $user['level'];
                                            $badge_class = 'bg-secondary';
                                            if ($level == 'Admin') $badge_class = 'bg-danger';
                                            if ($level == 'Guru') $badge_class = 'bg-primary';
                                            if ($level == 'Keuangan') $badge_class = 'bg-warning';
                                            if ($level == 'Kepsek') $badge_class = 'bg-info';
                                            echo "<span class='badge {$badge_class}'>{$level}</span>";
                                        ?>
                                    </td>
                                    <td>
                                        <?php $status_class = ($user['status'] == 'Aktif') ? 'bg-success' : 'bg-secondary'; ?>
                                        <span class="badge <?= $status_class; ?>"><?= $user['status']; ?></span>
                                    </td>
                                    <td>
                                        <button class="btn btn-info btn-sm btn-edit" 
                                            data-id="<?= $user['id']; ?>"
                                            data-email="<?= $user['email']; ?>"
                                            data-level="<?= $user['level']; ?>"
                                            data-status="<?= $user['status']; ?>"
                                            data-toggle="modal" data-target="#modal-edit">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <button class="btn btn-danger btn-sm btn-delete" data-id="<?= $user['id']; ?>" data-toggle="modal" data-target="#modal-delete">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center">Belum ada data Pengguna Sistem yang terdaftar.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ============================================= -->
<!-- MODAL KHUSUS TAMBAH PENGGUNA (#modal-add)     -->
<!-- ============================================= -->
<div class="modal fade" id="modal-add">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h4 class="modal-title">Tambah Pengguna Baru</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('siaponline/users/save'); ?>" method="post">
                <div class="modal-body">
                    <input type="hidden" name="id" value=""> 
                    
                    <div class="form-group">
                        <label for="email_add">Email (Username Login)</label>
                        <input type="email" name="email" class="form-control" id="email_add" placeholder="contoh: user@cmtc.id" required>
                    </div>
                    <div class="form-group">
                        <label for="password_add">Password</label>
                        <input type="password" name="password" class="form-control" id="password_add" placeholder="Masukkan Password Awal" required>
                    </div>
                    <div class="form-group">
                        <label for="level_add">Level Akses</label>
                        <select name="level" class="form-control" id="level_add" required>
                            <option value="Admin">Admin</option>
                            <option value="Guru">Guru</option>
                            <option value="Keuangan">Keuangan</option>
                            <option value="Kepsek">Kepala Sekolah</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="status_add">Status</label>
                        <select name="status" class="form-control" id="status_add" required>
                            <option value="Aktif">Aktif</option>
                            <option value="Tidak Aktif">Tidak Aktif</option>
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
<!-- MODAL KHUSUS EDIT PENGGUNA (#modal-edit)      -->
<!-- ============================================= -->
<div class="modal fade" id="modal-edit">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h4 class="modal-title" id="modal-title">Edit Data Pengguna</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('siaponline/users/save'); ?>" method="post">
                <div class="modal-body">
                    <input type="hidden" name="id" id="user_id_edit"> 
                    
                    <div class="form-group">
                        <label for="display_id_edit">ID User</label>
                        <input type="text" class="form-control" id="display_id_edit" disabled>
                    </div>
                    <div class="form-group">
                        <label for="email_edit">Email (Username Login)</label>
                        <input type="email" name="email" class="form-control" id="email_edit" required>
                    </div>
                    <div class="form-group">
                        <label for="password_edit">Password</label>
                        <input type="password" name="password" class="form-control" id="password_edit" placeholder="Isi hanya jika ingin mengubah password">
                        <small class="text-muted">Kosongkan jika tidak ingin mengubah password saat Edit.</small>
                    </div>
                    <div class="form-group">
                        <label for="level_edit">Level Akses</label>
                        <select name="level" class="form-control" id="level_edit" required>
                            <option value="Admin">Admin</option>
                            <option value="Guru">Guru</option>
                            <option value="Keuangan">Keuangan</option>
                            <option value="Kepsek">Kepala Sekolah</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="status_edit">Status</label>
                        <select name="status" class="form-control" id="status_edit" required>
                            <option value="Aktif">Aktif</option>
                            <option value="Tidak Aktif">Tidak Aktif</option>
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

<!-- Modal Hapus Pengguna -->
<div class="modal fade" id="modal-delete">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h4 class="modal-title">Konfirmasi Hapus</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="" method="post" id="form-delete-user">
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus data Pengguna ini secara permanen?</p>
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
    
    // 1. Handler KHUSUS untuk Tombol Edit menggunakan Event Delegation
    $(document).on('click', '.btn-edit', function() {
        var button = $(this); 
        var userId = button.data('id');
        var modal = $('#modal-edit');

        // Mengisi HIDDEN INPUT (PENTING untuk Controller)
        modal.find('#user_id_edit').val(userId); 
        
        // Mengisi field DISPLAY ID
        modal.find('#display_id_edit').val(userId); 

        // Mengisi data lain
        modal.find('#email_edit').val(button.data('email'));
        modal.find('#level_edit').val(button.data('level'));
        modal.find('#status_edit').val(button.data('status'));
        
        // Reset/Kosongkan password field setiap kali modal dibuka
        modal.find('#password_edit').val(''); 
    });
    
    // 2. Handler untuk MODAL HAPUS
    $('.btn-delete').on('click', function() {
        var id = $(this).data('id');
        var form = $('#form-delete-user');
        // Set action form untuk delete
        form.attr('action', '<?= base_url('siaponline/users/delete'); ?>/' + id);
    });
});
</script>
<?php $this->endSection(); ?>