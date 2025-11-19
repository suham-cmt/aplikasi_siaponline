<?php namespace App\Controllers\Siaponline;

use App\Controllers\BaseController;
// Mengimpor semua Model dari namespace root 'App\Models'
use App\Models\JadwalModel; 
use App\Models\KelasModel; 
use App\Models\MapelModel; 
use App\Models\GuruModel; 
use App\Models\AbsensiModel; // PENTING: Import AbsensiModel

class JadwalController extends BaseController
{
    protected $jadwalModel;
    protected $kelasModel;
    protected $mapelModel; 
    protected $guruModel;
    protected $absensiModel; // Deklarasi Absensi Model
    protected $timezone = 'Asia/Jakarta'; // Zona Waktu Lokal

    public function __construct()
    {
        $this->jadwalModel = new JadwalModel();
        $this->kelasModel = new KelasModel();
        $this->mapelModel = new MapelModel(); 
        $this->guruModel = new GuruModel();
        $this->absensiModel = new AbsensiModel(); // Inisialisasi Absensi Model
        
        // PENTING: Set zona waktu
        date_default_timezone_set($this->timezone);
    }
    
    /**
     * Helper: Mengkonversi nama hari Inggris ke Indonesia
     */
    protected function getIndonesianDayName(string $englishDay)
    {
        $days = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu',
        ];
        return $days[$englishDay] ?? 'Hari Tidak Dikenal';
    }


    /**
     * Menampilkan daftar semua jadwal pelajaran (Tampilan Default/CRUD)
     */
    public function index()
    {
        $data = [
            'title' => 'Manajemen Jadwal Pelajaran',
            'page_title' => 'Manajemen Jadwal',
            'active_tab' => 'crud',
            // Variabel untuk CRUD (Diisi penuh)
            'jadwal' => $this->jadwalModel->getAllWithDetails(), 
            'kelas' => $this->kelasModel->findAll(),
            'mapel' => $this->mapelModel->findAll(), 
            'guru' => $this->guruModel->findAll(),
            'hari' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'],
        ];

        return view('siaponline/jadwal/index', $data);
    }
    
    /**
     * Menampilkan Jadwal Harian (Matriks) untuk hari ini.
     * Rute: siaponline/jadwal/harian
     */
    public function jadwalHarian()
    {
        $englishDay = date('l'); // 'Monday', 'Tuesday', ...
        $todayIndonesian = $this->getIndonesianDayName($englishDay);
        
        // 1. Ambil semua jadwal untuk hari ini
        $all_jadwal = $this->jadwalModel->getAllWithDetailsByDay($todayIndonesian);
        
        // 2. Ambil semua kelas aktif
        $all_kelas = $this->kelasModel->where('status', 'Aktif')->findAll();
        
        // 3. Kelompokkan jadwal ke dalam struktur Matriks [Kelas ID][Jam Mulai] = Data Jadwal
        $jadwal_matriks = [];
        $jam_unique = []; // Untuk menentukan kolom (Jam ke-1, Jam ke-2, dst.)

        foreach ($all_jadwal as $j) {
            $kelas_id = $j['kelas_id'];
            $jam_mulai = substr($j['jam_mulai'], 0, 5);
            
            // Simpan jadwal
            $jadwal_matriks[$kelas_id][$jam_mulai] = $j;
            
            // Kumpulkan daftar jam unik
            if (!in_array($jam_mulai, $jam_unique)) {
                $jam_unique[] = $jam_mulai;
            }
        }
        
        // Urutkan jam unik secara kronologis
        sort($jam_unique);
        
        $data = [
            'title' => 'Jadwal Harian (' . $todayIndonesian . ')',
            'page_title' => 'Jadwal Harian Matriks',
            'active_tab' => 'harian',
            
            'today' => $todayIndonesian,
            'all_kelas' => $all_kelas,
            'jam_unique' => $jam_unique,
            'jadwal_matriks' => $jadwal_matriks,
            
            // Variabel kosong untuk mencegah error pada modal CRUD yang tersembunyi
            'kelas' => [],
            'mapel' => [],
            'guru' => [],
            'hari' => [],
            'hari_list' => [], // Tambahkan agar konsisten
        ];
        
        return view('siaponline/jadwal/index', $data);
    }
    
    /**
     * Menampilkan jadwal yang dikelompokkan berdasarkan Kelas.
     * Rute: siaponline/jadwal/perkelas
     */
    public function jadwalPerKelas()
    {
        // ... (Fungsi ini tidak berubah, hanya ditambahkan 'harian' ke active_tab)
        // ... (Kode yang sama seperti sebelumnya)
        
        $all_jadwal = $this->jadwalModel->getAllWithDetails();
        $grouped_jadwal = [];

        foreach ($all_jadwal as $j) {
            $key = $j['nama_kelas'];
            if (!isset($grouped_jadwal[$key])) {
                $grouped_jadwal[$key] = [
                    'nama_kelas' => $key,
                    'tingkat' => $j['tingkat'] ?? 'N/A',
                    'jadwal_hari' => []
                ];
            }
            $grouped_jadwal[$key]['jadwal_hari'][$j['hari']][] = $j;
        }

        $data = [
            'title' => 'Jadwal Pelajaran per Kelas',
            'page_title' => 'Laporan Jadwal',
            'active_tab' => 'perkelas',
            'grouped_jadwal' => $grouped_jadwal,
            'hari_list' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'],
            'kelas' => [],
            'mapel' => [],
            'guru' => [],
            'hari' => [],
        ];

        return view('siaponline/jadwal/index', $data);
    }

    /**
     * Menampilkan jadwal yang dikelompokkan berdasarkan Guru.
     * Rute: siaponline/jadwal/perguru
     */
    public function jadwalPerGuru()
        {
        // ... (Fungsi ini tidak berubah, hanya ditambahkan 'harian' ke active_tab)
        // ... (Kode yang sama seperti sebelumnya)
        
        $all_jadwal = $this->jadwalModel->getAllWithDetails();
        $grouped_jadwal = [];

        foreach ($all_jadwal as $j) {
            $key = $j['nama_guru'];
            if (!isset($grouped_jadwal[$key])) {
                $grouped_jadwal[$key] = [
                    'nama_guru' => $key,
                    'guru_id' => $j['guru_id'],
                    'jadwal_hari' => []
                ];
            }
            $grouped_jadwal[$key]['jadwal_hari'][$j['hari']][] = $j;
        }

        $data = [
            'title' => 'Jadwal Pelajaran per Guru',
            'page_title' => 'Laporan Jadwal',
            'active_tab' => 'perguru',
            'grouped_jadwal' => $grouped_jadwal,
            'hari_list' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'],
            'kelas' => [],
            'mapel' => [],
            'guru' => [],
            'hari' => [],
        ];

        return view('siaponline/jadwal/index', $data);
    }
    
    // ... (Fungsi save dan delete tetap sama)
    public function save()
    {
        $id = $this->request->getPost('id');
        
        $data = [
            'kelas_id' => $this->request->getPost('kelas_id'),
            'mapel_id' => $this->request->getPost('mapel_id'),
            'guru_id' => $this->request->getPost('guru_id'),
            'hari' => $this->request->getPost('hari'),
            'jam_mulai' => $this->request->getPost('jam_mulai'),
            'jam_selesai' => $this->request->getPost('jam_selesai'),
        ];
        
        // --- VALIDASI AWAL: JAM MULAI VS JAM SELESAI ---
        if (strtotime($data['jam_mulai']) >= strtotime($data['jam_selesai'])) {
            session()->setFlashdata('error', 'Jam Mulai harus lebih awal dari Jam Selesai.');
            return redirect()->to('/siaponline/jadwal')->withInput();
        }

        // --- VALIDASI BENTROK JADWAL (CORE LOGIC) ---
        
        // Buat query dasar untuk pengecekan bentrok
        $db = \Config\Database::connect();
        $builder = $db->table('jadwal');
        
        // Kondisi Dasar: Hari harus sama
        $builder->where('hari', $data['hari']);
        
        // Kecualikan ID saat mode EDIT
        if (!empty($id)) {
            $builder->where('id !=', $id);
        }

        // Kondisi Bentrok Waktu: Jadwal baru beririsan dengan jadwal yang sudah ada
        // (Awal jadwal baru harus sebelum akhir jadwal lama) AND (Akhir jadwal baru harus setelah awal jadwal lama)
        $builder->where("((jam_mulai < '{$data['jam_selesai']}') AND (jam_selesai > '{$data['jam_mulai']}'))");

        // 1. Pengecekan Bentrok Kelas
        $bentrok_kelas = clone $builder; // Clone builder agar query bentrok kelas tidak tercampur
        $bentrok_kelas->where('kelas_id', $data['kelas_id']);
        
        if ($bentrok_kelas->countAllResults() > 0) {
            session()->setFlashdata('error', "Gagal menyimpan! Kelas {$data['kelas_id']} sudah memiliki jadwal yang bentrok pada hari {$data['hari']} di jam tersebut.");
            return redirect()->to('/siaponline/jadwal')->withInput();
        }
        
        // 2. Pengecekan Bentrok Guru
        $bentrok_guru = $builder; // Gunakan builder yang sudah memiliki kondisi Hari dan Waktu
        $bentrok_guru->where('guru_id', $data['guru_id']);

        if ($bentrok_guru->countAllResults() > 0) {
            session()->setFlashdata('error', "Gagal menyimpan! Guru {$data['guru_id']} sudah mengajar di kelas lain pada hari {$data['hari']} di jam tersebut.");
            return redirect()->to('/siaponline/jadwal')->withInput();
        }
        
        // --- SIMPAN DATA JIKA TIDAK ADA BENTROK ---

        if ($id) {
            // Edit data
            $this->jadwalModel->update($id, $data);
            session()->setFlashdata('success', 'Data Jadwal berhasil diubah.');
        } else {
            // Tambah data
            $this->jadwalModel->insert($data);
            session()->setFlashdata('success', 'Data Jadwal baru berhasil ditambahkan.');
        }

        return redirect()->to('/siaponline/jadwal');
    }

    /**
     * Menghapus data Jadwal
     */
	public function delete($id)
    {
        // 1. Cek apakah ada data Absensi yang terkait dengan Jadwal ini
        $absensi_count = $this->absensiModel
                              ->where('jadwal_id', $id)
                              ->countAllResults();

        if ($absensi_count > 0) {
            // Jika ada data absensi terkait, blokir penghapusan dan beri peringatan
            session()->setFlashdata('error', "Gagal menghapus Jadwal ID {$id}. Data ini sudah digunakan dalam {$absensi_count} catatan Absensi. Harap hapus data Absensi terkait terlebih dahulu.");
            return redirect()->to('/siaponline/jadwal');
        }

        // 2. Jika tidak ada data Absensi terkait, lanjutkan penghapusan
        try {
            if ($this->jadwalModel->delete($id)) {
                session()->setFlashdata('success', 'Data Jadwal ID ' . $id . ' berhasil dihapus.');
            } else {
                // Ini akan terjadi jika ID tidak ditemukan atau masalah DB non-FK
                session()->setFlashdata('error', 'Gagal menghapus data Jadwal. Data mungkin tidak ditemukan.');
            }
        } catch (\Exception $e) {
            // Tangkap exception lain (seperti jika ada FK lain yang belum teridentifikasi)
            session()->setFlashdata('error', 'Terjadi kesalahan sistem saat menghapus Jadwal. Detail: ' . $e->getMessage());
        }
        
        return redirect()->to('/siaponline/jadwal');
    }
}