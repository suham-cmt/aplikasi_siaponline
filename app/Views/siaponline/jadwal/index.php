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
                    <li class="nav-item">
                        <a class="nav-link <?= ($active_tab == 'harian' ? 'active' : ''); ?>" 
                           href="<?= base_url('siaponline/jadwal/harian'); ?>">
                            <i class="fas fa-calendar-day"></i> Jadwal Harian
                        </a>
                    </li>
                </ul>
            </div><!-- /.card-header -->
            <div class="card-body">
                <div class="tab-content">
                    
                    <!-- TAB: JADWAL HARIAN (MATRIKS) -->
                    <?php if ($active_tab == 'harian'): ?>
                        <div class="active tab-pane">
                            <h4 class="text-info mb-4">Jadwal Harian Matriks - Hari **<?= esc($today); ?>**</h4>
                            
                            <?php if (empty($jadwal_matriks)): ?>
                                <div class="alert alert-info text-center">Tidak ada jadwal terdaftar untuk hari **<?= esc($today); ?>**.</div>
                            <?php else: ?>
                            
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm table-striped" style="min-width: 1000px;">
                                        <thead>
                                            <tr>
                                                <th class="bg-dark" rowspan="2" style="width: 100px;">KELAS</th>
                                                <!-- Header Jam Unik -->
                                                <?php $jam_ke = 1; ?>
                                                <?php foreach ($jam_unique as $jam_mulai): ?>
                                                    <th class="text-center bg-secondary" colspan="2">JAM KE <?= $jam_ke++; ?></th>
                                                <?php endforeach; ?>
                                            </tr>
                                            <tr>
                                                <!-- Sub-Header Waktu -->
                                                <?php foreach ($jam_unique as $jam_mulai): ?>
                                                    <?php 
                                                        // Cari Jam Selesai dari jadwal pertama di jam ini
                                                        $jam_selesai = 'N/A';
                                                        foreach ($all_kelas as $k) {
                                                            if (isset($jadwal_matriks[$k['id']][$jam_mulai])) {
                                                                $jam_selesai = substr($jadwal_matriks[$k['id']][$jam_mulai]['jam_selesai'], 0, 5);
                                                                break;
                                                            }
                                                        }
                                                        $waktu = $jam_mulai . ' - ' . $jam_selesai;
                                                    ?>
                                                    <th class="text-center" colspan="2" style="font-size: 0.8rem; background-color: #f1f1f1;"><?= esc($waktu); ?></th>
                                                <?php endforeach; ?>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Baris Per Kelas -->
                                            <?php foreach ($all_kelas as $kelas_row): ?>
                                                <tr>
                                                    <td class="font-weight-bold bg-light"><?= esc($kelas_row['nama_kelas']); ?></td>
                                                    
                                                    <!-- Kolom Jadwal Per Jam -->
                                                    <?php foreach ($jam_unique as $jam_mulai): ?>
                                                        <?php if (isset($jadwal_matriks[$kelas_row['id']][$jam_mulai])): ?>
                                                            <?php $jadwal = $jadwal_matriks[$kelas_row['id']][$jam_mulai]; ?>
                                                            <!-- Kolom Mapel -->
                                                            <td class="text-center p-1" style="border-right: 1px dashed #ccc; font-weight: bold; background-color: #e6f7ff;">
                                                                <?= esc($jadwal['mapel_alias'] ?? $jadwal['mapel_nama']); ?>
                                                            </td>
                                                            <!-- Kolom Guru -->
                                                            <td class="text-center p-1" style="font-size: 0.75rem; color: #555;">
                                                                <?= esc($jadwal['nama_guru']); ?>
                                                            </td>
                                                        <?php else: ?>
                                                            <!-- Kosong -->
                                                            <td colspan="2" class="text-center p-1" style="background-color: #fafafa; border-right: 1px solid #eee;">
                                                                <small class="text-muted">Kosong</small>
                                                            </td>
                                                        <?php endif; ?>
                                                    <?php endforeach; ?>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    
                    <!-- TAB: CRUD JADWAL -->
                    <?php if ($active_tab == 'crud'): ?>
                        <div class="active tab-pane">
                            <!-- TOMBOL TAMBAH BARU (Target modal-add) -->
                            <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#modal-add">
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
 													
													<button class="btn btn-sm btn-info btn-edit"
														data-toggle="modal"
														data-target="#modal-edit"
														data-id="<?= $j['id']; ?>"
														data-kelas="<?= $j['kelas_id']; ?>"
														data-mapel="<?= $j['mapel_id']; ?>"
														data-guru="<?= $j['guru_id']; ?>"
														data-hari="<?= $j['hari']; ?>"
														data-mulai="<?= $j['jam_mulai']; ?>"
														data-selesai="<?= $j['jam_selesai']; ?>">
														<i class="fa fa-edit">Edit</i>
													</button>
                                                    <button class="btn btn-danger btn-sm" onclick="confirmDelete(<?= $j['id']; ?>)">
                                                        <i class="fas fa-trash"></i> Hapus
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
        </div><!-- /.card -->
    </div>
