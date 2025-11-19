<?php namespace App\Models; // PASTIKAN NAMESPACE INI HANYA App\Models

use CodeIgniter\Model;

class JadwalModel extends Model
{
    protected $table = 'jadwal';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'kelas_id', 'mapel_id', 'guru_id', 
        'hari', 'jam_mulai', 'jam_selesai', 
        'tahun_ajaran'
    ];
    
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Helper: Menyiapkan SELECT dasar dan JOIN untuk detail jadwal.
     */
    protected function _selectWithDetails()
    {
        return $this->select('
                jadwal.*, 
                kelas.nama_kelas, 
                kelas.tingkat, 
                mapel.mapel_nama, 
                mapel.mapel_alias, 
                guru.nama AS nama_guru
            ')
            ->join('kelas', 'kelas.id = jadwal.kelas_id')
            ->join('mapel', 'mapel.id = jadwal.mapel_id') 
            ->join('guru', 'guru.id = jadwal.guru_id');
    }

    public function getAllWithDetails()
    {
        return $this->_selectWithDetails()
            ->orderBy('FIELD(jadwal.hari, "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu")')
            ->orderBy('jadwal.jam_mulai')
            ->findAll();
    }
    
    public function findJadwalWithDetails(int $id)
    {
        return $this->_selectWithDetails()->find($id);
    }
    
    /**
     * Digunakan oleh AbsensiController::index()
     * Mengambil SEMUA jadwal berdasarkan Guru ID dan Hari.
     */
    public function getJadwalByGuruAndDay(int $guruId, string $hari)
    {
        // PENTING: Memastikan kita memanggil findAll() tanpa adanya limit yang disengaja.
        return $this->_selectWithDetails()
            ->where('jadwal.guru_id', $guruId)
            ->where('jadwal.hari', $hari)
            ->orderBy('jadwal.jam_mulai', 'ASC')
            ->findAll(); // HARUS MENGGUNAKAN findAll()
    }
    
    /**
     * Digunakan oleh JadwalController::jadwalHarian()
     * Mengambil semua data jadwal dengan detail relasi (JOIN) berdasarkan hari.
     */
    public function getAllWithDetailsByDay(string $hari)
    {
        return $this->_selectWithDetails()
            ->where('jadwal.hari', $hari) // FILTER berdasarkan hari
            ->orderBy('kelas.tingkat', 'ASC')
            ->orderBy('jadwal.jam_mulai', 'ASC')
            ->findAll();
    }
}