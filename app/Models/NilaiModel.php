<?php namespace App\Models;

use CodeIgniter\Model;

class NilaiModel extends Model
{
    protected $table = 'nilai';
    protected $primaryKey = 'id';

    protected $returnType = 'array';
    protected $useSoftDeletes = false; 

    protected $allowedFields = [
        'siswa_id', 'kelas_id', 'mapel_id', 'guru_id', 
        'jenis_nilai', 'semester', 'tahun_ajaran', 
        'nilai', 'keterangan'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    
    protected $validationRules = [];

    /**
     * Mendapatkan nilai yang sudah ada untuk form input.
     */
    public function getExistingNilai(int $mapelId, int $kelasId, string $jenis, string $semester, string $tahun)
    {
        return $this->where('mapel_id', $mapelId)
                    ->where('kelas_id', $kelasId)
                    ->where('jenis_nilai', $jenis)
                    ->where('semester', $semester)
                    ->where('tahun_ajaran', $tahun)
                    ->findAll();
    }
    
    /**
     * Mendapatkan rekap nilai rata-rata per siswa untuk rapor (di masa depan).
     */
    public function getRekapNilaiRataRata(int $siswaId, string $semester, string $tahun)
    {
        return $this->select('
                AVG(nilai.nilai) AS rata_rata_nilai,
                mapel.mapel_nama,
                mapel.mapel_alias
            ')
            ->join('mapel', 'mapel.id = nilai.mapel_id')
            ->where('nilai.siswa_id', $siswaId)
            ->where('nilai.semester', $semester)
            ->where('nilai.tahun_ajaran', $tahun)
            ->groupBy('mapel.id, mapel.mapel_nama, mapel.mapel_alias')
            ->findAll();
    }
}