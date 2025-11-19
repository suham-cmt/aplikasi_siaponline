<?php namespace App\Controllers\Siaponline;

use App\Controllers\BaseController;
use App\Models\SiswaModel;
use App\Models\UserModel; // Digunakan untuk relasi ke data user (Portal Ortu/Siswa)

class SiswaController extends BaseController
{
    protected $siswaModel;
    protected $userModel;

    public function __construct()
    {
        $this->siswaModel = new SiswaModel();
        $this->userModel = new UserModel(); 
    }

    /**
     * Tampilan utama Manajemen Siswa.
     * Rute GET: siaponline/siswa
     */
    public function index()
    {
        // Ambil data siswa dengan join ke tabel users untuk mendapatkan data akun
        $students = $this->siswaModel
                           ->select('siswa.*, users.email, users.level as user_level, users.status as user_status')
                           ->join('users', 'users.id = siswa.user_id', 'left')
                           ->findAll();

        $data = [
            'title' => 'Manajemen Siswa | CMT Centre Admin',
            'page_title' => 'Manajemen Data Siswa',
            'students' => $students // Kirim data ke View
        ];
        return view('siaponline/siswa', $data);
    }
    
    /**
     * Aksi untuk menyimpan (CREATE/UPDATE) data Siswa dan Akun User.
     * Rute POST: siaponline/siswa/save
     */
    public function save()
    {
        $id = $this->request->getPost('id'); 
        $user_id = $this->request->getPost('user_id'); 
        $password = $this->request->getPost('password'); 
        
        // PENTING: Gunakan $user_id atau string kosong untuk is_unique (Email)
        $user_id_value = $user_id ?: ''; 
        $id_value = $id ?: '';
        
        // Aturan validasi
        $rules = [
            'nama' => 'required',
            // NIS unik
            'nis' => 'required|is_unique[siswa.nis,id,'.$id_value.']', 
            'kelas' => 'required',
            
            // Email unik (di tabel users)
            'email' => 'required|valid_email|is_unique[users.email,id,'.$user_id_value.']',
            
            // Password
            'password' => 'permit_empty|min_length[4]', 
            
            // ID fields
            'id' => 'permit_empty|integer',
            'user_id' => 'permit_empty|integer' 
        ];

        // Jika mode Tambah, password wajib diisi
        if (empty($id) && empty($password)) {
             $rules['password'] = 'required|min_length[4]';
        }

        if (!$this->validate($rules)) {
            $error_detail = $this->validator->listErrors();
            session()->setFlashdata('error', 'Validasi gagal: ' . $error_detail);
            return redirect()->back()->withInput();
        }

        // --- 1. SIAPKAN DATA ---
        $siswaData = [
            'nis' => $this->request->getPost('nis'),
            'nama' => $this->request->getPost('nama'),
            'kelas' => $this->request->getPost('kelas'),
            'status' => $this->request->getPost('status'),
            // user_id akan diisi belakangan
        ];

        $userData = [
            'email' => $this->request->getPost('email'),
            'level' => 'Portal Ortu', // Level khusus Siswa/Ortu
            'status' => 'Aktif', // Akun login default aktif
        ];

        if (!empty($password)) {
            $userData['password'] = $password; // UserModel akan melakukan hashing
        }

        // --- 2. PROSES CRUD AKUN USER (USERS TABLE) DENGAN TRANSAKSI ---
        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            if (empty($user_id)) {
                // Buat Akun User Baru (Mode Tambah)
                if (!$this->userModel->insert($userData)) {
                    throw new \Exception('Gagal membuat akun user. (Model Error: ' . json_encode($this->userModel->errors()) . ')');
                }
                $user_id = $this->userModel->getInsertID();

            } else {
                // Update Akun User yang Sudah Ada (Mode Edit)
                if (!$this->userModel->update($user_id, $userData)) {
                    throw new \Exception('Gagal memperbarui akun user. (Model Error: ' . json_encode($this->userModel->errors()) . ')');
                }
            }
            
            // Tambahkan user_id yang baru/sudah ada ke data Siswa
            $siswaData['user_id'] = $user_id;

            // --- 3. PROSES CRUD DATA SISWA (SISWA TABLE) ---
            if (empty($id)) {
                // Tambah Data Siswa
                if (!$this->siswaModel->insert($siswaData)) {
                    throw new \Exception('Gagal menambahkan data siswa. (Model Error: ' . json_encode($this->siswaModel->errors()) . ')');
                }
            } else {
                // Update Data Siswa
                if (!$this->siswaModel->update($id, $siswaData)) {
                    throw new \Exception('Gagal memperbarui data siswa. (Model Error: ' . json_encode($this->siswaModel->errors()) . ')');
                }
            }
            
            // Transaksi berhasil
            $db->transCommit();
            $message = empty($id) ? 'Data Siswa dan Akun Login berhasil ditambahkan.' : 'Data Siswa dan Akun Login berhasil diperbarui.';
            session()->setFlashdata('success', $message);
            
        } catch (\Exception $e) {
            // Transaksi gagal
            $db->transRollback();
            $errorMessage = 'Gagal menyimpan data Siswa. Detail: ' . $e->getMessage();
            session()->setFlashdata('error', $errorMessage);
        }

        return redirect()->to(base_url('siaponline/siswa'));
    }
    
    /**
     * Aksi untuk menghapus (DELETE) data Siswa dan Akun User terkait.
     */
    public function delete($id)
    {
        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            // Ambil user_id sebelum data siswa dihapus
            $siswa = $this->siswaModel->find($id);
            if (!$siswa) {
                throw new \Exception('Data Siswa tidak ditemukan.');
            }
            $user_id = $siswa['user_id'];

            // 1. Hapus data Siswa
            if (!$this->siswaModel->delete($id)) {
                throw new \Exception('Gagal menghapus data siswa.');
            }

            // 2. Hapus Akun User terkait (jika ada)
            if (!empty($user_id)) {
                if (!$this->userModel->delete($user_id)) {
                    throw new \Exception('Gagal menghapus akun user terkait.');
                }
            }
            
            $db->transCommit();
            session()->setFlashdata('success', 'Data Siswa dan Akun Login berhasil dihapus.');

        } catch (\Exception $e) {
            $db->transRollback();
            $errorMessage = 'Gagal menghapus data Siswa. Detail: ' . $e->getMessage();
            session()->setFlashdata('error', $errorMessage);
        }

        return redirect()->to(base_url('siaponline/siswa'));
    }
}