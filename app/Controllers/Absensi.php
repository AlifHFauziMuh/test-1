<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\AbsensiModel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class Absensi extends BaseController
{
    protected $userModel;
    protected $absensiModel;
    protected $db;

    public function __construct()
    {
        $this->userModel    = new UserModel();
        $this->absensiModel = new AbsensiModel();
        $this->db           = \Config\Database::connect();
    }

    /* =====================================================
       ADMIN DASHBOARD
    ===================================================== */
    public function adminDashboard()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/user/dashboard');
        }

        $bulan  = $this->request->getGet('bulan') ?? date('m');
        $tahun  = $this->request->getGet('tahun') ?? date('Y');
        $divisi = $this->request->getGet('divisi');

        $jumlahHari = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);

        /* ======================
           FILTER USER
        ====================== */

        $query = $this->userModel;

        if (!empty($divisi)) {
            $query = $query->where('divisi', $divisi);
        }

        $users = $query->findAll();

        /* ======================
           AMBIL USER ID
        ====================== */

        $userIds = array_column($users, 'id');

        /* ======================
           AMBIL DATA ABSENSI
        ====================== */

        $dataAbsensi = [];

        if (!empty($userIds)) {

            $dataAbsensi = $this->absensiModel
                ->whereIn('user_id', $userIds)
                ->where('MONTH(tanggal)', $bulan)
                ->where('YEAR(tanggal)', $tahun)
                ->findAll();
        }

        /* ======================
           BUAT GRID ABSENSI
        ====================== */

        $grid = [];

        foreach ($dataAbsensi as $row) {

            $hari = date('j', strtotime($row['tanggal']));

            $grid[$row['user_id']][$hari] = $row;
        }

        /* ======================
           HARI LIBUR
        ====================== */

        $libur = $this->db->table('hari_libur')
            ->where('MONTH(tanggal)', $bulan)
            ->where('YEAR(tanggal)', $tahun)
            ->get()
            ->getResultArray();

        $liburArray = [];

        foreach ($libur as $l) {

            $hari = date('j', strtotime($l['tanggal']));

            $liburArray[$hari] = $l['is_libur'];
        }

        return view('admin/dashboard', [
            'users'      => $users,
            'grid'       => $grid,
            'jumlahHari' => $jumlahHari,
            'bulan'      => $bulan,
            'tahun'      => $tahun,
            'divisi'     => $divisi,
            'liburArray' => $liburArray
        ]);
    }

    /* =====================================================
       USER DASHBOARD
    ===================================================== */
    public function userDashboard()
    {
        $userId = session()->get('id');
        $bulan = $this->request->getGet('bulan') ?? date('m');
        $tahun = $this->request->getGet('tahun') ?? date('Y');

        $jumlahHari = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);

        $dataAbsensi = $this->absensiModel
            ->where('user_id', $userId)
            ->where('MONTH(tanggal)', $bulan)
            ->where('YEAR(tanggal)', $tahun)
            ->findAll();

        $grid = [];
        foreach($dataAbsensi as $row){
            $hari = date('j', strtotime($row['tanggal']));
            $grid[$row['user_id']][$hari] = $row;
        }

        // Ambil hari libur
        $libur = $this->db->table('hari_libur')
            ->where('MONTH(tanggal)', $bulan)
            ->where('YEAR(tanggal)', $tahun)
            ->get()->getResultArray();

        $liburArray = [];
        foreach($libur as $l){
            $hari = date('j', strtotime($l['tanggal']));
            $liburArray[$hari] = $l['is_libur'];
        }

        return view('user/dashboard', [
            'userId' => $userId,
            'grid' => $grid,
            'jumlahHari' => $jumlahHari,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'liburArray' => $liburArray
        ]);
    }

    /* =====================================================
       UPDATE ABSENSI (AJAX)
    ===================================================== */
    public function updateAbsensi()
    {
        if (session()->get('role') !== 'admin') {
            return $this->response->setJSON(['error' => 'Unauthorized']);
        }

        $data = $this->request->getJSON(true);

        if (!$data) {
            return $this->response->setJSON(['error' => 'Invalid data']);
        }

        $tanggal =
            $data['tahun'] . '-' .
            str_pad($data['bulan'], 2, '0', STR_PAD_LEFT) . '-' .
            str_pad($data['hari'], 2, '0', STR_PAD_LEFT);

        $jamMasuk = $data['jam_masuk'] ?? null;

        $status = $data['status'] ?? "Alfa";

        if (!$jamMasuk) {
            $status = "Alfa";
        }

        $terlambat = 0;

        if ($jamMasuk && $jamMasuk > '08:00') {

            $terlambat = floor(
                (strtotime($jamMasuk) - strtotime('08:00')) / 60
            );
        }

        $existing = $this->absensiModel
            ->where('user_id', $data['user_id'])
            ->where('tanggal', $tanggal)
            ->first();

        if ($existing) {

            $this->absensiModel->update($existing['id'], [
                'status'           => $status,
                'jam_masuk'        => $jamMasuk,
                'terlambat_menit'  => $terlambat
            ]);

        } else {

            $this->absensiModel->insert([
                'user_id'          => $data['user_id'],
                'tanggal'          => $tanggal,
                'status'           => $status,
                'jam_masuk'        => $jamMasuk,
                'terlambat_menit'  => $terlambat
            ]);
        }

        return $this->response->setJSON([
            'success' => true
        ]);
    }

    /* =====================================================
       UPLOAD EXCEL
    ===================================================== */
    public function uploadExcel()
    {
        $file  = $this->request->getFile('file_excel');
        $bulan = $this->request->getPost('bulan');
        $tahun = $this->request->getPost('tahun');

        if (!$file || !$file->isValid()) {
            return redirect()->back()->with('error', 'File tidak valid');
        }

        $bulan = str_pad($bulan, 2, '0', STR_PAD_LEFT);

        // HAPUS DATA BULAN INI
        $this->absensiModel
            ->where("MONTH(tanggal)", $bulan)
            ->where("YEAR(tanggal)", $tahun)
            ->delete();

        // Ambil data hari libur bulan ini
        $liburData = $this->db->table('hari_libur')
            ->where('MONTH(tanggal)', $bulan)
            ->where('YEAR(tanggal)', $tahun)
            ->get()
            ->getResultArray();

        $liburArray = [];
        foreach ($liburData as $l) {
            $day = date('j', strtotime($l['tanggal']));
            $liburArray[intval($day)] = $l['is_libur'];
        }

        $spreadsheet = IOFactory::load($file->getTempName());
        $sheet = $spreadsheet->getSheetByName('Lap. Log Absen');

        if (!$sheet) {
            return redirect()->back()->with('error', 'Sheet Lap. Log Absen tidak ada');
        }

        $highestColumnIndex = Coordinate::columnIndexFromString($sheet->getHighestColumn());

        // Map user fingerprint
        $users = $this->userModel
            ->where('nama_fingerprint IS NOT NULL')
            ->findAll();

        $mapUsers = [];
        foreach ($users as $u) {
            $mapUsers[strtoupper(trim($u['nama_fingerprint']))] = $u;
        }

        $row = 5;
        $inserted = 0;

        while (true) {
            $nama = trim((string) $sheet->getCell('K' . $row)->getValue());
            if (empty($nama)) break;

            $user = $mapUsers[strtoupper($nama)] ?? null;
            if (!$user) {
                $row += 2;
                continue;
            }

            $absenRow = $row + 1;

            for ($col = 1; $col <= $highestColumnIndex; $col++) {
                $colLetter = Coordinate::stringFromColumnIndex($col);
                $day = trim((string) $sheet->getCell($colLetter . '4')->getValue());

                if (!preg_match('/^\d+$/', $day)) continue;

                $day = str_pad($day, 2, '0', STR_PAD_LEFT);
                $tanggal = "$tahun-$bulan-$day";
                $jamCell = trim((string) $sheet->getCell($colLetter . $absenRow)->getValue());

                $status = "Alfa";
                $jamMasuk = null;
                $terlambat = 0;

                // cek hari libur / weekend
                $dayInt = intval($day);
                $isWeekend = (date('N', strtotime($tanggal)) >= 6);
                if (isset($liburArray[$dayInt]) && $liburArray[$dayInt]) {
                    $isWeekend = true;
                }

                if (!empty($jamCell)) {
                    preg_match('/\d{2}:\d{2}/', $jamCell, $match);
                    if (!empty($match)) {
                        $jamMasuk = $match[0];
                        $status   = "Hadir"; // masuk tetap hadir meski libur
                        if (strtotime($jamMasuk) > strtotime("08:00")) {
                            $terlambat = (strtotime($jamMasuk) - strtotime("08:00")) / 60;
                        }
                    }
                } else {
                    if ($isWeekend) {
                        $status = "Libur"; // kosong + libur = Libur
                    }
                }

                $this->absensiModel->insert([
                    'user_id'         => $user['id'],
                    'tanggal'         => $tanggal,
                    'status'          => $status,
                    'jam_masuk'       => $jamMasuk,
                    'terlambat_menit' => $terlambat
                ]);

                $inserted++;
            }

            $row += 2;
        }

        return redirect()->to("/admin/dashboard?bulan=$bulan&tahun=$tahun")
            ->with('success', "Import berhasil ($inserted data)");
    }
}