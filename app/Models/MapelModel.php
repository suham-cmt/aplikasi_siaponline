<?php namespace App\Models;

use CodeIgniter\Model;

/**
 * Model untuk mengelola data Mata Pelajaran (Mapel)
 * Digunakan untuk CRUD Mapel dan menyediakan data dropdown di JadwalController.
 */
class MapelModel extends Model
{
    protected $table      = 'mapel'; // Sesuaikan dengan nama tabel Mata Pelajaran Anda
    protected $primaryKey = 'id';
    
    // Pastikan properti $returnType diatur dengan benar, defaultnya adalah 'array'
    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    // Field yang diizinkan untuk diisi
    protected $allowedFields = ['mapel_nama', 'mapel_alias', 'deskripsi'];

    // Timestamps
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}