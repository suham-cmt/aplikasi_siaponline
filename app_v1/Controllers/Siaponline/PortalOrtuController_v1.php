<?php namespace App\Controllers\Siaponline;

use App\Controllers\BaseController;
use App\Models\SiswaModel;
// TIDAK PERLU MEMANGGIL UserModel di sini karena kita hanya butuh data Siswa

class PortalOrtuController extends BaseController
{
    protected $siswaModel;

    public function __construct()
    {
        $this->siswaModel = new SiswaModel();
    }

    /**
     * Tampilan utama Portal Orang Tua.
     * Menampilkan data siswa yang terhubung dengan akun user yang sedang login.
     * Rute GET: siaponline/portalortu
     */
    public function index()
    {
        // Ambil user ID dari sesi yang sedang login
        $current_user_id = session()->get('user_id');

        if (!$current_user_id) {
            // Ini seharusnya dicegah oleh filter 'auth:Siswa' di router, tapi ini adalah fallback
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu.');
        }

        // Cari data siswa yang memiliki user_id yang sama dengan user yang sedang login
        $siswa = $this->siswaModel
                       ->select('siswa.*, users.email') // Ambil email dari users untuk display
                       ->join('users', 'users.id = siswa.user_id', 'left')
                       ->where('siswa.user_id', $current_user_id)
                       ->first();

        // Data Simulasi (Nilai dan Absensi)
        // Data ini diperlukan oleh View agar tampilan nilai dan absensi tidak kosong
        $kehadiran_bulan_ini = [
            'Hadir' => 18, 
            'Sakit' => 1,
            'Izin' => 0,
            'Alpa' => 1,
        ];
        
        $student_grades = [
            ['mapel' => 'Matematika', 'nilai' => 85, 'guru' => 'Budi Sudarsono'],
            ['mapel' => 'Bahasa Inggris', 'nilai' => 92, 'guru' => 'Siti Aisyah'],
            ['mapel' => 'Kimia', 'nilai' => 78, 'guru' => 'Rina Wijaya'],
            ['mapel' => 'Sejarah', 'nilai' => 88, 'guru' => 'Dedy Corbuzier'],
        ];


        // Siapkan data untuk dikirim ke View
        $data = [
            'title' => 'Portal Orang Tua | CMT Centre',
            'page_title' => 'Informasi Siswa',
            'siswa' => $siswa, 
            'kehadiran_bulan_ini' => $kehadiran_bulan_ini,
            'student_grades' => $student_grades,
        ];

        return view('siaponline/portalortu', $data);
    }
}