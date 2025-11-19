<?= $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <?= view('layout/partials/flash_messages') ?>


                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah/Edit (Hanya muncul di tab CRUD) -->
<?php if ($active_tab == 'crud'): ?>
    <div class="modal fade" id="addEditModal" tabindex="-1" role="dialog" aria-labelledby="addEditModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-primary" id="addEditModalLabel">Tambah Jadwal Baru</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="<?= base_url('siaponline/jadwal/save'); ?>" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" id="jadwal_id">
                    <div class="modal-body">
                        
                        <div class="form-group">
                            <label for="kelas_id">Kelas/Rombel</label>
                            <select class="form-control" id="kelas_id" name="kelas_id" required>
                                <option value="">-- Pilih Kelas --</option>
                                <!-- FIX PENTING: Pengecekan defensif -->
                                <?php if (is_array($kelas) || is_object($kelas)): ?>
                                    <?php foreach ($kelas as $k) : ?>
                                        <option value="<?= $k['id']; ?>"><?= $k['nama_kelas']; ?> (Tingkat <?= $k['tingkat']; ?>)</option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="mapel_id">Mata Pelajaran</label>
                            <select class="form-control" id="mapel_id" name="mapel_id" required>
                                <option value="">-- Pilih Mata Pelajaran --</option>
                                <!-- FIX PENTING: Pengecekan defensif -->
                                <?php if (is_array($mapel) || is_object($mapel)): ?>
                                    <?php foreach ($mapel as $m) : ?>
                                        <option value="<?= $m['id']; ?>"><?= $m['mapel_alias']; ?> - <?= $m['mapel_nama']; ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="guru_id">Guru Pengajar</label>
                            <select class="form-control" id="guru_id" name="guru_id" required>
                                <option value="">-- Pilih Guru --</option>
                                <!-- FIX PENTING: Pengecekan defensif -->
                                <?php if (is_array($guru) || is_object($guru)): ?>
                                    <?php foreach ($guru as $g) : ?>
                                        <option value="<?= $g['id']; ?>"><?= $g['nama']; ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="hari">Hari</label>
                            <select class="form-control" id="hari" name="hari" required>
                                <option value="">-- Pilih Hari --</option>
                                <!-- FIX PENTING: Pengecekan defensif (Baris 274 yang Error) -->
                                <?php if (is_array($hari) || is_object($hari)): ?>
                                    <?php foreach ($hari as $h) : ?>
                                        <option value="<?= $h; ?>"><?= $h; ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="jam_mulai">Jam Mulai</label>
                                <input type="time" class="form-control" id="jam_mulai" name="jam_mulai" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="jam_selesai">Jam Selesai</label>
                                <input type="time" class="form-control" id="jam_selesai" name="jam_selesai" required>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary">Simpan Jadwal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php $this->section('js'); ?>
<script>
    // FUNGSI JAVASCRIPT UNTUK CRUD
    
    // 1. Logika Tambah/Edit Modal (Hanya jika modal ada)
    if ($('#addEditModal').length) {
        $('#addEditModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var modal = $(this);
            
            // Cek apakah tombol "Tambah" atau "Edit" yang ditekan
            if (button.hasClass('edit-btn')) {
                // Mode EDIT
                var id = button.data('id');
                var kelas_id = button.data('kelas_id');
                var mapel_id = button.data('mapel_id');
                var guru_id = button.data('guru_id');
                var hari = button.data('hari');
                var jam_mulai = button.data('jam_mulai');
                var jam_selesai = button.data('jam_selesai');

                modal.find('.modal-title').text('Edit Data Jadwal');
                modal.find('#jadwal_id').val(id);
                modal.find('#kelas_id').val(kelas_id);
                modal.find('#mapel_id').val(mapel_id);
                modal.find('#guru_id').val(guru_id);
                modal.find('#hari').val(hari);
                modal.find('#jam_mulai').val(jam_mulai);
                modal.find('#jam_selesai').val(jam_selesai);
            } else {
                // Mode TAMBAH
                modal.find('.modal-title').text('Tambah Jadwal Baru');
                modal.find('form')[0].reset(); // Reset form
                modal.find('#jadwal_id').val('');
            }
        });
    }

    // 2. Logika Konfirmasi Hapus (Menggantikan window.confirm())
    function confirmDelete(id) {
        if (confirm("Apakah Anda yakin ingin menghapus Jadwal ini?")) {
            document.getElementById('delete-form-' + id).submit();
        }
    }
</script>

<?= $this->endSection(); ?>