<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\LaporanModel;
use App\Models\LaporanFileModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Laporan extends BaseController
{
    protected $laporanModel;
    protected $fileModel;

    public function __construct()
    {
        $this->laporanModel = new LaporanModel();
        $this->fileModel    = new LaporanFileModel();
    }

    // ===============================
    // ADMIN - LIHAT SEMUA
    // URL: /admin/kinerja
    // ===============================
    public function adminIndex()
    {
        if (!session()->get('login') || session()->get('role') !== 'admin') {
            return redirect()->to('/');
        }

        $laporanQuery = $this->laporanModel
            ->select('laporan.*, users.nama, users.divisi')
            ->join('users', 'users.id = laporan.user_id', 'left');

        // ===========================
        // Filter tanggal
        // ===========================
        $tanggal = $this->request->getGet('tanggal');
        if ($tanggal) {
            $laporanQuery->where('laporan.tanggal', $tanggal);
        }

        // ===========================
        // Filter divisi
        // ===========================
        $divisi = $this->request->getGet('divisi');
        if ($divisi) {
            $laporanQuery->where('users.divisi', $divisi);
        }

        $data['laporan'] = $laporanQuery
            ->orderBy('laporan.id', 'DESC')
            ->findAll();

        return view('admin/kinerja', $data);
    }


    // ===============================
    // USER - LIHAT MILIKNYA
    // URL: /user/kinerja
    // ===============================
    public function userIndex()
    {
        if (!session()->get('login') || session()->get('role') !== 'user') {
            return redirect()->to('/');
        }

        $userId = session()->get('id');

        // Ambil filter dari GET
        $filterBulan = $this->request->getGet('bulan') ?? date('n'); // default bulan sekarang
        $filterTahun = $this->request->getGet('tahun') ?? date('Y'); // default tahun sekarang

        $query = $this->laporanModel
                    ->where('user_id', $userId);

        // Filter Bulan
        if (!empty($filterBulan)) {
            $query->where('MONTH(tanggal)', $filterBulan);
        }

        // Filter Tahun
        if (!empty($filterTahun)) {
            $query->where('YEAR(tanggal)', $filterTahun);
        }

        // Kirim ke view
        $data['filterBulan'] = $filterBulan;
        $data['filterTahun'] = $filterTahun;

        $userId = session()->get('id');

        $data['laporan'] = $this->laporanModel
            ->where('user_id', $userId)
            ->orderBy('id', 'DESC')
            ->findAll();

        return view('user/kinerja', $data);
    }

    // ===============================
    // FORM TAMBAH (USER)
    // URL: /user/kinerja/create
    // ===============================
    public function create()
    {
        if (session()->get('role') !== 'user') {
            return redirect()->to('/');
        }

        return view('user/create_kinerja');
    }

    // ===============================
    // HAPUS LAPORAN (USER)
    // URL: /user/kinerja/delete/(:num)
    // ===============================
    public function delete($id)
    {
        if (session()->get('role') !== 'user') {
            return redirect()->to('/');
        }

        $laporan = $this->laporanModel->find($id);

        // Cek apakah data ada dan milik user yg login
        if (!$laporan || $laporan['user_id'] != session()->get('id')) {
            throw PageNotFoundException::forPageNotFound();
        }

        // Ambil semua file terkait
        $files = $this->fileModel
                    ->where('laporan_id', $id)
                    ->findAll();

        // Hapus file fisik dari folder
        foreach ($files as $file) {
            if (!empty($file['file_path']) && file_exists(FCPATH . $file['file_path'])) {
                unlink(FCPATH . $file['file_path']);
            }
        }

        // Hapus data file di database
        $this->fileModel->where('laporan_id', $id)->delete();

        // Hapus laporan utama
        $this->laporanModel->delete($id);

        return redirect()->to('/user/kinerja')
                        ->with('success', 'Laporan berhasil dihapus');
    }

    // ===============================
    // SIMPAN (USER)
    // URL: /user/kinerja/store
    // ===============================
    public function store()
    {
        if (session()->get('role') !== 'user') {
            return redirect()->to('/');
        }

        $userId = session()->get('id');

        $this->laporanModel->insert([
            'user_id'  => $userId,
            'tanggal'  => $this->request->getPost('tanggal'),
            'kegiatan' => $this->request->getPost('kegiatan'),
        ]);

        $laporanId = $this->laporanModel->getInsertID();

        $files = $this->request->getFiles();

        if (isset($files['files'])) {
            foreach ($files['files'] as $file) {

                if ($file->isValid() && !$file->hasMoved()) {

                    $newName = $file->getRandomName();
                    $file->move('uploads/', $newName);

                    $this->fileModel->insert([
                        'laporan_id' => $laporanId,
                        'file_name'  => $file->getClientName(),
                        'file_path'  => 'uploads/' . $newName,
                        'file_type'  => $file->getClientExtension(),
                    ]);
                }
            }
        }

        return redirect()->to('/user/kinerja')
                         ->with('success', 'Laporan berhasil dikirim');
    }

    // ===============================
    // DETAIL ADMIN
    // URL: /admin/kinerja/detail/(:num)
    // ===============================
    public function adminDetail($id)
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/');
        }

        $data['laporan'] = $this->laporanModel
                                ->select('laporan.*, users.nama, users.divisi')
                                ->join('users', 'users.id = laporan.user_id', 'left')
                                ->where('laporan.id', $id)
                                ->first();
        $data['files']   = $this->fileModel
                                ->where('laporan_id', $id)
                                ->findAll();

        return view('admin/detail_kinerja', $data);
    }

    public function exportExcel()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/');
        }

        // Ambil filter
        $tanggal = $this->request->getGet('tanggal');
        $divisi  = $this->request->getGet('divisi');

        $query = $this->laporanModel
            ->select('laporan.*, users.nama, users.divisi')
            ->join('users', 'users.id = laporan.user_id', 'left');

        if ($tanggal) $query->where('laporan.tanggal', $tanggal);
        if ($divisi)  $query->where('users.divisi', $divisi);

        $laporan = $query->orderBy('laporan.id', 'DESC')->findAll();

        // Buat object Spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header Kolom
        $sheet->setCellValue('A1', 'Tanggal');
        $sheet->setCellValue('B1', 'Nama');
        $sheet->setCellValue('C1', 'Divisi');
        $sheet->setCellValue('D1', 'Kegiatan');

        // Isi data mulai baris ke-2
        $rowNumber = 2;
        foreach ($laporan as $row) {
            $sheet->setCellValue('A' . $rowNumber, $row['tanggal']);
            $sheet->setCellValue('B' . $rowNumber, $row['nama'] ?? 'User Dihapus');
            $sheet->setCellValue('C' . $rowNumber, $row['divisi'] ?? '-');
            $sheet->setCellValue('D' . $rowNumber, $row['kegiatan']);
            $rowNumber++;
        }

        // Download Excel
        $filename = 'Laporan_Kinerja_' . date('YmdHis') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    // ===============================
    // DETAIL USER
    // URL: /user/kinerja/detail/(:num)
    // ===============================
    public function userDetail($id)
    {
        if (session()->get('role') !== 'user') {
            return redirect()->to('/');
        }

        $laporan = $this->laporanModel->find($id);

        if (!$laporan || $laporan['user_id'] != session()->get('id')) {
            throw PageNotFoundException::forPageNotFound();
        }

        $data['laporan'] = $this->laporanModel
                                ->select('laporan.*, users.nama, users.divisi')
                                ->join('users', 'users.id = laporan.user_id', 'left')
                                ->where('laporan.id', $id)
                                ->first();
        $data['files']   = $this->fileModel
                                ->where('laporan_id', $id)
                                ->findAll();

        return view('user/detail_kinerja', $data);
    }


}
