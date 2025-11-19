<?php $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>
<div class="row">
    <div class="col-12">
        <!-- Flash Messages -->
        <?= view('layout/partials/flash_messages') ?>

        <div class="card card-primary card-outline">
            <div class="card-header bg-info">
                <h3 class="card-title"><i class="fas fa-chart-bar"></i> Laporan Rekapitulasi Absensi Siswa</h3>
                <div class="card-tools">
                    <a href="<?= base_url('siaponline/absensi'); ?>" class="btn btn-sm btn-light"><i class="fas fa-calendar-check"></i> Absensi Harian</a>
                </div>
            </div>
            <div class="card-body">
                
                <!-- FILTER FORM -->
                <form method="get" action="<?= base_url('siaponline/absensi/rekap'); ?>" class="mb-4">
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label for="kelas_filter">Pilih Kelas</label>
                            <select name="kelas" id="kelas_filter" class="form-control" required>
                                <option value="">-- Pilih Kelas --</option>
                                <?php foreach ($kelas_list as $kelas): ?>
                                    <option value="<?= esc($kelas['id']); ?>" 
                                            <?= ($selected_kelas == $kelas['id'] ? 'selected' : ''); ?>>
                                        <?= esc($kelas['nama_kelas']); ?> (Tingkat <?= esc($kelas['tingkat']); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="periode_filter">Periode (Bulan-Tahun)</label>
                            <!-- Input Month-Year (MM-YYYY) -->
                            <input type="text" name="periode" id="periode_filter" class="form-control" 
                                   placeholder="MM-YYYY" value="<?= esc($selected_periode); ?>" required>
                            <small class="text-muted">Contoh: 11-2025 untuk November 2025</small>
                        </div>
                        <div class="col-md-4 form-group d-flex align-items-end">
                            <button type="submit" class="btn btn-info btn-block"><i class="fas fa-search"></i> Tampilkan Laporan</button>
                        </div>
                    </div>
                </form>

                <hr>

                <!-- HASIL LAPORAN -->
                <?php if ($selected_kelas && empty($rekap_data)): ?>
                    <div class="alert alert-warning text-center">
                        Tidak ditemukan data absensi untuk kelas ini pada periode **<?= esc($selected_periode); ?>**.
                    </div>
                <?php elseif (!empty($rekap_data)): ?>
                    <?php 
                        // Konversi selected_periode (MM-YYYY) menjadi nama bulan
                        list($month_num, $year_num) = explode('-', $selected_periode);
                        $dateObj = DateTime::createFromFormat('!m', $month_num);
                        $month_name = $dateObj->format('F'); // English month name
                        
                        // Konversi nama bulan ke Indonesia (optional, tapi disarankan)
                        $indonesian_months = [
                            'January' => 'Januari', 'February' => 'Februari', 'March' => 'Maret', 
                            'April' => 'April', 'May' => 'Mei', 'June' => 'Juni', 
                            'July' => 'Juli', 'August' => 'Agustus', 'September' => 'September', 
                            'October' => 'Oktober', 'November' => 'November', 'December' => 'Desember'
                        ];
                        $bulan_indo = $indonesian_months[$month_name] ?? $month_name;
                    ?>
                    
                    <h5 class="text-primary mt-3">Rekap Kelas: <span class="font-weight-bold"><?= esc($rekap_data[0]['nama_kelas']); ?></span></h5>
                    <p>Periode: **<?= $bulan_indo . ' ' . $year_num; ?>** | Total Jam Pelajaran: **<?= $total_pelajaran; ?>**</p>
                    
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-sm">
                            <thead>
                                <tr class="bg-light">
                                    <th rowspan="2" style="width: 5%" class="align-middle">#</th>
                                    <th rowspan="2" style="width: 15%" class="align-middle">NIS</th>
                                    <th rowspan="2" class="align-middle">Nama Siswa</th>
                                    <th colspan="5" class="text-center">REKAP STATUS KEHADIRAN (Jumlah Pertemuan)</th>
                                    <th rowspan="2" style="width: 10%" class="align-middle text-center">Persentase Hadir</th>
                                </tr>
                                <tr class="bg-gray-light">
                                    <th class="text-success text-center">Hadir</th>
                                    <th class="text-warning text-center">Sakit</th>
                                    <th class="text-info text-center">Izin</th>
                                    <th class="text-danger text-center">Alpa</th>
                                    <th class="text-secondary text-center">Terlambat</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 1; ?>
                                <?php foreach ($rekap_data as $rekap): ?>
                                    <?php
                                        $total_kehadiran = $rekap['total_hadir'] + $rekap['total_sakit'] + $rekap['total_izin'] + $rekap['total_alpa'] + $rekap['total_terlambat'];
                                        $persen_hadir = 0;
                                        if ($total_pelajaran > 0) {
                                            $persen_hadir = number_format(($rekap['total_hadir'] / $total_pelajaran) * 100, 1);
                                        }
                                    ?>
                                    <tr>
                                        <td><?= $i++; ?></td>
                                        <td><?= esc($rekap['nis']); ?></td>
                                        <td><?= esc($rekap['nama_siswa']); ?></td>
                                        <td class="text-center text-success font-weight-bold"><?= esc($rekap['total_hadir']); ?></td>
                                        <td class="text-center text-warning"><?= esc($rekap['total_sakit']); ?></td>
                                        <td class="text-center text-info"><?= esc($rekap['total_izin']); ?></td>
                                        <td class="text-center text-danger font-weight-bold"><?= esc($rekap['total_alpa']); ?></td>
                                        <td class="text-center text-secondary"><?= esc($rekap['total_terlambat']); ?></td>
                                        <td class="text-center">
                                            <span class="badge badge-<?= ($persen_hadir >= 80) ? 'success' : (($persen_hadir >= 60) ? 'warning' : 'danger'); ?>">
                                                <?= $persen_hadir; ?>%
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info text-center">
                        Silakan pilih Kelas dan Periode di atas untuk menampilkan laporan rekap absensi.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>
<?php $this->section('js'); ?>
<script>
    // Tambahkan script jQuery untuk memformat input periode jika diperlukan
    $(document).ready(function() {
        // Jika Anda menggunakan library datepicker atau mask, terapkan di sini.
        // Untuk saat ini, kita biarkan sebagai input text biasa dengan panduan di small tag.
    });
</script>
<?= $this->endSection(); ?>