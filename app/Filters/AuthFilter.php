<?php namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    /**
     * Logika sebelum eksekusi Controller.
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        // 1. Cek Autentikasi
        if (! $session->get('isLoggedIn')) {
            // Jika belum login, arahkan ke halaman login
            $session->setFlashdata('error', 'Anda harus login untuk mengakses halaman ini.');
            return redirect()->to(base_url('login'));
        }

        // 2. Cek Otorisasi (Jika ada argumen level yang ditentukan)
        if (! empty($arguments)) {
            $requiredLevels = $arguments;
            $userLevel = $session->get('user_level');

            if (! in_array($userLevel, $requiredLevels)) {
                // Jika level user tidak termasuk dalam level yang diizinkan
                $session->setFlashdata('error', 'Anda tidak memiliki hak akses untuk modul ini (Level: ' . $userLevel . ').');
                return redirect()->to(base_url('dashboard'));
            }
        }
        
        // CATATAN: Pengecekan status (Aktif/Tidak Aktif) bisa ditambahkan di sini.
    }

    /**
     * Logika setelah eksekusi Controller (tidak digunakan di sini).
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // ...
    }
}