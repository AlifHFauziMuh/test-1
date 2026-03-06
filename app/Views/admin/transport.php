<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<?php

use App\Models\OutletModel;

$outletModel = new OutletModel();
$totalBulanan = 0;

// Ambil filter
$filterUserId = isset($_GET['user_id']) ? $_GET['user_id'] : '';
$filterBulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$filterTahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

// Mapping user id ke nama
$userMap = [];
foreach ($users as $u) {
    $userMap[$u['id']] = $u['nama'];
}
?>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<div class="container py-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h4 class="mb-0">Data Transport</h4>
        <a href="<?= base_url('/admin/transport/form') ?>" class="btn btn-primary">
            + Input Transport
        </a>
    </div>

    <!-- FILTER -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="get" class="row g-2 align-items-end">

                <div class="col-md-3">
                    <label class="form-label">Nama</label>
                    <select class="form-select select2-user" name="user_id">
                        <option value="">Semua User</option>
                        <?php foreach ($users as $u): ?>
                            <option value="<?= $u['id'] ?>" <?= ($filterUserId == $u['id']) ? 'selected' : '' ?>>
                                <?= esc($u['nama']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3">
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

                <div class="col-md-2">
                    <label class="form-label">Tahun</label>
                    <input type="number" class="form-control" name="tahun" value="<?= $filterTahun ?>">
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>

            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h6>Download: </h6>
            <a href="<?= base_url('/admin/transport/export?user_id=' . $filterUserId . '&bulan=' . $filterBulan . '&tahun=' . $filterTahun) ?>" class="btn btn-success">
                <i class="bi bi-filetype-xlsx"></i> Excel
            </a>
            <a href="<?= base_url('/admin/transport/export-rekap?bulan=' . $filterBulan . '&tahun=' . $filterTahun) ?>" class="btn btn-success">
                <i class="bi bi-filetype-xlsx"></i> Akumulasi Transport
            </a>
            <a href="<?= base_url('/admin/transport/send-email?bulan=' . $filterBulan . '&tahun=' . $filterTahun) ?>" class="btn btn-success" onclick="return confirm('Konfirmasi mengirimkan laporan ke semua user?');">
                <i class="bi bi-filetype-xlsx"></i> Kirim Email ke Semua User
            </a>
        </div>
    </div>
    <br>

    <!-- TABEL DATA -->
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">

                    <thead class="table-light">
                        <tr>
                            <th>Nama</th>
                            <th>Tanggal</th>
                            <th>Outlet Dikunjungi</th>
                            <th>Total</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($transport)) : ?>
                            <?php foreach ($transport as $row) :
                                // filter berdasarkan user, bulan, tahun
                                if ($filterUserId && $row['user_id'] != $filterUserId) continue;
                                if (date('m', strtotime($row['tanggal'])) != $filterBulan) continue;
                                if (date('Y', strtotime($row['tanggal'])) != $filterTahun) continue;

                                $totalBulanan += $row['total'];
                            ?>

                                <tr>
                                    <td><?= esc($userMap[$row['user_id']] ?? '-') ?></td>
                                    <!-- <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td> -->
                                    <td><?= tanggalIndo($row['tanggal']) ?></td>

                                    <td>
                                        <?php for ($i = 1; $i <= 10; $i++): ?>
                                            <?php if (!empty($row["outlet{$i}_id"])) :
                                                $outlet = $outletModel->find($row["outlet{$i}_id"]);
                                                $jarakTampil = ($i == 1) ? $row["jarak{$i}"] * 2 : $row["jarak{$i}"];
                                            ?>
                                                <?= esc($outlet['nama_outlet'] ?? '-') ?>
                                                - <?= round($jarakTampil, 1) ?> KM
                                                - Rp <?= number_format($row["biaya{$i}"], 0, ',', '.') ?><br>

                                            <?php elseif (!empty($row["outlet{$i}_label"])) :
                                                // === CUSTOM OUTLET ===
                                                $jarakTampil = ($i == 1) ? $row["jarak{$i}"] * 2 : $row["jarak{$i}"];
                                            ?>
                                                <?= esc($row["outlet{$i}_label"]) ?>
                                                - <?= round($jarakTampil, 1) ?> KM
                                                - Rp <?= number_format($row["biaya{$i}"], 0, ',', '.') ?><br>
                                            <?php endif; ?>
                                        <?php endfor; ?>

                                        <?php
                                        // Jika tidak ada outlet sama sekali
                                        $cekOutlet = false;
                                        for ($i = 1; $i <= 10; $i++) {
                                            if (!empty($row["outlet{$i}_id"]) || !empty($row["outlet{$i}_label"])) {
                                                $cekOutlet = true;
                                                break;
                                            }
                                        }

                                        if (!$cekOutlet) {
                                            echo "<span class='badge bg-secondary'> - - - L I B U R - - - </span>";
                                        }
                                        ?>
                                    </td>

                                    <td class="total-text">
                                        Rp <?= number_format($row['total'], 0, ',', '.') ?>
                                    </td>

                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="<?= base_url('/admin/transport/form?id=' . $row['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
                                            <a href="<?= base_url('/admin/transport/delete/' . $row['id']) ?>" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                                        </div>
                                    </td>
                                </tr>

                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center">Belum ada data transport</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>

                </table>
            </div>
        </div>
    </div>

    <!-- TOTAL BULAN -->
    <div class="card shadow-sm mt-4">
        <div class="card-body d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Total Keseluruhan</h5>
            <h4 class="mb-0 total-text">
                Rp <?= number_format($totalBulanan, 0, ',', '.') ?>
            </h4>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        $('.select2-user').select2({
            placeholder: "Pilih user...",
            allowClear: true,
            width: '100%'
        });
    });
</script>

<?= $this->endSection(); ?>