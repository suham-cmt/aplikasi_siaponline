<?php namespace App\Models;

use CodeIgniter\Model;

class AbsensiModel extends Model
{
    protected $table = 'absensi';
    protected $primaryKey = 'id';

    protected $returnType = 'array';
    protected $useSoftDeletes = false; 

    protected $allowedFields = [
        'jadwal_id', 'siswa_id', 'guru_id', 'kelas_id', 
        'tanggal', 'status', 'keterangan'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    
    protected $validationRules = [];

    /**
     * Mendapatkan daftar absensi dengan detail siswa dan jadwal.
     */
    public function getAbsensiDetails(int $jadwalId, string $date)
    {
        return $this->select('absensi.*, siswa.nama AS nama_siswa, siswa.nis, users.email AS email_siswa')
                    ->join('siswa', 'siswa.id = absensi.siswa_id')
                    ->join('users', 'users.id = siswa.user_id', 'left')
                    ->where('absensi.jadwal_id', $jadwalId)
                    ->where('absensi.tanggal', $date)
                    ->orderBy('siswa.nama', 'ASC')
                    ->findAll();
    }
    
    /**
     * Mendapatkan rekapitulasi status absensi per siswa dalam periode tertentu.
     * Digunakan untuk Laporan Rekap Absensi.
     */
    public function getRekapAbsensi(string $namaKelas, string $bulanTahun)
    {
        // Pisahkan bulan (MM) dan tahun (YYYY)
        list($bulan, $tahun) = explode('-', $bulanTahun);
        
        // Asumsi kolom kelas di tabel `siswa` adalah 'kelas' (string nama kelas)
        return $this->select("
                siswa.id as siswa_id,
                siswa.nis,
                siswa.nama as nama_siswa,
                siswa.kelas as nama_kelas,
                COUNT(CASE WHEN absensi.status = 'Hadir' THEN 1 END) AS total_hadir,
                COUNT(CASE WHEN absensi.status = 'Sakit' THEN 1 END) AS total_sakit,
                COUNT(CASE WHEN absensi.status = 'Izin' THEN 1 END) AS total_izin,
                COUNT(CASE WHEN absensi.status = 'Alpa' THEN 1 END) AS total_alpa,
                COUNT(CASE WHEN absensi.status = 'Terlambat' THEN 1 END) AS total_terlambat
            ")
            ->join('siswa', 'siswa.id = absensi.siswa_id')
            ->where('siswa.kelas', $namaKelas)
            ->where('YEAR(absensi.tanggal)', $tahun)
            ->where('MONTH(absensi.tanggal)', $bulan)
            ->groupBy('siswa.id, siswa.nis, siswa.nama, siswa.kelas')
            ->orderBy('siswa.nama', 'ASC')
            ->findAll();
    }
    
    /**
     * Menghitung total jam pelajaran yang terjadi pada periode tertentu untuk kelas.
     */
    public function getTotalPelajaran(string $namaKelas, string $bulanTahun)
    {
        list($bulan, $tahun) = explode('-', $bulanTahun);

        // Ambil semua tanggal unik untuk kelas ini di bulan tersebut
        return $this->select('COUNT(DISTINCT absensi.tanggal, absensi.jadwal_id) as total_pelajaran')
                    ->join('siswa', 'siswa.id = absensi.siswa_id')
                    ->where('siswa.kelas', $namaKelas)
                    ->where('YEAR(absensi.tanggal)', $tahun)
                    ->where('MONTH(absensi.tanggal)', $bulan)
                    ->first();
    }
}