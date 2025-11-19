<?php namespace App\Controllers\Siaponline;

use App\Controllers\BaseController;
use App\Models\UserModel;

class UserController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * Tampilan utama Manajemen Pengguna.
     * Rute GET: siaponline/users
     */
    public function index()
    {
        // Ambil semua data pengguna dari database
        $system_users = $this->userModel->findAll();
        
        $data = [
            'title' => 'Manajemen Pengguna | CMT Centre Admin',
            'page_title' => 'Manajemen Hak Akses dan Pengguna Sistem',
            'system_users' => $system_users // Kirim data ke View
        ];
        return view('siaponline/users', $data);
    }
    
    /**
     * Aksi untuk menyimpan (CREATE/UPDATE) data Pengguna.
     * Rute POST: siaponline/users/save
     */
    public function save()
    {
        // 1. Ambil ID (akan kosong jika mode Tambah) dan Password dari POST
        $id = $this->request->getPost('id'); 
        $password = $this->request->getPost('password');
        
        // Tentukan nilai ID untuk placeholder 'is_unique'
        $id_value = $id ?: ''; 
        
        $rules = [
            // PERBAIKAN: Menambahkan 'id' agar bisa digunakan sebagai placeholder di is_unique tanpa LogicException
            'id' => 'permit_empty|integer', 
            // is_unique akan mengabaikan baris dengan ID $id_value saat edit
            'email' => 'required|valid_email|is_unique[users.email,id,'.$id_value.']',
            'level' => 'required'
        ];
        
        // Tentukan aturan untuk password
        if (empty($id)) {
            // Wajib diisi saat mode Tambah
            $rules['password'] = 'required|min_length[4]'; 
        } elseif (!empty($password)) {
            // Jika password diisi saat Edit, tetap validasi minimal panjangnya
            $rules['password'] = 'min_length[4]'; 
        }

        // 2. Lakukan Validasi
        if (!$this->validate($rules)) {
            $error_detail = $this->validator->listErrors();
            session()->setFlashdata('error', 'Validasi gagal: ' . $error_detail);
            return redirect()->back()->withInput();
        }

        // 3. Kumpulkan data dasar
        $userData = [
            'email' => $this->request->getPost('email'),
            'level' => $this->request->getPost('level'),
            'status' => $this->request->getPost('status')
        ];
        
        // Hanya tambahkan password ke data jika diisi (baik mode Tambah atau Edit)
        if (!empty($password)) {
            $userData['password'] = $password; 
        }

        // 4. Lakukan penyimpanan secara eksplisit (Insert atau Update)
        $success = false;
        $message = '';
        
        if (empty($id)) {
            // MODE TAMBAH (ID kosong)
            if ($this->userModel->insert($userData)) {
                $success = true;
                $message = 'Pengguna baru berhasil ditambahkan.';
            }
        } else {
            // MODE EDIT (ID terbaca)
            // Menggunakan update($id, $userData) memastikan ID yang tepat diperbarui
            if ($this->userModel->update($id, $userData)) {
                $success = true;
                $message = 'Data Pengguna ID ' . $id . ' berhasil diperbarui.';
            }
        }

        // 5. Tangani Hasil
        if ($success) {
            session()->setFlashdata('success', $message);
        } else {
            $modelErrors = $this->userModel->errors();
            $errorMessage = 'Gagal menyimpan data Pengguna. ';
            if (!empty($modelErrors)) {
                $errorMessage .= 'Detail DB Error: ' . json_encode($modelErrors);
            } else {
                $errorMessage .= 'Periksa log server atau konfigurasi database.';
            }
            session()->setFlashdata('error', $errorMessage);
        }

        return redirect()->to(base_url('siaponline/users'));
    }
    
    /**
     * Aksi untuk menghapus (DELETE) data Pengguna.
     * Rute POST: siaponline/users/delete/{id}
     */
    public function delete($id)
    {
        if ($this->userModel->delete($id)) {
            session()->setFlashdata('success', 'Data Pengguna berhasil dihapus.');
        } else {
            session()->setFlashdata('error', 'Gagal menghapus data Pengguna.');
        }

        return redirect()->to(base_url('siaponline/users'));
    }
}