<?php namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table       = 'users';
    protected $primaryKey = 'id';

    // Memungkinkan field ini diisi
    protected $allowedFields = ['id','email', 'password', 'level', 'status'];

    // ATURAN VALIDASI DIHAPUS DARI MODEL untuk menghindari konflik dengan Controller.
    // Semua validasi kini hanya di handle oleh Controller.
    protected $validationRules = [];
    
    // Auto Hash Password saat Insert/Update (sangat disarankan)
    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    protected function hashPassword(array $data)
    {
        // Pastikan kita hanya memproses hash jika key 'password' ADA dalam data POST.
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }
        return $data;
    }
}