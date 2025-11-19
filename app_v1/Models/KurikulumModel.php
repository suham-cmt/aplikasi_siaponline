<?php namespace App\Models;

use CodeIgniter\Model;

class KurikulumModel extends Model
{
    protected $table       = 'mapel';
    protected $primaryKey = 'id';

    protected $returnType = 'array';
    protected $useSoftDeletes = false; // Tidak menggunakan soft delete

    // Field yang diizinkan untuk diisi (Sesuaikan dengan field dari tabel mapel)
    protected $allowedFields = [
        'mapel_induk', 'mapel_nama', 'mapel_urut', 'mapel_alias', 
        'jurusan_id', 'jenjang_id', 'mapel_jenisnilai', 'mapel_pilihan', 
        'mapel_jam', 'lembaga_id', 'kurikulum_id', 'mapel_tingkat', 
        'mapel_nontingkat', 'mapel_majemuk', 'status_mapel'
    ];

    // Karena tabel kurikulum/mapel biasanya tidak menggunakan created_at/updated_at
    // untuk fleksibilitas, kita nonaktifkan timestamps.
    protected $useTimestamps = false;
    
    // Nonaktifkan validasi di Model agar hanya Controller yang menanganinya
    protected $validationRules = [];
}