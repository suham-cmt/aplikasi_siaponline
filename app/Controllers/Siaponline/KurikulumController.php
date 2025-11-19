<?php namespace App\Controllers\Siaponline;

use App\Controllers\BaseController;
use App\Models\KurikulumModel;

class KurikulumController extends BaseController
{
    protected $kurikulumModel;

    public function __construct()
    {
        $this->kurikulumModel = new KurikulumModel();
    }

    /**
     * Tampilan utama Manajemen Kurikulum (Mata Pelajaran).
     * Rute GET: siaponline/kurikulum
     */
    public function index()
    {
        // Ambil semua data Mata Pelajaran
        $mapels = $this->kurikulumModel->findAll();

        $data = [
            'title' => 'Manajemen Kurikulum | CMT Centre Admin',
            'page_title' => 'Pengaturan Mata Pelajaran',
            'mapels' => $mapels // Kirim data ke View
        ];
        return view('siaponline/kurikulum', $data);
    }
    
    /**
     * Aksi untuk menyimpan (CREATE/UPDATE) data Mata Pelajaran.
     * Rute POST: siaponline/kurikulum/save
     */
    public function save()
    {
        $id = $this->request->getPost('id'); 
        $id_value = $id ?: ''; 
        
        // Aturan validasi
        $rules = [
            'mapel_nama' => 'required|is_unique[mapel.mapel_nama,id,'.$id_value.']', 
            'mapel_alias' => 'required|is_unique[mapel.mapel_alias,id,'.$id_value.']',
            'mapel_tingkat' => 'required|integer',
            'mapel_jam' => 'required|integer',
            'id' => 'permit_empty|integer'
        ];

        if (!$this->validate($rules)) {
            $error_detail = $this->validator->listErrors();
            session()->setFlashdata('error', 'Validasi gagal: ' . $error_detail);
            return redirect()->back()->withInput();
        }

        // Data yang akan disimpan. Mengisi default untuk field yang tidak ada di form.
        $mapelData = [
            'mapel_nama' => $this->request->getPost('mapel_nama'),
            'mapel_alias' => $this->request->getPost('mapel_alias'),
            'mapel_tingkat' => $this->request->getPost('mapel_tingkat'),
            'mapel_jam' => $this->request->getPost('mapel_jam'),
            'status_mapel' => $this->request->getPost('status_mapel'),
            // Nilai Default atau dari Form (Jika ada input Jurusan, Jenjang, dll.)
            'jurusan_id' => $this->request->getPost('jurusan_id') ?? 1, // Default 1
            'jenjang_id' => $this->request->getPost('jenjang_id') ?? 1,   // Default 1
            'kurikulum_id' => $this->request->getPost('kurikulum_id') ?? 1, // Default 1
            'lembaga_id' => 'CMT', // Ganti dengan ID Lembaga Anda
        ];

        // Pisahkan INSERT dan UPDATE secara eksplisit
        if (empty($id)) {
            // MODE TAMBAH
            if ($this->kurikulumModel->insert($mapelData)) {
                session()->setFlashdata('success', 'Mata Pelajaran berhasil ditambahkan.');
            } else {
                 session()->setFlashdata('error', 'Gagal menyimpan Mata Pelajaran. Detail DB Error: ' . json_encode($this->kurikulumModel->errors() ?: ['Unknown DB Error']));
            }
        } else {
            // MODE EDIT
            if ($this->kurikulumModel->update($id, $mapelData)) {
                session()->setFlashdata('success', 'Mata Pelajaran ID ' . $id . ' berhasil diperbarui.');
            } else {
                 session()->setFlashdata('error', 'Gagal menyimpan Mata Pelajaran. Detail DB Error: ' . json_encode($this->kurikulumModel->errors() ?: ['Unknown DB Error']));
            }
        }

        return redirect()->to(base_url('siaponline/kurikulum'));
    }
    
    /**
     * Aksi untuk menghapus (DELETE) data Mata Pelajaran.
     * Rute POST: siaponline/kurikulum/delete/{id}
     */
    public function delete($id)
    {
        if ($this->kurikulumModel->delete($id)) {
            session()->setFlashdata('success', 'Mata Pelajaran berhasil dihapus.');
        } else {
            session()->setFlashdata('error', 'Gagal menghapus Mata Pelajaran.');
        }

        return redirect()->to(base_url('siaponline/kurikulum'));
    }
}