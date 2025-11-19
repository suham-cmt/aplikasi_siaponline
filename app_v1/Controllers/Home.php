<?php namespace App\Controllers;

use App\Models\UserModel; // Import UserModel

class Home extends BaseController
{
    /**
     * Memuat halaman Login.
     */
    public function index()
    {
        // Jika user sudah login, arahkan ke dashboard yang sesuai
        if (session()->get('isLoggedIn')) {
            $level = session()->get('user_level');
            // FIX: Arahkan level 'Siswa' ke portal mereka
            if ($level == 'Siswa') { 
                return redirect()->to(base_url('siaponline/portalortu'));
            }
            // Untuk Admin/Guru/Kepsek/Keuangan
            return redirect()->to(base_url('dashboard'));
        }
        
        return view('auth/login', ['title' => 'Login']);
    }

    /**
     * Memuat halaman Dashboard.
     */
    public function dashboard()
    {
        // Tambahkan cek level untuk mencegah user non-admin/non-internal mengakses dashboard utama
        $level = session()->get('user_level');
        // FIX: Arahkan level 'Siswa' ke portal mereka
        if ($level == 'Siswa') {
            return redirect()->to(base_url('siaponline/portalortu'));
        }

        $data = [
            'title' => 'Dashboard | CMT Centre Admin',
            'page_title' => 'Dashboard Proyek & Klien'
        ];
        
        return view('dashboard', $data);
    }
    
    // Logika autentikasi login yang sudah diperbaiki
    public function loginAction()
    {
        $session = session();
        $userModel = new UserModel();

        $email = $this->request->getPost('email');
        $password_input = $this->request->getPost('password');

        // 1. Cari pengguna berdasarkan email
        $user = $userModel->where('email', $email)->first();

        if ($user) {
            // 2. Verifikasi Password: Gunakan password_verify()
            if (password_verify($password_input, $user['password'])) { 
                $ses_data = [
                    'user_id'       => $user['id'],
                    'user_email'    => $user['email'],
                    'user_level'    => $user['level'],
                    'isLoggedIn'    => TRUE
                ];
                $session->set($ses_data);
                
                // --- FIX REDIRECT LOOP: Arahkan berdasarkan Level ---
                if ($user['level'] == 'Siswa') { // FIX: Cek Level Siswa
                    return redirect()->to(base_url('siaponline/portalortu'));
                }
                
                // Default redirect untuk Admin, Guru, dll.
                return redirect()->to(base_url('dashboard')); 

            } else {
                // Password salah
                $session->setFlashdata('error', 'Email atau Password salah.');
                return redirect()->back();
            }
        } else {
            // User tidak ditemukan
            $session->setFlashdata('error', 'Email tidak terdaftar.');
            return redirect()->back();
        }
    }

    /**
     * Aksi Logout.
     */
    public function logout()
    {
        $session = session();
        $session->destroy(); // Hapus semua sesi
        
        return redirect()->to(base_url('login'));
    }
}