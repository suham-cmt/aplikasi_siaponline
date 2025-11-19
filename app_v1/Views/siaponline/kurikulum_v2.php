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
                <h3 class="card-title"><i class="fas fa-book-open"></i> Daftar Mata Pelajaran</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-add">
                        <i class="fas fa-plus"></i> Tambah Mapel Baru
                    </button>
                </div>
            </div>
            <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th style="width: 5%">ID</th>
                            <th>Nama Mapel</th>
                            <th>Alias</th>
                            <th>Tingkat</th>
                            <th>Jam/Minggu</th>
                            <th>Status</th>
                            <th style="width: 15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($mapels)): ?>
                            <?php foreach ($mapels as $mapel): ?>
                                <tr>
                                    <td><?= esc($mapel['id']); ?></td>
                                    <td><?= esc($mapel['mapel_nama']); ?></td>
                                    <td><?= esc($mapel['mapel_alias']); ?></td>
                                    <td>Kelas <?= esc($mapel['mapel_tingkat']); ?></td>
                                    <td><?= esc($mapel['mapel_jam']); ?> JP</td>
                                    <td>
                                        <?php $status_text = ($mapel['status_mapel'] == 1) ? 'Aktif' : 'Nonaktif'; ?>
                                        <?php $badge_class = ($mapel['status_mapel'] == 1) ? 'bg-success' : 'bg-danger'; ?>
                                        <span class="badge <?= $badge_class; ?>"><?= $status_text; ?></span>
                                    </td>
                                    <td>
                                        <button class="btn btn-info btn-sm btn-edit" 
                                            data-id="<?= esc($mapel['id']); ?>"
                                            data-nama="<?= esc($mapel['mapel_nama']); ?>"
                                            data-alias="<?= esc($mapel['mapel_alias']); ?>"
                                            data-tingkat="<?= esc($mapel['mapel_tingkat']); ?>"
                                            data-jam="<?= esc($mapel['mapel_jam']); ?>"
                                            data-status="<?= esc($mapel['status_mapel']); ?>"
                                            data-toggle="modal" data-target="#modal-edit">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <button class="btn btn-danger btn-sm btn-delete" data-id="<?= esc($mapel['id']); ?>" data-toggle="modal" data-target="#modal-delete">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center">Belum ada Mata Pelajaran yang terdaftar.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ============================================= -->
<!-- MODAL KHUSUS TAMBAH MAPEL (#modal-add)        -->
<!-- ============================================= -->
<div class="modal fade" id="modal-add">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h4 class="modal-title">Tambah Mata Pelajaran Baru</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('siaponline/kurikulum/save'); ?>" method="post">
                <div class="modal-body">
                    <input type="hidden" name="id" value="">
                    
                    <div class="form-group">
                        <label for="mapel_nama_add">Nama Mata Pelajaran</label>
                        <input type="text" name="mapel_nama" class="form-control" id="mapel_nama_add" placeholder="Contoh: Matematika Wajib" required>
                    </div>
                    <div class="form-group">
                        <label for="mapel_alias_add">Alias/Singkatan</label>
                        <input type="text" name="mapel_alias" class="form-control" id="mapel_alias_add" placeholder="Contoh: MWJ" required>
                        <small class="text-muted">Maksimal 5 karakter.</small>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-6">
                            <label for="mapel_tingkat_add">Tingkat Kelas</label>
                            <select name="mapel_tingkat" class="form-control" id="mapel_tingkat_add" required>
                                <option value="">Pilih Tingkat</option>
                                <option value="10">Kelas 10</option>
                                <option value="11">Kelas 11</option>
                                <option value="12">Kelas 12</option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label for="mapel_jam_add">Jam Pelajaran (JP/Minggu)</label>
                            <input type="number" name="mapel_jam" class="form-control" id="mapel_jam_add" min="1" max="10" placeholder="Contoh: 4" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="status_mapel_add">Status Mapel</label>
                        <select name="status_mapel" class="form-control" id="status_mapel_add" required>
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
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
<!-- MODAL KHUSUS EDIT MAPEL (#modal-edit)         -->
<!-- ============================================= -->
<div class="modal fade" id="modal-edit">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h4 class="modal-title">Edit Mata Pelajaran</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('siaponline/kurikulum/save'); ?>" method="post">
                <div class="modal-body">
                    <input type="hidden" name="id" id="mapel_id_edit"> 
                    
                    <div class="form-group">
                        <label for="mapel_nama_edit">Nama Mata Pelajaran</label>
                        <input type="text" name="mapel_nama" class="form-control" id="mapel_nama_edit" required>
                    </div>
                    <div class="form-group">
                        <label for="mapel_alias_edit">Alias/Singkatan</label>
                        <input type="text" name="mapel_alias" class="form-control" id="mapel_alias_edit" required>
                        <small class="text-muted">Maksimal 5 karakter.</small>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-6">
                            <label for="mapel_tingkat_edit">Tingkat Kelas</label>
                            <select name="mapel_tingkat" class="form-control" id="mapel_tingkat_edit" required>
                                <option value="10">Kelas 10</option>
                                <option value="11">Kelas 11</option>
                                <option value="12">Kelas 12</option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label for="mapel_jam_edit">Jam Pelajaran (JP/Minggu)</label>
                            <input type="number" name="mapel_jam" class="form-control" id="mapel_jam_edit" min="1" max="10" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="status_mapel_edit">Status Mapel</label>
                        <select name="status_mapel" class="form-control" id="status_mapel_edit" required>
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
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

<!-- Modal Hapus Mapel -->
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
                    <p>Apakah Anda yakin ingin menghapus Mata Pelajaran ini secara permanen?</p>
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
        modal.find('#mapel_id_edit').val(button.data('id')); 
        
        // Mengisi data form
        modal.find('#mapel_nama_edit').val(button.data('nama'));
        modal.find('#mapel_alias_edit').val(button.data('alias'));
        modal.find('#mapel_tingkat_edit').val(button.data('tingkat'));
        modal.find('#mapel_jam_edit').val(button.data('jam'));
        modal.find('#status_mapel_edit').val(button.data('status'));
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
        form.attr('action', '<?= base_url('siaponline/kurikulum/delete'); ?>/' + id);
    });
});
</script>
<?php $this->endSection(); ?>