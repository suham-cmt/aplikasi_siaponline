<?php namespace App\Models;

use CodeIgniter\Model;

class KelasModel extends Model
{
    protected $table       = 'kelas';
    protected $primaryKey = 'id';

    protected $returnType = 'array';
    protected $useSoftDeletes = false; 

    protected $allowedFields = ['nama_kelas', 'tingkat', 'jurusan', 'wali_kelas_id', 'tahun_ajaran', 'status'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    
    protected $validationRules = [];
}