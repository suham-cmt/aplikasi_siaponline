<?php namespace App\Controllers\Siaponline;

use App\Controllers\BaseController;
use App\Models\JadwalModel; 
use App\Models\KelasModel; 
use App\Models\MapelModel; 
use App\Models\GuruModel; 
use App\Models\AbsensiModel; 
use App\Models\SiswaModel; 
use App\Models\UserModel;

class AbsensiController extends BaseController
{
    protected $jadwalModel;
    protected $absensiModel; 
    protected $siswaModel;
    protected $guruModel;
    protected $kelasModel; // PENTING: Tambahkan KelasModel
    protected $timezone = 'Asia/Jakarta';

    public function __construct()
    {
        $this->jadwalModel = new JadwalModel();
        $this->absensiModel = new AbsensiModel();
        $this->siswaModel = new SiswaModel();
        $this->guruModel = new GuruModel();
        $this->kelasModel = new KelasModel(); // Inisialisasi KelasModel
        
        date_default_timezone_set($this->timezone);
    }
    
    /**
     * Menampilkan daftar jadwal untuk hari ini, HANYA SESUAI GURU YANG LOGIN.
     */
    public function index()
    {
        $current_user_id = session()->get('user_id'); 
        $user_level = session()->get('user_level');

        // 1. Dapatkan Guru ID berdasarkan User ID yang login
        $guru = $this->guruModel->where('user_id', $current_user_id)->first();
        $guru_id = $guru['id'] ?? null;
        
        // Cek jika user_level adalah 'Guru' tetapi tidak ditemukan di tabel Guru
        if ($user_level === 'Guru' && !$guru_id) {
            session()->setFlashdata('error', 'Akses ditolak. Akun Guru Anda belum terhubung dengan data kepegawaian.');
            return redirect()->to(base_url('dashboard'));
        }
        
        $hariIni = date('N'); 
        $today_date = date('Y-m-d'); 
        $today_indo = $this->getNamaHari($hariIni);
        
        // 2. Query Jadwal: Filter berdasarkan Hari (untuk Admin/Umum) ATAU Hari + Guru ID (untuk Guru)
        $query = $this->jadwalModel
            ->select('jadwal.*, kelas.nama_kelas, mapel.mapel_nama, mapel.mapel_alias, guru.nama AS nama_guru') 
            ->join('kelas', 'kelas.id = jadwal.kelas_id')
            ->join('mapel', 'mapel.id = jadwal.mapel_id')
            ->join('guru', 'guru.id = jadwal.guru_id')
            ->where('jadwal.hari', $today_indo); // Hari selalu di-filter

        // FIX: HANYA FILTER GURU ID JIKA USERNYA ADALAH GURU (atau bukan Admin)
        if ($user_level === 'Guru') {
             if ($guru_id) {
                $query->where('jadwal.guru_id', $guru_id);
             } else {
                 // Jika level guru tapi id tidak ketemu, return empty
                 $jadwalHariIni = []; 
                 $data = [
                    'title' => 'Absensi Harian',
                    'jadwal' => $jadwalHariIni,
                    'today_indo' => $today_indo, 
                    'today_date' => $today_date,
                    'error_message' => 'Anda tidak memiliki jadwal mengajar hari ini atau akun Anda belum dihubungkan ke data Guru.',
                ];
                return view('siaponline/absensi/index', $data);
             }
        }
        
        $jadwalHariIni = $query->orderBy('jadwal.jam_mulai', 'ASC')->findAll();

        // 3. Hitung status absensi
        foreach ($jadwalHariIni as $key => $jadwal) {
             $absensi_count = $this->absensiModel
                                  ->where('jadwal_id', $jadwal['id'])
                                  ->where('tanggal', $today_date)
                                  ->countAllResults();
            $jadwalHariIni[$key]['sudah_absen'] = ($absensi_count > 0);
        }

        $data = [
            'title' => 'Absensi Harian',
            'jadwal' => $jadwalHariIni,
            'today_indo' => $today_indo, 
            'today_date' => $today_date,
        ];

        return view('siaponline/absensi/index', $data);
    }

