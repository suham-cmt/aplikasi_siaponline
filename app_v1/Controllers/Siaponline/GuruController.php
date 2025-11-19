<?php namespace App\Controllers\Siaponline;

use App\Controllers\BaseController;
use App\Models\GuruModel;
use App\Models\UserModel; // Digunakan untuk relasi ke data user

class GuruController extends BaseController
{
    protected $guruModel;
    protected $userModel;

    public function __construct()
    {
        $this->guruModel = new GuruModel();
        $this->userModel = new UserModel(); // Untuk memudahkan relasi dan pengecekan
    }

    /**
     * Tampilan utama Manajemen Guru.
     * Rute GET: siaponline/guru
     */
    public function index()
    {
        // Ambil semua data guru dari database, termasuk data akun user terkait
        $teachers = $this->guruModel
                           ->select('guru.*, users.email, users.level as user_level, users.status as user_status')
                           ->join('users', 'users.id = guru.user_id', 'left')
                           ->findAll();

        $data = [
            'title' => 'Manajemen Guru | CMT Centre Admin',
            'page_title' => 'Manajemen Guru dan Staf Pengajar',
            'teachers' => $teachers // Kirim data ke View
        ];
        return view('siaponline/guru', $data);
    }
    
    /**
     * Aksi untuk menyimpan (CREATE/UPDATE) data Guru dan Akun User.
     * Rute POST: siaponline/guru/save
     */
    public function save()
    {
        $id = $this->request->getPost('id'); 
        $user_id = $this->request->getPost('user_id'); 
        $password = $this->request->getPost('password'); 
        
        // PENTING: Gunakan $user_id atau string kosong untuk is_unique (Email)
        $user_id_value = $user_id ?: ''; 
        
        // Aturan validasi
        $rules = [
            'nama' => 'required',
            // NIP unik
            'nip' => 'required|is_unique[guru.nip,id,'.$id.']', 
            'bidang_studi' => 'required',
            
            // Email unik (di tabel users)
            'email' => 'required|valid_email|is_unique[users.email,id,'.$user_id_value.']',
            
            // Wajibkan password hanya jika mode tambah (ID kosong) atau jika password diisi di mode edit
            'password' => 'permit_empty|min_length[4]', // Periksa min length 4 (atau sesuaikan)
            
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
        $guruData = [
            'nip' => $this->request->getPost('nip'),
            'nama' => $this->request->getPost('nama'),
            'bidang_studi' => $this->request->getPost('bidang_studi'),
            'status' => $this->request->getPost('status'),
            // user_id akan diisi belakangan
        ];

        $userData = [
            'email' => $this->request->getPost('email'),
            'level' => 'Guru', // Level tetap Guru
            'status' => 'Aktif', // Akun login default aktif
        ];

        if (!empty($password)) {
            $userData['password'] = $password; // UserModel akan melakukan hashing
        }

        // --- 2. PROSES CRUD AKUN USER (USERS TABLE) ---
        $db = \Config\Database::connect();
        $db->transBegin(); // Mulai transaksi

        try {
            if (empty($user_id)) {
                // Buat Akun User Baru (Mode Tambah)
                if (!$this->userModel->insert($userData)) {
                    throw new \Exception('Gagal membuat akun user.');
                }
                $user_id = $this->userModel->getInsertID();

            } else {
                // Update Akun User yang Sudah Ada (Mode Edit)
                if (!$this->userModel->update($user_id, $userData)) {
                    throw new \Exception('Gagal memperbarui akun user.');
                }
            }
            
            // Tambahkan user_id yang baru/sudah ada ke data Guru
            $guruData['user_id'] = $user_id;

            // --- 3. PROSES CRUD DATA GURU (GURU TABLE) ---
            if (empty($id)) {
                // Tambah Data Guru
                if (!$this->guruModel->insert($guruData)) {
                    throw new \Exception('Gagal menambahkan data guru.');
                }
            } else {
                // Update Data Guru
                if (!$this->guruModel->update($id, $guruData)) {
                    throw new \Exception('Gagal memperbarui data guru.');
                }
            }
            
            // Transaksi berhasil
            $db->transCommit();
            $message = empty($id) ? 'Data Guru dan Akun Login berhasil ditambahkan.' : 'Data Guru dan Akun Login berhasil diperbarui.';
            session()->setFlashdata('success', $message);
            
        } catch (\Exception $e) {
            // Transaksi gagal
            $db->transRollback();
            $errorMessage = 'Gagal menyimpan data Guru. Detail: ' . $e->getMessage() . ' (Model Error: ' . json_encode($this->guruModel->errors()) . ')';
            session()->setFlashdata('error', $errorMessage);
        }

        return redirect()->to(base_url('siaponline/guru'));
    }
    
    /**
     * Aksi untuk menghapus (DELETE) data Guru dan Akun User terkait.
     */
    public function delete($id)
    {
        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            // Ambil user_id sebelum data guru dihapus
            $guru = $this->guruModel->find($id);
            if (!$guru) {
                throw new \Exception('Data Guru tidak ditemukan.');
            }
            $user_id = $guru['user_id'];

            // 1. Hapus data Guru
            if (!$this->guruModel->delete($id)) {
                throw new \Exception('Gagal menghapus data guru.');
            }

            // 2. Hapus Akun User terkait (jika ada)
            if (!empty($user_id)) {
                if (!$this->userModel->delete($user_id)) {
                    throw new \Exception('Gagal menghapus akun user terkait.');
                }
            }
            
            $db->transCommit();
            session()->setFlashdata('success', 'Data Guru dan Akun Login berhasil dihapus.');

        } catch (\Exception $e) {
            $db->transRollback();
            $errorMessage = 'Gagal menghapus data Guru. Detail: ' . $e->getMessage();
            session()->setFlashdata('error', $errorMessage);
        }

        return redirect()->to(base_url('siaponline/guru'));
    }
}