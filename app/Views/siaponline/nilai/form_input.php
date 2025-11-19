<?php 
// PENTING: File ini di-load sebagai partial/sub-view, jadi tidak extend layout
?>

<div class="card card-success card-outline">
    <div class="card-header bg-success">
        <h3 class="card-title">Input Nilai: <?= esc($mapel['mapel_alias']); ?> Kelas <?= esc($kelas['nama_kelas']); ?> (<?= esc($params['jenis_nilai']); ?>)</h3>
    </div>
    
    <form action="<?= base_url('siaponline/nilai/save'); ?>" method="post">
        <?= csrf_field(); ?>
        
        <!-- Hidden Inputs for context -->
        <input type="hidden" name="mapel_id" value="<?= esc($mapel['id']); ?>">
        <input type="hidden" name="kelas_id" value="<?= esc($kelas['id']); ?>">
        <input type="hidden" name="jenis_nilai" value="<?= esc($params['jenis_nilai']); ?>">
        <input type="hidden" name="semester" value="<?= esc($params['semester']); ?>">
        <input type="hidden" name="tahun_ajaran" value="<?= esc($params['tahun_ajaran']); ?>">
        <input type="hidden" name="guru_id" value="<?= esc($params['guru_id']); ?>">

        <div class="card-body">
            <p class="text-muted">Masukkan nilai (0-100) untuk jenis penilaian **<?= esc($params['jenis_nilai']); ?>** di semester **<?= esc($params['semester']); ?>** tahun ajaran **<?= esc($params['tahun_ajaran']); ?>**.</p>
            
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-sm">
                    <thead>
                        <tr class="bg-light">
                            <th style="width: 5%">#</th>
                            <th style="width: 15%">NIS</th>
                            <th style="width: 30%">Nama Siswa</th>
                            <th style="width: 10%" class="text-center">Nilai (0-100)</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($students as $student): ?>
                            <?php 
                                $siswa_id = $student['id'];
                                $existing_nilai = $existing_nilai_map[$siswa_id]['nilai'] ?? '';
                                $existing_keterangan = $existing_nilai_map[$siswa_id]['keterangan'] ?? '';
                                $nilai_id = $existing_nilai_map[$siswa_id]['id'] ?? '';
                            ?>
                            <tr>
                                <td><?= $i++; ?></td>
                                <td><?= esc($student['nis']); ?></td>
                                <td><?= esc($student['nama']); ?></td>
                                
                                <input type="hidden" name="nilai_data[<?= $siswa_id; ?>][id]" value="<?= esc($nilai_id); ?>">
                                <input type="hidden" name="nilai_data[<?= $siswa_id; ?>][siswa_id]" value="<?= esc($siswa_id); ?>">

                                <td class="p-0">
                                    <input type="number" 
                                           name="nilai_data[<?= $siswa_id; ?>][nilai]" 
                                           class="form-control form-control-sm text-center" 
                                           min="0" max="100" step="0.01"
                                           value="<?= esc($existing_nilai); ?>" 
                                           required>
                                </td>
                                <td>
                                    <input type="text" 
                                           name="nilai_data[<?= $siswa_id; ?>][keterangan]" 
                                           class="form-control form-control-sm" 
                                           value="<?= esc($existing_keterangan); ?>" 
                                           placeholder="Opsional">
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer text-right">
            <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan / Update Nilai</button>
        </div>
    </form>
</div>