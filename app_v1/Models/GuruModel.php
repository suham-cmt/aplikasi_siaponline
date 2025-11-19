<?php namespace App\Models;

use CodeIgniter\Model;

class GuruModel extends Model
{
    protected $table       = 'guru';
    protected $primaryKey = 'id';

    protected $returnType = 'array'; // Mengembalikan data dalam bentuk array

    // Memungkinkan field ini diisi
    protected $allowedFields = ['user_id', 'nip', 'nama', 'bidang_studi', 'status'];

    // Otomatis timestamps
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    
    // FIX: Hapus $validationRules di Model untuk mencegah konflik dengan Controller
    protected $validationRules = []; 
}