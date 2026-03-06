<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-4">
    <h2>Dashboard Absensi</h2>

    <!-- Upload Excel -->
    <div class="card mb-4">
        <div class="card-body">
            <h5>Upload Excel (Replace Bulan Ini)</h5>
            <form method="post" enctype="multipart/form-data" action="<?= base_url('/admin/uploadExcel') ?>" class="row g-3">
                <input type="hidden" name="bulan" value="<?= $bulan ?>">
                <input type="hidden" name="tahun" value="<?= $tahun ?>">
                <div class="col-auto">
                    <input type="file" name="file_excel" class="form-control" required>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">Upload</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <h5>Filter Data Absensi</h5>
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
                <div class="col-md-4">
                    <label>Divisi</label>
                    <select name="divisi" class="form-select">
                        <option value="">-- Semua Divisi --</option>
                        <?php
                        $divisi_list = ['HRD', 'Marketing dan Kerjasama', 'Keuangan', 'Audit', 'General Affair', 'RND', 'Purchasing', 'Operasional'];
                        foreach ($divisi_list as $d):
                            $selected = ($divisi ?? '') == $d ? 'selected' : '';
                        ?>
                            <option value="<?= $d ?>" <?= $selected ?>><?= $d ?></option>
                        <?php endforeach; ?>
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
                    <th>Nama</th>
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
                <?php foreach ($users as $u): ?>
                    <?php
                    $countHadir = $countIzin = $countSakit = $countAlfa = $countLibur = $totalTerlambat = 0;
                    ?>
                    <tr>
                        <td class="fw-bold text-start"><?= $u['nama'] ?></td>
                        <?php for ($i = 1; $i <= $jumlahHari; $i++):
                            $tanggalFull = "$tahun-$bulan-$i";
                            $dayOfWeek = date('N', strtotime($tanggalFull));
                            $isWeekend = ($dayOfWeek >= 6);
                            if (isset($liburArray[$i]) && $liburArray[$i]) $isWeekend = true;

                            $dataCell = $grid[$u['id']][$i] ?? null;
                            $status = $dataCell['status'] ?? '';
                            $jam = $dataCell['jam_masuk'] ?? '';
                            $terlambat = $dataCell['terlambat_menit'] ?? 0;

                            switch ($status) {
                                case 'Hadir':
                                    $countHadir++;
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

                            if ($status == 'Hadir') {
                                $totalTerlambat += $terlambat;
                            }
                        ?>
                            <td class="<?= $status ?> <?= $isWeekend ? 'table-secondary' : '' ?>"
                                style="cursor:pointer;"
                                data-user="<?= $u['id'] ?>"
                                data-hari="<?= $i ?>"
                                data-status="<?= $status ?>"
                                data-jam="<?= $jam ?>"
                                onclick="editCell(this)">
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
                            $totalHariKerja = $jumlahHari - count(array_filter($liburArray ?? [], fn($v) => $v));
                            $persentase = $totalHariKerja > 0 ? round(($countHadir / $totalHariKerja) * 100, 2) : 0;
                            echo $persentase . '%';
                            ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Modal Bootstrap -->
    <div class="modal fade" id="modalAbsensi" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Absensi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Status</label>
                        <select id="status" class="form-select">
                            <option value="Hadir">Hadir</option>
                            <option value="Izin">Izin</option>
                            <option value="Sakit">Sakit</option>
                            <option value="Alfa">Alfa</option>
                            <option value="Libur">Libur</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Jam Masuk</label>
                        <input type="time" id="jam" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" onclick="save()" class="btn btn-primary">Simpan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    let selectedUser, selectedHari;

    function editCell(td) {
        selectedUser = td.dataset.user;
        selectedHari = td.dataset.hari;
        document.getElementById('status').value = td.dataset.status || '';
        document.getElementById('jam').value = td.dataset.jam || '';
        const modalEl = document.getElementById('modalAbsensi');
        const modal = new bootstrap.Modal(modalEl);
        modal.show();
    }

    function save() {
        let status = document.getElementById('status').value;
        let jam = document.getElementById('jam').value;

        fetch("<?= base_url('admin/updateAbsensi') ?>", {
            method: "POST",
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                user_id: selectedUser,
                hari: selectedHari,
                status: status,
                jam_masuk: jam,
                bulan: <?= $bulan ?>,
                tahun: <?= $tahun ?>
            })
        }).then(r => r.json()).then(res => location.reload());
    }
</script>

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