    /**
     * Menampilkan formulir absensi untuk jadwal tertentu
     * Rute: siaponline/absensi/create/{jadwal_id}
     */
    public function create($jadwal_id)
    {
        $today_date = date('Y-m-d'); // Tanggal hari ini
        
        // 1. Ambil detail Jadwal
        $jadwal = $this->jadwalModel
            ->select('jadwal.*, kelas.nama_kelas, mapel.mapel_nama, mapel.mapel_alias, guru.nama AS nama_guru')
            ->join('kelas', 'kelas.id = jadwal.kelas_id')
            ->join('mapel', 'mapel.id = jadwal.mapel_id')
            ->join('guru', 'guru.id = jadwal.guru_id')
            ->find($jadwal_id);

        if (!$jadwal) {
            session()->setFlashdata('error', 'Jadwal tidak ditemukan.');
            return redirect()->to('/siaponline/absensi');
        }

        // 2. Ambil semua Siswa di Kelas tersebut
        $siswaList = $this->siswaModel
            ->where('kelas', $jadwal['nama_kelas'])
            ->orderBy('nama', 'ASC')
            ->findAll();

        // 3. Cek apakah absensi untuk jadwal ini pada hari ini sudah ada
        $existing_absensi = $this->absensiModel
            ->where('jadwal_id', $jadwal_id)
            ->where('tanggal', $today_date)
            ->findAll();

        $absensi_map = [];
        foreach ($existing_absensi as $abs) {
            $absensi_map[$abs['siswa_id']] = $abs;
        }
        
        $data = [
            'title' => 'Input Absensi',
            'jadwal' => $jadwal,
            'students' => $siswaList,
            'absensi_map' => $absensi_map,
            'today_date' => $today_date,
            'kelas_id_for_save' => $jadwal['kelas_id'], 
            'status_options' => ['Hadir', 'Sakit', 'Izin', 'Alpa', 'Terlambat']
        ];

        return view('siaponline/absensi/form', $data);
    }

    /**
     * Menyimpan atau memperbarui data absensi
     */
    public function save($jadwal_id)
    {
        $postData = $this->request->getPost();
        $siswaStatus = $postData['absensi'] ?? []; 
        $tanggalAbsen = $postData['tanggal'];
        $kelas_id = $postData['kelas_id'];
        
        $current_user_id = session()->get('user_id');
        $guru = $this->guruModel->where('user_id', $current_user_id)->first();
        $guru_id = $guru['id'] ?? $current_user_id; // Jika tidak ketemu di tabel guru, fallback ke user_id

        if (empty($siswaStatus) || empty($jadwal_id)) {
            session()->setFlashdata('error', 'Data absensi tidak lengkap.');
            return redirect()->back();
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            foreach ($siswaStatus as $siswa_id => $data) {
                
                // Cari apakah absensi sudah ada (untuk update)
                $existing = $this->absensiModel
                                 ->where('jadwal_id', $jadwal_id)
                                 ->where('siswa_id', $siswa_id)
                                 ->where('tanggal', $tanggalAbsen)
                                 ->first();
                
                $record = [
                    'jadwal_id' => $jadwal_id,
                    'siswa_id' => $siswa_id,
                    'guru_id' => $guru_id,
                    'kelas_id' => $kelas_id, 
                    'tanggal' => $tanggalAbsen,
                    'status' => $data['status'],
                    'keterangan' => $data['keterangan'] ?? null,
                ];

                if ($existing) {
                    // Update
                    $this->absensiModel->update($existing['id'], $record);
                } else {
                    // Insert
                    $this->absensiModel->insert($record);
                }
            }

            $db->transCommit();
            session()->setFlashdata('success', 'Absensi untuk Jadwal ini berhasil disimpan.');
        } catch (\Exception $e) {
            $db->transRollback();
            session()->setFlashdata('error', 'Gagal menyimpan absensi: ' . $e->getMessage());
        }

        return redirect()->to(base_url('siaponline/absensi'));
    }
    