</div>

<!-- ============================================= -->
<!-- MODAL 1: TAMBAH JADWAL BARU (#modal-add)      -->
<!-- ============================================= -->
<?php if ($active_tab == 'crud'): ?>
    <div class="modal fade" id="modal-add" tabindex="-1" role="dialog" aria-labelledby="modal-addLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title" id="modal-addLabel">Tambah Jadwal Baru</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="<?= base_url('siaponline/jadwal/save'); ?>" method="post">
                    <?= csrf_field() ?>
                    <!-- ID Kosong untuk Mode Tambah -->
                    <input type="hidden" name="id" value=""> 
                    <div class="modal-body">
                        
                        <div class="form-group">
                            <label for="kelas_id_add">Kelas/Rombel</label>
                            <select class="form-control" id="kelas_id_add" name="kelas_id" required>
                                <option value="">-- Pilih Kelas --</option>
                                <?php if (is_array($kelas) || is_object($kelas)): ?>
                                    <?php foreach ($kelas as $k) : ?>
                                        <option value="<?= $k['id']; ?>"><?= $k['nama_kelas']; ?> (Tingkat <?= $k['tingkat']; ?>)</option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="mapel_id_add">Mata Pelajaran</label>
                            <select class="form-control" id="mapel_id_add" name="mapel_id" required>
                                <option value="">-- Pilih Mata Pelajaran --</option>
                                <?php if (is_array($mapel) || is_object($mapel)): ?>
                                    <?php foreach ($mapel as $m) : ?>
                                        <option value="<?= $m['id']; ?>"><?= $m['mapel_alias']; ?> - <?= $m['mapel_nama']; ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="guru_id_add">Guru Pengajar</label>
                            <select class="form-control" id="guru_id_add" name="guru_id" required>
                                <option value="">-- Pilih Guru --</option>
                                <?php if (is_array($guru) || is_object($guru)): ?>
                                    <?php foreach ($guru as $g) : ?>
                                        <option value="<?= $g['id']; ?>"><?= $g['nama']; ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="hari_add">Hari</label>
                            <select class="form-control" id="hari_add" name="hari" required>
                                <option value="">-- Pilih Hari --</option>
                                <?php if (is_array($hari) || is_object($hari)): ?>
                                    <?php foreach ($hari as $h) : ?>
                                        <option value="<?= $h; ?>"><?= $h; ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="jam_mulai_add">Jam Mulai</label>
                                <input type="time" class="form-control" id="jam_mulai_add" name="jam_mulai" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="jam_selesai_add">Jam Selesai</label>
                                <input type="time" class="form-control" id="jam_selesai_add" name="jam_selesai" required>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary">Simpan Jadwal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- ============================================= -->
<!-- MODAL 2: EDIT JADWAL (#modal-edit)            -->
<!-- ============================================= -->
<?php if ($active_tab == 'crud'): ?>
    <div class="modal fade" id="modal-edit" tabindex="-1" role="dialog" aria-labelledby="modal-editLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info">
                    <h5 class="modal-title" id="modal-editLabel">Edit Data Jadwal</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="<?= base_url('siaponline/jadwal/save'); ?>" method="post">
                    <?= csrf_field() ?>
                    <!-- HIDDEN INPUT untuk mengirim ID ke Controller -->
                    <input type="hidden" name="id" id="jadwal_id_hidden"> 
                    <div class="modal-body">
                        
                        <div class="form-group">
                            <!-- Input Text Disabled untuk menampilkan ID -->
                            <label for="display_id_edit">ID Jadwal</label>
                            <input type="text" name="display_id" class="form-control" id="display_id_edit" disabled>
                        </div>
                        
                        <div class="form-group">
                            <label for="kelas_id_edit">Kelas/Rombel</label>
                            <select class="form-control" id="kelas_id_edit" name="kelas_id" required>
                                <option value="">-- Pilih Kelas --</option>
                                <?php if (is_array($kelas) || is_object($kelas)): ?>
                                    <?php foreach ($kelas as $k) : ?>
                                        <option value="<?= $k['id']; ?>"><?= $k['nama_kelas']; ?> (Tingkat <?= $k['tingkat']; ?>)</option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="mapel_id_edit">Mata Pelajaran</label>
                            <select class="form-control" id="mapel_id_edit" name="mapel_id" required>
                                <option value="">-- Pilih Mata Pelajaran --</option>
                                <?php if (is_array($mapel) || is_object($mapel)): ?>
                                    <?php foreach ($mapel as $m) : ?>
                                        <option value="<?= $m['id']; ?>"><?= $m['mapel_alias']; ?> - <?= $m['mapel_nama']; ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="guru_id_edit">Guru Pengajar</label>
                            <select class="form-control" id="guru_id_edit" name="guru_id" required>
                                <option value="">-- Pilih Guru --</option>
                                <?php if (is_array($guru) || is_object($guru)): ?>
                                    <?php foreach ($guru as $g) : ?>
                                        <option value="<?= $g['id']; ?>"><?= $g['nama']; ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="hari_edit">Hari</label>
                            <select class="form-control" id="hari_edit" name="hari" required>
                                <option value="">-- Pilih Hari --</option>
                                <?php if (is_array($hari) || is_object($hari)): ?>
                                    <?php foreach ($hari as $h) : ?>
                                        <option value="<?= $h; ?>"><?= $h; ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="jam_mulai_edit">Jam Mulai</label>
                                <input type="time" class="form-control" id="jam_mulai_edit" name="jam_mulai" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="jam_selesai_edit">Jam Selesai</label>
                                <input type="time" class="form-control" id="jam_selesai_edit" name="jam_selesai" required>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-info">Update Jadwal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
// PENTING: Bungkus semua kode jQuery di dalam fungsi $(document).ready()
$(document).ready(function() {
    
    // Handler untuk Tombol Tambah (memastikan form di modal Tambah bersih)
    $('#modal-add').on('show.bs.modal', function() {
        $(this).find('form')[0].reset();
    });

    // 1. Handler KHUSUS untuk Tombol Edit (Target modal-edit)


console.log("jQuery loaded:", typeof $);

// EVENT CLICK EDIT
$(document).on('click', '.btn-edit', function () {

    console.log('Tombol Edit diklik'); // Debug

    // Ambil data dari tombol
    let id      = $(this).data('id');
    let kelas   = $(this).data('kelas');
    let mapel   = $(this).data('mapel');
    let guru    = $(this).data('guru');
    let hari    = $(this).data('hari');
    let mulai   = $(this).data('mulai');
    let selesai = $(this).data('selesai');

    // Debug -> Lihat apa terbaca
    console.log({
        id, kelas, mapel, guru, hari, mulai, selesai
    });

    // Masukkan ke modal
    $('#jadwal_id_hidden').val(id);
    $('#display_id_edit').val(id);

    $('#kelas_id_edit').val(kelas);
    $('#mapel_id_edit').val(mapel);
    $('#guru_id_edit').val(guru);
    $('#hari_edit').val(hari);

    $('#jam_mulai_edit').val(mulai);
    $('#jam_selesai_edit').val(selesai);

    // Tampilkan modal
    $('#modal-edit').modal('show');
});

    // 2. Logika Konfirmasi Hapus (Menggantikan window.confirm())
    function confirmDelete(id) {
        if (confirm("Apakah Anda yakin ingin menghapus Jadwal ID " + id + " ini?")) {
            document.getElementById('delete-form-' + id).submit();
        }
    }

    // Ekspor fungsi confirmDelete ke global scope agar bisa dipanggil dari onclick
    window.confirmDelete = confirmDelete;
});
</script>

<?= $this->endSection(); ?>