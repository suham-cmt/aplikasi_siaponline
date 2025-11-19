<?php namespace App\Models;

use CodeIgniter\Model;

class SiswaModel extends Model
{
    protected $table       = 'siswa';
    protected $primaryKey = 'id';

    protected $returnType = 'array';

    // Memungkinkan field ini diisi
    protected $allowedFields = ['user_id', 'nis', 'nama', 'kelas', 'wali_kelas_id', 'status'];

    // Otomatis timestamps
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    
    // FIX: Hapus $validationRules di Model untuk mencegah konflik dengan Controller
    protected $validationRules = []; 
}