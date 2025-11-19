<?php $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>
<div class="row">
    <div class="col-12">
        <!-- FIX: Menggunakan jalur flash message yang disederhanakan -->
        <?= view('layout/partials/flash_messages') ?>

        <div class="card card-primary card-outline">
            <div class="card-header p-2">
                <ul class="nav nav-pills">
                    <li class="nav-item">
                        <a class="nav-link <?= ($active_tab == 'crud' ? 'active' : ''); ?>" 
                           href="<?= base_url('siaponline/jadwal'); ?>">
                            <i class="fas fa-edit"></i> CRUD Jadwal
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($active_tab == 'perkelas' ? 'active' : ''); ?>" 
                           href="<?= base_url('siaponline/jadwal/perkelas'); ?>">
                            <i class="fas fa-school"></i> Jadwal Per Kelas
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($active_tab == 'perguru' ? 'active' : ''); ?>" 
                           href="<?= base_url('siaponline/jadwal/perguru'); ?>">
                            <i class="fas fa-chalkboard-teacher"></i> Jadwal Per Guru
                        </a>
                    </li>
                </ul>
            </div><!-- /.card-header -->
            <div class="card-body">
                <div class="tab-content">
                    
                    <!-- TAB: CRUD JADWAL -->
                    <?php if ($active_tab == 'crud'): ?>
                        <div class="active tab-pane">
                            <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#addEditModal">
                                <i class="fas fa-plus"></i> Tambah Jadwal Baru
                            </button>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr class="bg-info text-white">
                                            <th>#</th>
                                            <th>Hari</th>
                                            <th>Waktu</th>
                                            <th>Kelas</th>
                                            <th>Mata Pelajaran</th>
                                            <th>Guru Pengajar</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Defensive Check: Mencegah Undefined variable $jadwal -->
                                        <?php if (isset($jadwal) && (is_array($jadwal) || is_object($jadwal)) && !empty($jadwal)): ?>
                                            <?php $i = 1; ?>
                                            <?php foreach ($jadwal as $j) : ?>
                                            <tr>
                                                <td><?= $i++; ?></td>
                                                <td><?= $j['hari']; ?></td>
                                                <td><?= substr($j['jam_mulai'], 0, 5); ?> - <?= substr($j['jam_selesai'], 0, 5); ?></td>
                                                <td><?= $j['nama_kelas']; ?></td>
                                                <td><?= $j['mapel_alias'] ?? 'N/A'; ?> - <?= $j['mapel_nama']; ?></td>
                                                <td><?= $j['nama_guru']; ?></td>
                                                <td class="text-center">
                                                    <button class="btn btn-warning btn-sm edit-btn" 
                                                        data-toggle="modal" 
                                                        data-target="#addEditModal" 
                                                        data-id="<?= $j['id']; ?>"
                                                        data-kelas_id="<?= $j['kelas_id']; ?>"
                                                        data-mapel_id="<?= $j['mapel_id']; ?>"
                                                        data-guru_id="<?= $j['guru_id']; ?>"
                                                        data-hari="<?= $j['hari']; ?>"
                                                        data-jam_mulai="<?= substr($j['jam_mulai'], 0, 5); ?>"
                                                        data-jam_selesai="<?= substr($j['jam_selesai'], 0, 5); ?>">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button class="btn btn-danger btn-sm" onclick="confirmDelete(<?= $j['id']; ?>)">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                    <form id="delete-form-<?= $j['id']; ?>" action="<?= base_url('siaponline/jadwal/delete/' . $j['id']); ?>" method="post" style="display:none;">
                                                        <?= csrf_field() ?>
                                                    </form>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="7" class="text-center">Belum ada data Jadwal yang terdaftar.</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- TAB: JADWAL PER KELAS -->
                    <?php if ($active_tab == 'perkelas'): ?>
                        <div class="active tab-pane">
                            <h5 class="text-primary mb-4"><i class="fas fa-clipboard-list"></i> Laporan Jadwal Berdasarkan Kelas</h5>
                            
                            <?php if (empty($grouped_jadwal)): ?>
                                <div class="alert alert-info text-center">Data jadwal belum tersedia. Silakan input jadwal terlebih dahulu di tab CRUD Jadwal.</div>
                            <?php else: ?>
                                <?php foreach ($grouped_jadwal as $kelas_nama => $data_kelas): ?>
                                    <div class="card card-default card-outline">
                                        <div class="card-header bg-gray-light">
                                            <h4 class="card-title">Kelas: <span class="text-primary font-weight-bold"><?= esc($data_kelas['nama_kelas']); ?></span> (Tingkat <?= esc($data_kelas['tingkat']); ?>)</h4>
                                        </div>
                                        <div class="card-body p-0">
                                            <table class="table table-bordered table-sm">
                                                <thead class="bg-light">
                                                    <tr>
                                                        <th style="width: 15%">Hari</th>
                                                        <th>Waktu</th>
                                                        <th>Mata Pelajaran</th>
                                                        <th>Guru Pengajar</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($hari_list as $hari): ?>
                                                        <?php if (isset($data_kelas['jadwal_hari'][$hari])): ?>
                                                            <?php 
                                                                $rowspan = count($data_kelas['jadwal_hari'][$hari]);
                                                                $first_row = true;
                                                            ?>
                                                            <?php foreach ($data_kelas['jadwal_hari'][$hari] as $jadwal_item): ?>
                                                                <tr>
                                                                    <?php if ($first_row): ?>
                                                                        <td rowspan="<?= $rowspan; ?>" class="align-middle font-weight-bold"><?= $hari; ?></td>
                                                                        <?php $first_row = false; ?>
                                                                    <?php endif; ?>
                                                                    <td><?= substr($jadwal_item['jam_mulai'], 0, 5); ?> - <?= substr($jadwal_item['jam_selesai'], 0, 5); ?></td>
                                                                    <td><?= $jadwal_item['mapel_alias'] ?? 'N/A'; ?> - <?= $jadwal_item['mapel_nama']; ?></td>
                                                                    <td><?= $jadwal_item['nama_guru']; ?></td>
                                                                </tr>
                                                            <?php endforeach; ?>
                                                        <?php else: ?>
                                                             <tr>
                                                                <td class="font-weight-bold"><?= $hari; ?></td>
                                                                <td colspan="3" class="text-muted text-center">— Tidak ada jadwal —</td>
                                                            </tr>
                                                        <?php endif; ?>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>

                        </div>
                    <?php endif; ?>

                    <!-- TAB: JADWAL PER GURU -->
                    <?php if ($active_tab == 'perguru'): ?>
                        <div class="active tab-pane">
                            <h5 class="text-success mb-4"><i class="fas fa-users"></i> Laporan Jadwal Berdasarkan Guru</h5>
                            
                            <?php if (empty($grouped_jadwal)): ?>
                                <div class="alert alert-info text-center">Data jadwal belum tersedia. Silakan input jadwal terlebih dahulu di tab CRUD Jadwal.</div>
                            <?php else: ?>
                                <?php foreach ($grouped_jadwal as $guru_nama => $data_guru): ?>
                                    <div class="card card-default card-outline">
                                        <div class="card-header bg-gray-light">
                                            <h4 class="card-title">Guru: <span class="text-success font-weight-bold"><?= esc($data_guru['nama_guru']); ?></span></h4>
                                        </div>
                                        <div class="card-body p-0">
                                            <table class="table table-bordered table-sm">
                                                <thead class="bg-light">
                                                    <tr>
                                                        <th style="width: 15%">Hari</th>
                                                        <th>Waktu</th>
                                                        <th>Kelas</th>
                                                        <th>Mata Pelajaran</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($hari_list as $hari): ?>
                                                        <?php if (isset($data_guru['jadwal_hari'][$hari])): ?>
                                                            <?php 
                                                                $rowspan = count($data_guru['jadwal_hari'][$hari]);
                                                                $first_row = true;
                                                            ?>
                                                            <?php foreach ($data_guru['jadwal_hari'][$hari] as $jadwal_item): ?>
                                                                <tr>
                                                                    <?php if ($first_row): ?>
                                                                        <td rowspan="<?= $rowspan; ?>" class="align-middle font-weight-bold"><?= $hari; ?></td>
                                                                        <?php $first_row = false; ?>
                                                                    <?php endif; ?>
                                                                    <td><?= substr($jadwal_item['jam_mulai'], 0, 5); ?> - <?= substr($jadwal_item['jam_selesai'], 0, 5); ?></td>
                                                                    <td><?= $jadwal_item['nama_kelas']; ?></td>
                                                                    <td><?= $jadwal_item['mapel_alias'] ?? 'N/A'; ?> - <?= $jadwal_item['mapel_nama']; ?></td>
                                                                </tr>
                                                            <?php endforeach; ?>
                                                        <?php else: ?>
                                                             <tr>
                                                                <td class="font-weight-bold"><?= $hari; ?></td>
                                                                <td colspan="3" class="text-muted text-center">— Tidak ada jadwal —</td>
                                                            </tr>
                                                        <?php endif; ?>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>

                        </div>
                    <?php endif; ?>
                </div>
            </div><!-- /.card-body -->
        </div>
		
		
		
		<!-- /.card -->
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