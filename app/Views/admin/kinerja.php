<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<div class="container mt-4">

    <!-- Filter -->
    <div class="card mb-3 shadow-sm">
        <div class="card-body">
            <h6><i class="fa fa-filter"></i> Filter Data</h6>
            <form method="get" action="<?= base_url('admin/kinerja') ?>">
                <div class="row g-2">
                    <div class="col-md-3">
                        <input type="date" name="tanggal" class="form-control" value="<?= $_GET['tanggal'] ?? '' ?>">
                    </div>

                    <div class="col-md-5">
                        <select name="divisi" class="form-select">
                            <option value="">-- Semua Divisi --</option>
                            <?php
                            $divisi_list = ['HRD', 'Marketing dan Kerjasama', 'Keuangan', 'Audit', 'General Affair', 'RND', 'Purchasing', 'Operasional'];
                            foreach ($divisi_list as $d):
                                $selected = (isset($_GET['divisi']) && $_GET['divisi'] == $d) ? 'selected' : '';
                            ?>
                                <option value="<?= $d ?>" <?= $selected ?>><?= $d ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <button class="btn btn-primary w-100">
                            <i class="fa fa-search"></i> Filter
                        </button>
                    </div>

                    <div class="col-md-2">
                        <a href="<?= base_url('admin/kinerja/export') ?>?
        tanggal=<?= $_GET['tanggal'] ?? '' ?>&
        divisi=<?= $_GET['divisi'] ?? '' ?>"
                            class="btn btn-success w-100">
                            <i class="fa fa-file-excel"></i> Export Excel
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Data -->
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama</th>
                        <th>Divisi</th>
                        <th>Kegiatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($laporan)): ?>
                        <?php foreach ($laporan as $row): ?>
                            <tr>
                                <!-- <td><?= date('d F Y', strtotime($row['tanggal'])) ?></td> -->
                                <td><?= tanggalIndo($row['tanggal']) ?></td>
                                <td><?= $row['nama'] ?? 'User Dihapus' ?></td>
                                <td><?= $row['divisi'] ?? '-' ?></td>
                                <td><?= $row['kegiatan'] ?></td>
                                <td>
                                    <a href="<?= base_url('admin/kinerja/detail/' . $row['id']) ?>" class="btn btn-sm btn-primary">
                                        <i class="fa fa-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">Belum ada data laporan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?= $this->endSection(); ?>