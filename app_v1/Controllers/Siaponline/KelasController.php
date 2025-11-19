<?php namespace App\Controllers\Siaponline;

use App\Controllers\BaseController;
use App\Models\KelasModel;
use App\Models\GuruModel; // Untuk relasi Wali Kelas

class KelasController extends BaseController
{
    protected $kelasModel;
    protected $guruModel;

    public function __construct()
    {
        $this->kelasModel = new KelasModel();
        $this->guruModel = new GuruModel();
    }

    /**
     * Tampilan utama Manajemen Kelas.
     * Rute GET: siaponline/kelas
     */
    public function index()
    {
        // Ambil data kelas, join dengan data guru untuk mendapatkan nama wali kelas
        $kelas = $this->kelasModel
                      ->select('kelas.*, guru.nama as nama_wali')
                      ->join('guru', 'guru.id = kelas.wali_kelas_id', 'left')
                      ->findAll();
                      
        // Ambil daftar guru untuk dropdown Wali Kelas di form
        $guru_list = $this->guruModel->select('id, nama')->findAll();

        $data = [
            'title' => 'Manajemen Kelas | CMT Centre Admin',
            'page_title' => 'Pengaturan Kelas dan Rombongan Belajar',
            'kelas' => $kelas,
            'guru_list' => $guru_list
        ];
        return view('siaponline/kelas', $data);
    }
    
    /**
     * Aksi untuk menyimpan (CREATE/UPDATE) data Kelas.
     */
    public function save()
    {
        $id = $this->request->getPost('id'); 
        $id_value = $id ?: ''; 
        
        // Validasi, pastikan nama kelas unik
        $rules = [
            'nama_kelas' => 'required|is_unique[kelas.nama_kelas,id,'.$id_value.']',
            'tingkat' => 'required|integer',
            'wali_kelas_id' => 'required|integer',
            'id' => 'permit_empty|integer'
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', 'Validasi gagal: ' . $this->validator->listErrors());
            return redirect()->back()->withInput();
        }

        $kelasData = [
            'nama_kelas' => $this->request->getPost('nama_kelas'),
            'tingkat' => $this->request->getPost('tingkat'),
            'jurusan' => $this->request->getPost('jurusan'),
            'wali_kelas_id' => $this->request->getPost('wali_kelas_id'),
            'tahun_ajaran' => $this->request->getPost('tahun_ajaran') ?? '2024/2025', // Default
            'status' => $this->request->getPost('status')
        ];

        if (empty($id)) {
            if ($this->kelasModel->insert($kelasData)) {
                session()->setFlashdata('success', 'Data Kelas berhasil ditambahkan.');
            } else {
                 session()->setFlashdata('error', 'Gagal menyimpan data Kelas.');
            }
        } else {
            if ($this->kelasModel->update($id, $kelasData)) {
                session()->setFlashdata('success', 'Data Kelas ID ' . $id . ' berhasil diperbarui.');
            } else {
                 session()->setFlashdata('error', 'Gagal menyimpan data Kelas.');
            }
        }

        return redirect()->to(base_url('siaponline/kelas'));
    }
    
    /**
     * Aksi untuk menghapus (DELETE) data Kelas.
     */
    public function delete($id)
    {
        if ($this->kelasModel->delete($id)) {
            session()->setFlashdata('success', 'Data Kelas berhasil dihapus.');
        } else {
            session()->setFlashdata('error', 'Gagal menghapus data Kelas.');
        }

        return redirect()->to(base_url('siaponline/kelas'));
    }
}