<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<?php

use App\Models\OutletModel;

$outletModel = new OutletModel();
$totalBulanan = 0;

// Filter
$filterBulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$filterTahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');
?>

<div class="container py-4">

    <h4 class="mb-4">Data Transport Saya</h4>

    <!-- FILTER -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="get" class="row g-2 align-items-end">

                <div class="col-md-4">
                    <label class="form-label">Bulan</label>
                    <select class="form-select" name="bulan">
                        <?php for ($m = 1; $m <= 12; $m++): ?>
                            <option value="<?= $m ?>" <?= ($filterBulan == $m) ? 'selected' : '' ?>>
                                <!-- <?= date('F', mktime(0, 0, 0, $m, 1)) ?> -->
                                <?= bulanIndo($m) ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Tahun</label>
                    <input type="number" class="form-control" name="tahun" value="<?= $filterTahun ?>">
                </div>

                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>

            </form>
        </div>
    </div>

    <!-- DOWNLOAD -->
    <div class="mb-3">
        <a href="<?= base_url('/user/transport/export?bulan=' . $filterBulan . '&tahun=' . $filterTahun) ?>"
            class="btn btn-success">
            Download Excel
        </a>
    </div>

    <!-- TABEL -->
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">

                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Outlet Dikunjungi</th>
                            <th>Total</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($transport)) : ?>
                            <?php foreach ($transport as $row) :

                                // Filter bulan & tahun (aman walau sudah difilter di controller)
                                if (date('m', strtotime($row['tanggal'])) != $filterBulan) continue;
                                if (date('Y', strtotime($row['tanggal'])) != $filterTahun) continue;

                                $totalBulanan += $row['total'];
                            ?>

                                <tr>
                                    <!-- <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td> -->
                                    <td><?= tanggalIndo($row['tanggal']) ?></td>

                                    <td>
                                        <?php for ($i = 1; $i <= 10; $i++): ?>
                                            <?php if (!empty($row["outlet{$i}_id"])) :
                                                $outlet = $outletModel->find($row["outlet{$i}_id"]);

                                                // Outlet pertama jarak x2
                                                $jarakTampil = ($i == 1)
                                                    ? $row["jarak{$i}"] * 2
                                                    : $row["jarak{$i}"];
                                            ?>
                                                <?= esc($outlet['nama_outlet'] ?? '-') ?>
                                                - <?= round($jarakTampil, 2) ?> KM
                                                - Rp <?= number_format($row["biaya{$i}"], 0, ',', '.') ?>
                                                <br>
                                            <?php endif; ?>
                                        <?php endfor; ?>
                                    </td>

                                    <td>
                                        Rp <?= number_format($row['total'], 0, ',', '.') ?>
                                    </td>
                                </tr>

                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="text-center">
                                    Tidak ada data transport
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>

                </table>
            </div>
        </div>
    </div>

    <!-- TOTAL BULAN -->
    <div class="card shadow-sm mt-4">
        <div class="card-body d-flex justify-content-between">
            <h5 class="mb-0">Total Bulan Ini</h5>
            <h5 class="mb-0">
                Rp <?= number_format($totalBulanan, 0, ',', '.') ?>
            </h5>
        </div>
    </div>

</div>

<?= $this->endSection(); ?>