    /**
     * Menampilkan detail absensi berdasarkan jadwal dan tanggal.
     */
    public function detail($jadwal_id, $tanggal = null)
    {
        // FIX: Fungsi detail ini tidak dipanggil di rute saat ini, tapi kita biarkan dulu.
        $tanggal_filter = $tanggal ?? date('Y-m-d');
        
        // 1. Ambil detail Jadwal
        $jadwal = $this->jadwalModel
            // FIX: Menggunakan mapel.mapel_nama dan guru.nama
            ->select('jadwal.*, kelas.nama_kelas, mapel.mapel_nama, guru.nama AS nama_guru')
            ->join('kelas', 'kelas.id = jadwal.kelas_id')
            ->join('mapel', 'mapel.id = jadwal.mapel_id')
            ->join('guru', 'guru.id = jadwal.guru_id')
            ->find($jadwal_id);

        if (!$jadwal) {
            session()->setFlashdata('error', 'Jadwal tidak ditemukan.');
            return redirect()->to('/siaponline/absensi');
        }

        // 2. Ambil detail absensi untuk jadwal dan tanggal tersebut
        $absensiDetail = $this->absensiModel
            // FIX: Asumsi kolom siswa adalah 'nama' bukan 'nama_siswa'
            ->select('absensi.*, siswa.nama AS nama_siswa, siswa.nis') 
            ->join('siswa', 'siswa.id = absensi.siswa_id')
            ->where('absensi.jadwal_id', $jadwal_id)
            ->where('absensi.tanggal', $tanggal_filter)
            ->orderBy('siswa.nama', 'ASC')
            ->findAll();

        $data = [
            'title' => 'Detail Absensi',
            'jadwal' => $jadwal,
            'absensiDetail' => $absensiDetail,
            'tanggal' => $tanggal_filter,
            'can_edit' => ($tanggal_filter == date('Y-m-d')), // Hanya bisa diedit jika hari ini
        ];

        return view('siaponline/absensi/detail', $data);
    }


    public function rekapAbsensi()
    {
        $bulan_tahun_default = date('m-Y'); // Default bulan ini

        $selected_kelas = $this->request->getGet('kelas') ?? null;
        $selected_periode = $this->request->getGet('periode') ?? $bulan_tahun_default;

        $rekap_data = [];
        $total_pelajaran = 0;

        // Ambil semua data Kelas untuk dropdown
        $kelas_list = $this->kelasModel->orderBy('tingkat', 'ASC')->findAll();

        if ($selected_kelas && $selected_periode) {
            
            // 1. Ambil nama kelas dari ID yang dipilih (Asumsi Anda menggunakan ID Kelas untuk filter)
            // Namun, karena SiswaModel menggunakan NAMA KELAS (string), kita perlu konversi ID ke Nama Kelas
            $kelas_row = $this->kelasModel->find($selected_kelas);
            $nama_kelas = $kelas_row['nama_kelas'] ?? null;
            
            if ($nama_kelas) {
                // 2. Ambil Rekap Absensi
                $rekap_data = $this->absensiModel->getRekapAbsensi($nama_kelas, $selected_periode);
                
                // 3. Hitung Total Pelajaran
                $total_record = $this->absensiModel->getTotalPelajaran($nama_kelas, $selected_periode);
                $total_pelajaran = $total_record['total_pelajaran'] ?? 0;
            }
        }
        
        $data = [
            'title' => 'Laporan Rekap Absensi',
            'page_title' => 'Rekapitulasi Kehadiran Siswa',
            'kelas_list' => $kelas_list,
            'selected_kelas' => $selected_kelas,
            'selected_periode' => $selected_periode,
            'rekap_data' => $rekap_data,
            'total_pelajaran' => $total_pelajaran,
            'status_cols' => ['total_hadir', 'total_sakit', 'total_izin', 'total_alpa', 'total_terlambat'],
        ];

        return view('siaponline/absensi/rekap', $data);
    }
    
    // Helper untuk mendapatkan nama hari dari angka (1=Senin)
    private function getNamaHari($hariAngka)
    {
        $namaHari = [
            1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 
            5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'
        ];
        return $namaHari[$hariAngka] ?? 'Tidak Diketahui';
    }

}