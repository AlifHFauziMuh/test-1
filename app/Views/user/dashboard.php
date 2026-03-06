<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-4">
    <h2>Dashboard Absensi</h2>
    <p>Halo, <strong><?= session()->get('nama') ?></strong></p>

    <!-- Filter Bulan/Tahun -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="get" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label>Bulan</label>
                    <select name="bulan" class="form-select">
                        <?php for ($m = 1; $m <= 12; $m++): ?>
                            <option value="<?= $m ?>" <?= $bulan == $m ? 'selected' : '' ?>>
                                <!-- <?= date('F', mktime(0, 0, 0, $m, 1)) ?> -->
                                <?= bulanIndo($m) ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label>Tahun</label>
                    <select name="tahun" class="form-select">
                        <?php for ($y = 2024; $y <= date('Y'); $y++): ?>
                            <option value="<?= $y ?>" <?= $tahun == $y ? 'selected' : '' ?>><?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-success w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Absensi -->
    <div class="table-responsive">
        <table class="table table-bordered table-hover text-center align-middle">
            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <?php for ($i = 1; $i <= $jumlahHari; $i++): ?>
                        <th><?= $i ?></th>
                    <?php endfor; ?>
                    <th>Hadir</th>
                    <th>Izin</th>
                    <th>Sakit</th>
                    <th>Alfa</th>
                    <th>Libur</th>
                    <th>Terlambat (menit)</th>
                    <th>Persentase</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $countHadir = $countIzin = $countSakit = $countAlfa = $countLibur = $totalTerlambat = 0;
                ?>
                <tr>
                    <td class="fw-bold text-start"><?= session()->get('nama') ?></td>
                    <?php for ($i = 1; $i <= $jumlahHari; $i++):
                        $dataCell = $grid[$userId][$i] ?? null;
                        $status = $dataCell['status'] ?? '';
                        $jam = $dataCell['jam_masuk'] ?? '';
                        $terlambat = $dataCell['terlambat_menit'] ?? 0;

                        switch ($status) {
                            case 'Hadir':
                                $countHadir++;
                                $totalTerlambat += $terlambat;
                                break;
                            case 'Izin':
                                $countIzin++;
                                break;
                            case 'Sakit':
                                $countSakit++;
                                break;
                            case 'Alfa':
                                $countAlfa++;
                                break;
                            case 'Libur':
                                $countLibur++;
                                break;
                        }
                    ?>
                        <td class="<?= $status ?>">
                            <?= $status ?><br><small><?= $jam ?></small>
                        </td>
                    <?php endfor; ?>
                    <td><?= $countHadir ?></td>
                    <td><?= $countIzin ?></td>
                    <td><?= $countSakit ?></td>
                    <td><?= $countAlfa ?></td>
                    <td><?= $countLibur ?></td>
                    <td><?= $totalTerlambat ?></td>
                    <td>
                        <?php
                        $totalHariKerja = $jumlahHari - $countLibur;
                        $persentase = $totalHariKerja > 0 ? round(($countHadir / $totalHariKerja) * 100, 2) : 0;
                        echo $persentase . '%';
                        ?>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<style>
    .Hadir {
        background: #27ae60;
        color: white;
    }

    .Izin {
        background: orange;
        color: white;
    }

    .Sakit {
        background: #3498db;
        color: white;
    }

    .Alfa {
        background: #e74c3c;
        color: white;
    }

    .Libur {
        background: #95a5a6;
        color: white;
    }
</style>

<?= $this->endSection(); ?>