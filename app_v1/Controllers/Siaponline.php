<?php namespace App\Controllers;

use App\Controllers\BaseController;
// Model dihilangkan karena CRUD sudah dipecah ke Controller lain

class Siaponline extends BaseController
{
    // Model tidak perlu diinisialisasi di sini lagi
    public function __construct()
    {
        if (!session()->get('isLoggedIn')) {
            // ...
        }
    }

    /**
     * Dashboard Modul SIAK
     */
    public function index()
    {
        $data = [
            'title' => 'Dashboard SIAK | CMT Centre Admin',
            'page_title' => 'Dashboard Modul SIAK (Siap Online)'
        ];
        return view('siaponline/dashboard', $data);
    }

    // =========================================================================
    // MODUL LAINNYA (NON-CRUD DATA)
    // =========================================================================

    // Fungsi users, guru, dan siswa telah dipindahkan ke Controller masing-masing.

    public function kurikulum()
    {
        // Data mock untuk Kurikulum (hanya untuk tampilan)
        $data = [
            'title' => 'Manajemen Kurikulum | CMT Centre Admin',
            'page_title' => 'Manajemen Kurikulum & Jadwal Pelajaran',
            'current_curriculum' => 'K-13 Revisi 2018',
            'classes' => ['X MIPA 1', 'XI IPS 2', 'XII BAHASA'],
            'schedule' => [
                ['hari' => 'Senin', 'jadwal' => [['jam' => '07:00-08:30', 'mapel' => 'Matematika', 'kelas' => 'X MIPA 1', 'guru' => 'Bambang S.'], ['jam' => '08:30-10:00', 'mapel' => 'Informatika', 'kelas' => 'XI IPS 2', 'guru' => 'Irna W.']]],
                ['hari' => 'Selasa', 'jadwal' => [['jam' => '07:00-08:30', 'mapel' => 'Fisika', 'kelas' => 'X MIPA 1', 'guru' => 'Bambang S.'], ['jam' => '08:30-10:00', 'mapel' => 'Sejarah', 'kelas' => 'XI IPS 2', 'guru' => 'Sari D.']]],
            ]
        ];
        return view('siaponline/kurikulum', $data);
    }

    public function absensi()
    {
        $data = [
            'title' => 'Manajemen Absensi | CMT Centre Admin',
            'page_title' => 'Manajemen Absensi (Kehadiran Siswa)',
            'classes' => ['X MIPA 1', 'XI IPS 2', 'XII BAHASA'],
            'daily_records' => [
                ['kelas' => 'X MIPA 1', 'hadir' => 30, 'izin' => 1, 'sakit' => 0, 'alpa' => 2, 'guru' => 'Bambang S.'],
                ['kelas' => 'XI IPS 2', 'hadir' => 32, 'izin' => 0, 'sakit' => 2, 'alpa' => 0, 'guru' => 'Sari D.'],
            ]
        ];
        return view('siaponline/absensi', $data);
    }

    public function nilai()
    {
        $data = [
            'title' => 'Input Nilai & Rapor | CMT Centre Admin',
            'page_title' => 'Input Nilai dan Rapor Siswa',
            'classes' => ['X MIPA 1', 'XI IPS 2', 'XII BAHASA'],
            'subjects' => [
                ['kode' => 'INF', 'nama' => 'Informatika', 'guru' => 'Dr. Irna Widyanti, M.T.'],
                ['kode' => 'MTK', 'nama' => 'Matematika Wajib', 'guru' => 'Bambang Susilo, S.Pd.'],
            ]
        ];
        return view('siaponline/nilai', $data);
    }

    public function keuangan()
    {
        $data = [
            'title' => 'Manajemen Keuangan | CMT Centre Admin',
            'page_title' => 'Manajemen Keuangan dan Pembayaran SPP',
            'recent_transactions' => [
                ['tanggal' => '2024-10-25', 'nama' => 'Ahmad Rizki', 'kelas' => 'X MIPA 1', 'jenis' => 'SPP Oktober', 'jumlah' => 450000, 'status' => 'Lunas'],
                ['tanggal' => '2024-10-24', 'nama' => 'Bunga Citra', 'kelas' => 'XI IPS 2', 'jenis' => 'SPP Oktober', 'jumlah' => 450000, 'status' => 'Lunas'],
                ['tanggal' => '2024-10-20', 'nama' => 'Doni Setiawan', 'kelas' => 'X MIPA 1', 'jenis' => 'SPP September', 'jumlah' => 450000, 'status' => 'Tertunda'],
            ]
        ];
        return view('siaponline/keuangan', $data);
    }

    public function portalortu()
    {
        // PERBAIKAN: Data Kehadiran
        $data = [
            'title' => 'Portal Orang Tua | CMT Centre Admin',
            'page_title' => 'Portal Orang Tua Siswa (Simulasi)',
            'student_profile' => [
                'nama' => 'Bunga Citra', 'nis' => '1002', 'kelas' => 'XI IPS 2', 'wali' => 'Dr. Irna Widyanti', 'status_keuangan' => 'Lunas (Oktober)'],
            'student_grades' => [
                ['mapel' => 'Matematika', 'nilai' => 85, 'guru' => 'Bambang Susilo'],
                ['mapel' => 'Informatika', 'nilai' => 92, 'guru' => 'Dr. Irna Widyanti'],
                ['mapel' => 'Sejarah', 'nilai' => 78, 'guru' => 'Sari Dewi'],
            ],
            // Data ini sekarang berada di level $data
            'kehadiran_bulan_ini' => ['Hadir' => 18, 'Sakit' => 1, 'Izin' => 0, 'Alpa' => 2]
        ];
        return view('siaponline/portalortu', $data);
    }

    public function portalguru()
    {
        $data = [
            'title' => 'Portal Guru | CMT Centre Admin',
            'page_title' => 'Portal Khusus Guru',
            'teacher_info' => [
                'nama' => 'Dr. Irna Widyanti, M.T.', 'nip' => '198009082005012003', 'bidang' => 'Informatika', 'kelas_wali' => 'XI MIPA 1', 'email' => 'irna.w@sekolah.edu'
            ],
            'current_schedule' => [
                ['waktu' => '07:00-08:30', 'mapel' => 'Informatika', 'kelas' => 'XI IPS 2', 'status' => 'Mengajar'],
                ['waktu' => '10:00-11:30', 'mapel' => 'Matematika', 'kelas' => 'X MIPA 1', 'status' => 'Istirahat'],
            ],
            'tasks' => [
                ['tugas' => 'Input Nilai Harian', 'kelas' => 'XI IPS 2', 'status' => 'Urgent'],
                ['tugas' => 'Pemeriksaan Tugas', 'kelas' => 'X MIPA 1', 'status' => 'Pending'],
                ['tugas' => 'Rapat Koordinasi', 'kelas' => 'Semua', 'status' => 'Selesai'],
            ]
        ];
        return view('siaponline/portalguru', $data);
    }
}