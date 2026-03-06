<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\OutletModel;
use App\Models\TransportModel;
use CodeIgniter\Controller;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Transport extends Controller
{
    protected $userModel;
    protected $outletModel;
    protected $transportModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->outletModel = new OutletModel();
        $this->transportModel = new TransportModel();
    }

    /* =========================
       ADMIN PAGE (LIST DATA)
    ==========================*/
    public function adminIndex()
    {
        $data['transport'] = $this->transportModel
            ->orderBy('tanggal', 'ASC')
            ->orderBy('id', 'DESC')
            ->findAll();

        $allowedPositions = ['spv', 'ass_spv', 'spv_bonang', 'sar', 'training'];
        $data['users'] = $this->userModel
            ->whereIn('posisi', $allowedPositions)
            ->orderBy('nama', 'ASC')
            ->findAll();

        return view('admin/transport', $data);
    }

    /* =========================
       FORM ADMIN
    ==========================*/
    public function adminForm()
    {
        $allowedPositions = ['spv', 'ass_spv', 'spv_bonang', 'sar', 'training'];

        $data = [
            'users' => $this->userModel
                ->whereIn('posisi', $allowedPositions)
                ->orderBy('nama', 'ASC')
                ->findAll(),

            'outlets' => $this->outletModel
                ->orderBy('nama_outlet', 'ASC')
                ->findAll(),

            // default kosong (mode tambah)
            'transport' => null
        ];

        $id = $this->request->getGet('id');

        if ($id) {

            $transport = $this->transportModel->find($id);

            if (!$transport) {
                return redirect()->to('/admin/transport')
                    ->with('error', 'Data tidak ditemukan');
            }

            $data['transport'] = $transport;
        }

        return view('admin/transport_form', $data);
    }

    /* =========================
       PROSES HITUNG & SIMPAN
    ==========================*/
    public function simpan()
    {
        $transportId = $this->request->getPost('id');
        $userId      = $this->request->getPost('user_id');
        $tanggal     = $this->request->getPost('tanggal');
        $outletIds   = $this->request->getPost('outlets') ?? [];

        $user = $this->userModel->find($userId);
        if (!$user) {
            return redirect()->back()->with('error', 'User tidak ditemukan');
        }

        // ================= RESET SEMUA FIELD OUTLET (PENTING SAAT UPDATE) =================
        $data = [
            'user_id' => $userId,
            'tanggal' => $tanggal,
            'total'   => 0
        ];

        for ($i = 1; $i <= 10; $i++) {
            $data["outlet{$i}_id"] = null;
            $data["outlet{$i}_label"] = null;
            $data["outletcustom{$i}_lat"] = null;
            $data["outletcustom{$i}_lng"] = null;
            $data["jarak{$i}"] = null;
            $data["biaya{$i}"] = null;
        }

        // ================= LIBUR =================
        if (empty($outletIds)) {

            if ($transportId) {
                $this->transportModel->update($transportId, $data);
            } else {
                $this->transportModel->insert($data);
            }

            return redirect()->to('/admin/transport')
                ->with('success', 'Data berhasil disimpan (LIBUR)');
        }

        $currentLat = $user['lat'];
        $currentLng = $user['lng'];
        $total = 0;
        $nomorOutlet = 1;

        foreach ($outletIds as $index => $outletValue) {

            if ($nomorOutlet > 10) break;
            if (empty($outletValue)) continue;

            $nama = null;
            $lat  = null;
            $lng  = null;
            $outletId = null;

            // ================= CUSTOM =================
            if ($outletValue === 'custom') {

                $namaArr = $this->request->getPost('custom_nama') ?? [];
                $latArr  = $this->request->getPost('custom_lat') ?? [];
                $lngArr  = $this->request->getPost('custom_lng') ?? [];

                $nama = $namaArr[$index] ?? null;
                $lat  = $latArr[$index] ?? null;
                $lng  = $lngArr[$index] ?? null;

                if (!$nama || !$lat || !$lng) continue;
            } else {

                $outlet = $this->outletModel->find($outletValue);
                if (!$outlet) continue;

                $nama = $outlet['nama_outlet'];
                $lat  = $outlet['lat'];
                $lng  = $outlet['lng'];
                $outletId = $outletValue;
            }

            $jarak = $this->getJarak($currentLat, $currentLng, $lat, $lng);
            if (!$jarak || $jarak <= 0) continue;

            $pembagi = $this->getPembagi($user['posisi'], $jarak);

            $biaya = ($nomorOutlet == 1)
                ? (($jarak * 2) * 10000) / $pembagi
                : ($jarak * 10000) / $pembagi;

            $biayaFinal = $this->pembulatan500($biaya);

            $data["outlet{$nomorOutlet}_id"] = $outletId;
            $data["outlet{$nomorOutlet}_label"] = $nama;
            $data["outletcustom{$nomorOutlet}_lat"] = $lat;
            $data["outletcustom{$nomorOutlet}_lng"] = $lng;
            $data["jarak{$nomorOutlet}"] = round($jarak, 2);
            $data["biaya{$nomorOutlet}"] = $biayaFinal;

            $total += $biayaFinal;

            $currentLat = $lat;
            $currentLng = $lng;
            $nomorOutlet++;
        }

        $data['total'] = $total;

        if ($transportId) {
            $this->transportModel->update($transportId, $data);
        } else {
            $this->transportModel->insert($data);
        }

        return redirect()->to('/admin/transport')
            ->with('success', 'Data berhasil disimpan');
    }

    // Hapus data transport
    public function delete($id)
    {
        $transport = $this->transportModel->find($id);

        if (!$transport) {
            return redirect()->to('/admin/transport')->with('error', 'Data tidak ditemukan');
        }

        $this->transportModel->delete($id);

        return redirect()->to('/admin/transport')->with('success', 'Data transport berhasil dihapus');
    }

    /* =========================
       USER PAGE
    ==========================*/
    public function userIndex()
    {
        $userId = session()->get('user_id');

        $bulan = $this->request->getGet('bulan') ?? date('m');
        $tahun = $this->request->getGet('tahun') ?? date('Y');

        $data['transport'] = $this->transportModel
            ->where('user_id', $userId)
            ->where('MONTH(tanggal)', $bulan)
            ->where('YEAR(tanggal)', $tahun)
            ->orderBy('id', 'DESC')
            ->findAll();

        $data['bulan'] = $bulan;
        $data['tahun'] = $tahun;

        return view('user/transport', $data);
    }

    /* =========================
       FUNCTION PEMBAGI
    ==========================*/
    private function getPembagi($posisi, $jarak)
    {
        switch ($posisi) {
            case 'spv':
                return 17;
            case 'ass_spv':
                return 15;
            case 'spv_bonang':
                return 20;
            case 'sar':
                if ($jarak <= 10) return 10;
                if ($jarak <= 40) return 15;
                if ($jarak <= 60) return 17;
                if ($jarak <= 80) return 20;
                if ($jarak <= 100) return 22;
                if ($jarak <= 130) return 25;
                return 25;
            case 'training':
                if ($jarak <= 10) return 10;
                if ($jarak <= 40) return 15;
                if ($jarak <= 60) return 17;
                if ($jarak <= 80) return 20;
                if ($jarak <= 100) return 22;
                if ($jarak <= 130) return 25;
                return 25;
        }
        return 25;
    }

    /* =========================
       PEMBULATAN 500
    ==========================*/
    private function pembulatan500($nilai)
    {
        return ceil($nilai / 500) * 500;
    }

    /* =========================
       GEOAPIFY API
    ==========================*/
    private function getJarak($fromLat, $fromLng, $toLat, $toLng)
    {
        $apiKey = getenv('GEOAPIFY_API_KEY');

        $url = "https://api.geoapify.com/v1/routing?"
            . "waypoints={$fromLat},{$fromLng}|{$toLat},{$toLng}"
            . "&mode=motorcycle"
            . "&type=short"
            . "&units=metric"
            . "&apiKey={$apiKey}";

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            curl_close($ch);
            return false;
        }

        curl_close($ch);

        $data = json_decode($response, true);

        if (isset($data['features'][0]['properties']['distance'])) {
            return round($data['features'][0]['properties']['distance'] / 1000, 3);
        }

        return false;
    }

    public function preview()
    {
        $userId = $this->request->getPost('user_id');
        $outletIds = $this->request->getPost('outlets');
        $customOutlets = $this->request->getPost('custom_outlets');

        $user = $this->userModel->find($userId);

        if (!$user) {
            return $this->response->setJSON(['status' => false]);
        }

        // Pastikan array
        $outletIds = is_array($outletIds) ? $outletIds : [];
        $customOutlets = is_array($customOutlets) ? $customOutlets : [];

        // ================= LIBUR =================
        if (empty($outletIds) && empty($customOutlets)) {
            return $this->response->setJSON([
                'status' => true,
                'details' => [],
                'total' => 0
            ]);
        }

        $currentLat = $user['lat'];
        $currentLng = $user['lng'];

        $total = 0;
        $details = [];
        $indexGlobal = 0;

        // ================= OUTLET DATABASE =================
        foreach ($outletIds as $outletId) {

            $outlet = $this->outletModel->find($outletId);
            if (!$outlet) continue;

            $jarak = $this->getJarak(
                $currentLat,
                $currentLng,
                $outlet['lat'],
                $outlet['lng']
            );

            $pembagi = $this->getPembagi($user['posisi'], $jarak);

            // Outlet pertama x2
            if ($indexGlobal == 0) {
                $biaya = (($jarak * 2) * 10000) / $pembagi;
            } else {
                $biaya = ($jarak * 10000) / $pembagi;
            }

            $biayaFinal = $this->pembulatan500($biaya);

            $details[] = [
                'nama_outlet' => $outlet['nama_outlet'],
                'jarak' => round($jarak, 1),
                'biaya' => $biayaFinal
            ];

            $total += $biayaFinal;

            $currentLat = $outlet['lat'];
            $currentLng = $outlet['lng'];

            $indexGlobal++;
        }

        // ================= CUSTOM OUTLET =================
        foreach ($customOutlets as $custom) {

            if (
                empty($custom['nama']) ||
                empty($custom['latitude']) ||
                empty($custom['longitude'])
            ) {
                continue;
            }

            $jarak = $this->getJarak(
                $currentLat,
                $currentLng,
                $custom['latitude'],
                $custom['longitude']
            );

            $pembagi = $this->getPembagi($user['posisi'], $jarak);

            if ($indexGlobal == 0) {
                $biaya = (($jarak * 2) * 10000) / $pembagi;
            } else {
                $biaya = ($jarak * 10000) / $pembagi;
            }

            $biayaFinal = $this->pembulatan500($biaya);

            $details[] = [
                'nama_outlet' => $custom['nama'],
                'jarak' => round($jarak, 1),
                'biaya' => $biayaFinal
            ];

            $total += $biayaFinal;

            $currentLat = $custom['latitude'];
            $currentLng = $custom['longitude'];

            $indexGlobal++;
        }

        return $this->response->setJSON([
            'status' => true,
            'details' => $details,
            'total' => $total
        ]);
    }

    // Ambil data user
    public function getUser()
    {
        $userId = $this->request->getPost('user_id');
        $user = $this->userModel->find($userId);
        if (!$user) return $this->response->setJSON([]);
        return $this->response->setJSON($user);
    }

    // Ambil data outlet
    public function getOutlet()
    {
        $outletId = $this->request->getPost('outlet_id');
        $outlet = $this->outletModel->find($outletId);
        if (!$outlet) return $this->response->setJSON([]);
        return $this->response->setJSON($outlet);
    }

    public function exportExcel()
    {
        $filterUser  = $this->request->getGet('user_id') ?? '';
        $filterBulan = $this->request->getGet('bulan') ?? date('m');
        $filterTahun = $this->request->getGet('tahun') ?? date('Y');

        $query = $this->transportModel
            ->select('transport.*, users.nama as user_nama')
            ->join('users', 'users.id = transport.user_id');

        if ($filterUser) {
            $query->where('transport.user_id', $filterUser);
        }

        $query->where('MONTH(transport.tanggal)', $filterBulan)
            ->where('YEAR(transport.tanggal)', $filterTahun)
            ->orderBy('users.nama', 'ASC')
            ->orderBy('transport.tanggal', 'ASC');

        $dataTransport = $query->findAll();

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $row = 1;
        $prevUser = null;
        $totalUser = 0;

        foreach ($dataTransport as $key => $r) {

            if ($r['user_nama'] != $prevUser) {

                if ($prevUser !== null) {
                    $sheet->setCellValue("D$row", "TOTAL BIAYA:");
                    $sheet->setCellValue("E$row", $totalUser);
                    $sheet->getStyle("D$row:E$row")->getFont()->setBold(true);
                    $row += 2;
                }

                $sheet->setCellValue("A$row", "Nama : " . $r['user_nama']);
                $row++;
                $sheet->setCellValue("A$row", "Bulan/Tahun : " . bulanIndo($filterBulan) . " $filterTahun");
                $row += 2;

                $sheet->fromArray(
                    ['Tanggal', 'Nama Outlet', 'KM', 'Biaya', 'Total'],
                    NULL,
                    "A$row"
                );

                $row++;
                $prevUser = $r['user_nama'];
                $totalUser = 0;
            }

            $outletsList = [];

            for ($i = 1; $i <= 10; $i++) {
                $label = $r["outlet{$i}_label"] ?? null;
                if (!empty($label)) {
                    $outletsList[] = [
                        'nama'  => $label,
                        'jarak' => round($r["jarak{$i}"] ?? 0, 1),
                        'biaya' => $r["biaya{$i}"] ?? 0
                    ];
                }
            }

            $startRow = $row;

            if (empty($outletsList)) {

                $sheet->mergeCells("A$row:E$row");
                $sheet->setCellValue("A$row", tanggalIndo($r['tanggal']) . " - LIBUR");
                $sheet->getStyle("A$row")->getAlignment()
                    ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

                $row++;
            } else {

                foreach ($outletsList as $o) {

                    $sheet->setCellValue("B$row", $o['nama']);
                    $sheet->setCellValue("C$row", $o['jarak']);
                    $sheet->setCellValue("D$row", $o['biaya']);

                    $totalUser += $o['biaya'];
                    $row++;
                }

                $sheet->setCellValue("A$startRow", tanggalIndo($r['tanggal']));
                $sheet->setCellValue("E$startRow", $r['total']);

                if (count($outletsList) > 1) {
                    $sheet->mergeCells("A$startRow:A" . ($row - 1));
                    $sheet->mergeCells("E$startRow:E" . ($row - 1));
                }
            }

            if (($dataTransport[$key + 1]['user_nama'] ?? null) != $r['user_nama']) {
                $sheet->setCellValue("D$row", "TOTAL BIAYA:");
                $sheet->setCellValue("E$row", $totalUser);
                $sheet->getStyle("D$row:E$row")->getFont()->setBold(true);
                $row += 2;
            }
        }

        $filename = "Transport_" . bulanIndo($filterBulan) . "_$filterTahun.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header('Cache-Control: max-age=0');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function exportRekap()
    {
        $bulan = $this->request->getGet('bulan') ?? date('m');
        $tahun = $this->request->getGet('tahun') ?? date('Y');

        $allowedPosisi = ['spv', 'ass_spv', 'spv_bonang', 'sar', 'training'];

        $users = $this->userModel
            ->whereIn('posisi', $allowedPosisi)
            ->orderBy('nama', 'ASC')
            ->findAll();

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'Rekap Transport Bulan ' . bulanIndo($bulan) . " $tahun");
        $sheet->mergeCells('A1:E1');

        $row = 3;

        $sheet->fromArray(
            ['Nama', 'Posisi', 'Total Kunjungan', 'Total Outlet', 'Total Biaya'],
            NULL,
            "A$row"
        );

        $row++;

        $grandKunjungan = 0;
        $grandOutlet = 0;
        $grandBiaya = 0;

        foreach ($users as $user) {

            $transports = $this->transportModel
                ->where('user_id', $user['id'])
                ->where('MONTH(tanggal)', $bulan)
                ->where('YEAR(tanggal)', $tahun)
                ->findAll();

            $totalKunjungan = count($transports);
            $totalOutlet = 0;
            $totalBiaya = 0;

            foreach ($transports as $t) {

                for ($i = 1; $i <= 10; $i++) {
                    if (!empty($t["outlet{$i}_label"])) {
                        $totalOutlet++;
                    }
                }

                $totalBiaya += $t['total'] ?? 0;
            }

            $grandKunjungan += $totalKunjungan;
            $grandOutlet += $totalOutlet;
            $grandBiaya += $totalBiaya;

            $sheet->fromArray(
                [
                    $user['nama'],
                    $user['posisi'],
                    $totalKunjungan,
                    $totalOutlet,
                    $totalBiaya
                ],
                NULL,
                "A$row"
            );

            $row++;
        }

        $sheet->setCellValue("A$row", "TOTAL KESELURUHAN");
        $sheet->mergeCells("A$row:B$row");
        $sheet->setCellValue("C$row", $grandKunjungan);
        $sheet->setCellValue("D$row", $grandOutlet);
        $sheet->setCellValue("E$row", $grandBiaya);

        $filename = "Rekap_Transport_{$bulan}_{$tahun}.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header('Cache-Control: max-age=0');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function userExport()
    {
        $userId = session()->get('user_id');
        $bulan = $this->request->getGet('bulan') ?? date('m');
        $tahun = $this->request->getGet('tahun') ?? date('Y');

        $dataTransport = $this->transportModel
            ->where('user_id', $userId)
            ->where('MONTH(tanggal)', $bulan)
            ->where('YEAR(tanggal)', $tahun)
            ->orderBy('tanggal', 'ASC')
            ->findAll();

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue("A1", "Data Transport Bulan " . bulanIndo($bulan) . " $tahun");
        $sheet->mergeCells("A1:E1");

        $row = 3;

        $sheet->fromArray(
            ['Tanggal', 'Nama Outlet', 'KM', 'Biaya', 'Total'],
            NULL,
            "A$row"
        );

        $row++;

        foreach ($dataTransport as $r) {

            $outletsList = [];

            for ($i = 1; $i <= 10; $i++) {
                $label = $r["outlet{$i}_label"] ?? null;
                if (!empty($label)) {
                    $outletsList[] = [
                        'nama'  => $label,
                        'jarak' => round($r["jarak{$i}"] ?? 0, 1),
                        'biaya' => $r["biaya{$i}"] ?? 0
                    ];
                }
            }

            $startRow = $row;

            if (empty($outletsList)) {

                $sheet->mergeCells("A$row:E$row");
                $sheet->setCellValue("A$row", tanggalIndo($r['tanggal']) . " - LIBUR");
                $sheet->getStyle("A$row")->getAlignment()
                    ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

                $row++;
            } else {

                foreach ($outletsList as $o) {
                    $sheet->setCellValue("B$row", $o['nama']);
                    $sheet->setCellValue("C$row", $o['jarak']);
                    $sheet->setCellValue("D$row", $o['biaya']);
                    $row++;
                }

                $sheet->setCellValue("A$startRow", tanggalIndo($r['tanggal']));
                $sheet->setCellValue("E$startRow", $r['total']);

                if (count($outletsList) > 1) {
                    $sheet->mergeCells("A$startRow:A" . ($row - 1));
                    $sheet->mergeCells("E$startRow:E" . ($row - 1));
                }
            }
        }

        $filename = "Transport_" . bulanIndo($bulan) . "_$tahun.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header('Cache-Control: max-age=0');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function sendEmailReport()
{
    set_time_limit(300);

    if (session()->get('role') !== 'admin') {
        return redirect()->to('/admin/transport')
            ->with('error', 'Akses ditolak!');
    }

    if (!$this->request->is('get')) {
        return redirect()->to('/admin/transport')
            ->with('error', 'Method tidak diizinkan');
    }

    $bulan = (int) ($this->request->getGet('bulan') ?? date('m'));
    $tahun = (int) ($this->request->getGet('tahun') ?? date('Y'));
    $filterUser = $this->request->getGet('user_id') ?? 'all';

    // 🔥 GANTI MONTH/YEAR DENGAN RANGE (lebih sehat untuk DB & email reputation)
    $startDate = date('Y-m-01', strtotime("$tahun-$bulan-01"));
    $endDate   = date('Y-m-t', strtotime($startDate));

    $users = ($filterUser !== 'all')
        ? $this->userModel->where('id', $filterUser)->findAll()
        : $this->userModel->findAll();

    if (empty($users)) {
        return redirect()->to('/admin/transport')
            ->with('error', 'Tidak ada user ditemukan.');
    }

    $jumlahTerkirim = 0;

    foreach ($users as $user) {

        if (empty($user['email_asli'])) continue;

        $dataTransport = $this->transportModel
            ->where('user_id', $user['id'])
            ->where('tanggal >=', $startDate)
            ->where('tanggal <=', $endDate)
            ->orderBy('tanggal', 'ASC')
            ->findAll();

        if (empty($dataTransport)) continue;

        $spreadsheet = null;
        $filename = null;

        try {

            // =============================
            // BUAT EXCEL
            // =============================
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $row = 1;
            $sheet->setCellValue("A$row", "Nama: " . $user['nama']);
            $row++;
            $sheet->setCellValue("A$row", "Periode: " . bulanIndo($bulan) . " $tahun");
            $row += 2;

            $sheet->fromArray(
                ["Tanggal", "Nama Outlet", "KM", "Biaya", "Total"],
                null,
                "A$row"
            );
            $row++;

            $totalUser = 0;

            foreach ($dataTransport as $r) {

                $startRow = $row;
                $adaOutlet = false;

                for ($i = 1; $i <= 10; $i++) {

                    $label = $r["outlet{$i}_label"] ?? null;

                    if (!empty($label)) {

                        $sheet->setCellValue("B$row", $label);
                        $sheet->setCellValue("C$row", round($r["jarak{$i}"], 1));
                        $sheet->setCellValue("D$row", $r["biaya{$i}"]);

                        $totalUser += $r["biaya{$i}"];
                        $row++;
                        $adaOutlet = true;
                    }
                }

                if (!$adaOutlet) {

                    $sheet->mergeCells("A$row:E$row");
                    $sheet->setCellValue("A$row", tanggalIndo($r['tanggal']) . " - LIBUR");
                    $sheet->getStyle("A$row")->getAlignment()
                        ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                    $row++;

                } else {

                    $sheet->setCellValue("A$startRow", tanggalIndo($r['tanggal']));
                    $sheet->setCellValue("E$startRow", $r['total']);

                    if ($row - $startRow > 1) {
                        $sheet->mergeCells("A$startRow:A" . ($row - 1));
                        $sheet->mergeCells("E$startRow:E" . ($row - 1));
                    }
                }
            }

            $row++;
            $sheet->setCellValue("D$row", "TOTAL BIAYA:");
            $sheet->setCellValue("E$row", $totalUser);

            $filename = tempnam(sys_get_temp_dir(), 'transport_') . ".xlsx";
            $writer = new Xlsx($spreadsheet);
            $writer->save($filename);

            // =============================
            // KIRIM EMAIL GMAIL (ANTI-SPAM OPTIMIZED)
            // =============================
            $mail = new PHPMailer(true);

            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = getenv('SMTP_USER');
            $mail->Password   = getenv('SMTP_PASS');
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            // 🔥 PENTING UNTUK SPAM FILTER
            $mail->CharSet = 'UTF-8';
            $mail->Encoding = 'base64';

            // From HARUS sama dengan SMTP_USER
            $mail->setFrom(getenv('SMTP_USER'), 'Admin HRD');

            $mail->addAddress($user['email_asli'], $user['nama']);

            $mail->isHTML(true);

            $mail->Subject = "Laporan Transport " . bulanIndo($bulan) . " $tahun";

            // 🔥 Body lebih natural (hindari spam trigger)
            $mail->Body = "
                <p>Halo {$user['nama']},</p>

                <p>Kami mengirimkan laporan transport untuk periode 
                <strong>" . bulanIndo($bulan) . " $tahun</strong>.</p>

                <p>Detail lengkap dapat dilihat pada file Excel terlampir.</p>

                <p>Apabila terdapat pertanyaan, silakan membalas email ini.</p>

                <br>
                <p>Hormat kami,<br>
                Admin HRD</p>
            ";

            // 🔥 ALT BODY WAJIB (spam filter sangat suka ini)
            $mail->AltBody =
                "Halo {$user['nama']},\n\n" .
                "Berikut laporan transport periode " . bulanIndo($bulan) . " $tahun.\n" .
                "File terlampir dalam format Excel.\n\n" .
                "Terima kasih.\nFinance System";

            $mail->addAttachment(
                $filename,
                "Laporan-Transport-" . $bulan . "-" . $tahun . ".xlsx"
            );

            $mail->send();
            $jumlahTerkirim++;

            // Delay kecil supaya Gmail tidak curiga mass mail
            sleep(1);

        } catch (\Throwable $e) {

            log_message('error', 'Email gagal ke ' . $user['email_asli'] . ' : ' . $e->getMessage());

        } finally {

            if ($filename && file_exists($filename)) {
                unlink($filename);
            }

            if ($spreadsheet) {
                $spreadsheet->disconnectWorksheets();
                unset($spreadsheet);
            }
        }
    }

    return redirect()->to('/admin/transport')
        ->with('success', "Email berhasil dikirim ke {$jumlahTerkirim} user.");
}
}
