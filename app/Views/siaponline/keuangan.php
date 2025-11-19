<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <!-- Summary Keuangan -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>Rp 8,5 Jt</h3>
                <p>Total Pemasukan Bulan Ini</p>
            </div>
            <div class="icon"><i class="fas fa-money-check-alt"></i></div>
            <a href="#" class="small-box-footer">Laporan Detail <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>15</h3>
                <p>Pembayaran Terlambat</p>
            </div>
            <div class="icon"><i class="fas fa-exclamation-circle"></i></div>
            <a href="#" class="small-box-footer">Lihat Daftar <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>Rp 450 Rb</h3>
                <p>Biaya SPP Per Siswa</p>
            </div>
            <div class="icon"><i class="fas fa-file-invoice"></i></div>
            <a href="#" class="small-box-footer">Atur Biaya <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>85%</h3>
                <p>Tingkat Pelunasan Bulan Ini</p>
            </div>
            <div class="icon"><i class="fas fa-chart-bar"></i></div>
            <a href="#" class="small-box-footer">Analisis <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
</div>
<!-- /.row Summary -->

<div class="row">
    <!-- Input Pembayaran Manual -->
    <div class="col-lg-4">
        <div class="card card-primary card-outline">
            <div class="card-header bg-primary">
                <h3 class="card-title"><i class="fas fa-cash-register"></i> Input Pembayaran Baru</h3>
            </div>
            <div class="card-body">
                <form>
                    <div class="form-group">
                        <label for="nis_siswa">Cari Siswa (NIS/Nama)</label>
                        <input type="text" class="form-control" id="nis_siswa" placeholder="Masukkan NIS atau Nama Siswa" required>
                        <small class="form-text text-muted">Contoh: 1001 / Ahmad Rizki</small>
                    </div>
                    <div class="form-group">
                        <label for="jenis_bayar">Jenis Pembayaran</label>
                        <select class="form-control" id="jenis_bayar" required>
                            <option>SPP Bulanan</option>
                            <option>Uang Pendaftaran</option>
                            <option>Uang Buku/Seragam</option>
                            <option>Lainnya</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="jumlah">Jumlah Bayar (Rp)</label>
                        <input type="number" class="form-control" id="jumlah" placeholder="e.g. 450000" required>
                    </div>
                    <button type="submit" class="btn btn-warning btn-block"><i class="fas fa-check-circle"></i> Catat Transaksi</button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Riwayat Transaksi Terbaru -->
    <div class="col-lg-8">
        <div class="card card-info card-outline">
            <div class="card-header bg-info">
                <h3 class="card-title"><i class="fas fa-history"></i> Riwayat Transaksi Terbaru</h3>
                <div class="card-tools">
                    <button class="btn btn-sm btn-success"><i class="fas fa-file-export"></i> Export Data</button>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped table-sm">
                    <thead>
                        <tr>
                            <th>Tgl Transaksi</th>
                            <th>NIS/Nama</th>
                            <th>Jenis Bayar</th>
                            <th>Jumlah (Rp)</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($recent_transactions)) : ?>
                            <?php foreach ($recent_transactions as $trx) : ?>
                                <tr>
                                    <td><?= $trx['tanggal']; ?></td>
                                    <td><?= $trx['nama']; ?> (<?= $trx['kelas']; ?>)</td>
                                    <td><?= $trx['jenis']; ?></td>
                                    <td><?= number_format($trx['jumlah'], 0, ',', '.'); ?></td>
                                    <td>
                                        <?php 
                                            $badge_class = ($trx['status'] == 'Lunas') ? 'bg-success' : 'bg-danger';
                                            echo "<span class='badge {$badge_class}'>{$trx['status']}</span>";
                                        ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr><td colspan="5" class="text-center">Belum ada transaksi terbaru.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>