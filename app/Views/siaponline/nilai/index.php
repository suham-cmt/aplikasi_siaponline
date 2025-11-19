<?php $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>
<div class="row">
    <div class="col-12">
        <?= view('layout/partials/flash_messages') ?>

        <div class="card card-warning card-outline">
            <div class="card-header bg-warning">
                <h3 class="card-title"><i class="fas fa-calculator"></i> Input Nilai Siswa</h3>
            </div>
            <div class="card-body">
                <p class="text-muted">Gunakan form di bawah untuk memilih Mata Pelajaran, Kelas, dan Jenis Nilai yang ingin diinput.</p>

                <form action="<?= base_url('siaponline/nilai/form'); ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="row">
                        <!-- Mapel -->
                        <div class="col-md-3 form-group">
                            <label for="mapel_id">Mata Pelajaran</label>
                            <select name="mapel_id" id="mapel_id" class="form-control" required>
                                <option value="">-- Pilih Mapel --</option>
                                <?php foreach ($mapel_diampu as $m): ?>
                                    <option value="<?= esc($m['mapel_id']); ?>">
                                        <?= esc($m['mapel_alias']); ?> - <?= esc($m['mapel_nama']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <!-- Kelas -->
                        <div class="col-md-3 form-group">
                            <label for="kelas_id">Kelas/Rombel</label>
                            <select name="kelas_id" id="kelas_id" class="form-control" required>
                                <option value="">-- Pilih Kelas --</option>
                                <?php foreach ($kelas_diampu as $k): ?>
                                    <option value="<?= esc($k['kelas_id']); ?>">
                                        <?= esc($k['nama_kelas']); ?> (Tingkat <?= esc($k['tingkat']); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Jenis Nilai -->
                        <div class="col-md-2 form-group">
                            <label for="jenis_nilai">Jenis Nilai</label>
                            <select name="jenis_nilai" id="jenis_nilai" class="form-control" required>
                                <option value="">-- Jenis --</option>
                                <?php $jenis_list = ['Harian', 'Tugas', 'UTS', 'UAS', 'Proyek', 'Keterampilan']; ?>
                                <?php foreach ($jenis_list as $jenis): ?>
                                    <option value="<?= $jenis; ?>"><?= $jenis; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Semester -->
                        <div class="col-md-2 form-group">
                            <label for="semester">Semester</label>
                            <select name="semester" id="semester" class="form-control" required>
                                <option value="">-- Semester --</option>
                                <option value="Ganjil">Ganjil</option>
                                <option value="Genap">Genap</option>
                            </select>
                        </div>
                        
                        <!-- Tahun Ajaran -->
                        <div class="col-md-2 form-group">
                            <label for="tahun_ajaran">Tahun Ajaran</label>
                            <input type="text" name="tahun_ajaran" id="tahun_ajaran" class="form-control" 
                                   value="<?= date('Y') . '/' . (date('Y') + 1); ?>" required>
                            <small class="text-muted">Contoh: 2024/2025</small>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 text-right">
                            <button type="submit" class="btn btn-warning"><i class="fas fa-list-alt"></i> Tampilkan Form Input</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Form Nilai akan dimuat di sini setelah submit -->
        <?php if (isset($form_content)): ?>
            <div id="nilai-form-container">
                <?= $form_content ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection(); ?>