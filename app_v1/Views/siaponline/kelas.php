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
                <h3 class="card-title"><i class="fas fa-school"></i> Daftar Kelas dan Rombongan Belajar</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-add">
                        <i class="fas fa-plus"></i> Tambah Kelas Baru
                    </button>
                </div>
            </div>
            <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th style="width: 5%">ID</th>
                            <th>Nama Kelas</th>
                            <th>Tingkat</th>
                            <th>Wali Kelas</th>
                            <th>Status</th>
                            <th style="width: 15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($kelas)): ?>
                            <?php foreach ($kelas as $row): ?>
                                <tr>
                                    <td><?= esc($row['id']); ?></td>
                                    <td><?= esc($row['nama_kelas']); ?></td>
                                    <td>Kelas <?= esc($row['tingkat']); ?> (<?= esc($row['jurusan']); ?>)</td>
                                    <td><?= esc($row['nama_wali'] ?: '— (Belum Ditetapkan)'); ?></td>
                                    <td>
                                        <?php $badge_class = ($row['status'] == 'Aktif') ? 'bg-success' : 'bg-secondary'; ?>
                                        <span class="badge <?= $badge_class; ?>"><?= esc($row['status']); ?></span>
                                    </td>
                                    <td>
                                        <button class="btn btn-info btn-sm btn-edit" 
                                            data-id="<?= esc($row['id']); ?>"
                                            data-nama="<?= esc($row['nama_kelas']); ?>"
                                            data-tingkat="<?= esc($row['tingkat']); ?>"
                                            data-jurusan="<?= esc($row['jurusan']); ?>"
                                            data-wali="<?= esc($row['wali_kelas_id']); ?>"
                                            data-status="<?= esc($row['status']); ?>"
                                            data-toggle="modal" data-target="#modal-edit">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <button class="btn btn-danger btn-sm btn-delete" data-id="<?= esc($row['id']); ?>" data-toggle="modal" data-target="#modal-delete">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">Belum ada data Kelas yang terdaftar.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ============================================= -->
<!-- MODAL KHUSUS TAMBAH KELAS (#modal-add)        -->
<!-- ============================================= -->
<div class="modal fade" id="modal-add">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h4 class="modal-title">Tambah Kelas Baru</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('siaponline/kelas/save'); ?>" method="post">
                <div class="modal-body">
                    <input type="hidden" name="id" value="">
                    
                    <div class="form-group">
                        <label for="nama_kelas_add">Nama Kelas</label>
                        <input type="text" name="nama_kelas" class="form-control" id="nama_kelas_add" placeholder="Contoh: XI MIPA 1" required>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-6">
                            <label for="tingkat_add">Tingkat Kelas</label>
                            <select name="tingkat" class="form-control" id="tingkat_add" required>
                                <option value="">Pilih Tingkat</option>
                                <option value="10">Kelas 10</option>
                                <option value="11">Kelas 11</option>
                                <option value="12">Kelas 12</option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label for="jurusan_add">Jurusan</label>
                            <select name="jurusan" class="form-control" id="jurusan_add" required>
                                <option value="Umum">Umum</option>
                                <option value="MIPA">MIPA</option>
                                <option value="IPS">IPS</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="wali_kelas_id_add">Wali Kelas</label>
                        <select name="wali_kelas_id" class="form-control" id="wali_kelas_id_add" required>
                            <option value="">Pilih Wali Kelas</option>
                            <?php foreach ($guru_list as $guru): ?>
                                <option value="<?= esc($guru['id']); ?>"><?= esc($guru['nama']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="status_add">Status Kelas</label>
                        <select name="status" class="form-control" id="status_add" required>
                            <option value="Aktif">Aktif</option>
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
<!-- MODAL KHUSUS EDIT KELAS (#modal-edit)         -->
<!-- ============================================= -->
<div class="modal fade" id="modal-edit">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h4 class="modal-title">Edit Data Kelas</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('siaponline/kelas/save'); ?>" method="post">
                <div class="modal-body">
                    <input type="hidden" name="id" id="kelas_id_edit"> 
                    
                    <div class="form-group">
                        <label for="nama_kelas_edit">Nama Kelas</label>
                        <input type="text" name="nama_kelas" class="form-control" id="nama_kelas_edit" required>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-6">
                            <label for="tingkat_edit">Tingkat Kelas</label>
                            <select name="tingkat" class="form-control" id="tingkat_edit" required>
                                <option value="10">Kelas 10</option>
                                <option value="11">Kelas 11</option>
                                <option value="12">Kelas 12</option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label for="jurusan_edit">Jurusan</label>
                            <select name="jurusan" class="form-control" id="jurusan_edit" required>
                                <option value="Umum">Umum</option>
                                <option value="MIPA">MIPA</option>
                                <option value="IPS">IPS</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="wali_kelas_id_edit">Wali Kelas</label>
                        <select name="wali_kelas_id" class="form-control" id="wali_kelas_id_edit" required>
                            <option value="">Pilih Wali Kelas</option>
                            <?php foreach ($guru_list as $guru): ?>
                                <option value="<?= esc($guru['id']); ?>"><?= esc($guru['nama']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="status_edit">Status Kelas</label>
                        <select name="status" class="form-control" id="status_edit" required>
                            <option value="Aktif">Aktif</option>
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

<!-- Modal Hapus Kelas -->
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
                    <p>Apakah Anda yakin ingin menghapus data Kelas ini secara permanen?</p>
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
        modal.find('#kelas_id_edit').val(button.data('id')); 
        
        // Mengisi data form
        modal.find('#nama_kelas_edit').val(button.data('nama'));
        modal.find('#tingkat_edit').val(button.data('tingkat'));
        modal.find('#jurusan_edit').val(button.data('jurusan'));
        modal.find('#wali_kelas_id_edit').val(button.data('wali'));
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
        form.attr('action', '<?= base_url('siaponline/kelas/delete'); ?>/' + id);
    });
});
</script>
<?php $this->endSection(); ?>