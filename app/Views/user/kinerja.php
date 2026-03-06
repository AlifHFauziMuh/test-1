<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<div class="container mt-4">
    <!-- Debug Session (sementara, bisa dihapus setelah fix) -->
    <div class="card mb-3 border-danger">
        <div class="card-body">
            <h6>Debug Session</h6>
            <pre><?= print_r(session()->get(), true) ?></pre>
        </div>
    </div>

    <!-- Informasi User -->
    <div class="card mb-3 shadow-sm">
        <div class="card-body">
            <h6><i class="fa-solid fa-id-card"></i> Informasi User</h6>
            <hr>
            <p><strong>Nama:</strong> <?= session()->get('nama') ?></p>
            <p><strong>Divisi:</strong> <?= session()->get('divisi') ?></p>
        </div>
    </div>

    <!-- Form Input Kegiatan -->
    <div class="card p-3 mb-3 shadow-sm">
        <h6><i class="bi bi-folder-plus"></i> Tambah Kegiatan</h6>
        <form action="/user/kinerja/store" method="post" enctype="multipart/form-data" id="kinerjaForm">
            <input type="date" name="tanggal" class="form-control mb-2" required>
            <textarea name="kegiatan" class="form-control mb-2" placeholder="Tulis kegiatan..." required></textarea>

            <!-- Container untuk semua input file -->
            <div id="fileInputs">
                <div class="mb-2">
                    <input type="file" name="files[]" class="form-control">
                </div>
            </div>

            <!-- Tombol Tambah File -->
            <button type="button" id="addFileBtn" class="btn btn-outline-secondary mb-2">
                <i class="fa fa-plus"></i> Tambah File
            </button>

            <!-- Preview File Terpilih -->
            <ul id="fileList"></ul>

            <button type="submit" class="btn btn-primary">
                <i class="fa fa-save"></i> Simpan
            </button>
        </form>
    </div>

    <!-- FILTER -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="get" class="row g-2 align-items-end">

                <div class="col-md-4">
                    <label class="form-label">Bulan</label>
                    <select class="form-select" name="bulan">
                        <?php for ($m = 1; $m <= 12; $m++): ?>
                            <option value="<?= $m ?>" <?= ($filterBulan == $m) ? 'selected' : '' ?>>
                                <?= bulanIndo($m) ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Tahun</label>
                    <input type="number"
                        class="form-control"
                        name="tahun"
                        value="<?= $filterTahun ?>">
                </div>

                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">
                        Filter
                    </button>
                </div>

            </form>
        </div>
    </div>

    <!-- Tabel Data Laporan -->
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kegiatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($laporan)): ?>
                        <?php foreach ($laporan as $row): ?>
                            <tr>
                                <!-- <td><?= date('l, d F Y', strtotime($row['tanggal'])) ?></td> -->
                                <td><?= tanggalIndo($row['tanggal']) ?></td>
                                <td><?= esc($row['kegiatan']) ?></td>
                                <td>
                                    <a href="/user/kinerja/detail/<?= $row['id'] ?>" class="btn btn-info btn-sm">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                    <form action="/user/kinerja/delete/<?= $row['id'] ?>"
                                        method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">
                                        <?= csrf_field(); ?>
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-center">Belum ada laporan</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
    // Tambah input file baru
    document.getElementById('addFileBtn').addEventListener('click', function() {
        const container = document.getElementById('fileInputs');

        const div = document.createElement('div');
        div.classList.add('mb-2');

        const input = document.createElement('input');
        input.type = 'file';
        input.name = 'files[]';
        input.classList.add('form-control');

        // Jika mau, bisa langsung preview per input
        input.addEventListener('change', updateFileList);

        div.appendChild(input);
        container.appendChild(div);
    });

    // Update preview file
    function updateFileList() {
        const fileList = document.getElementById('fileList');
        fileList.innerHTML = '';

        const inputs = document.querySelectorAll('input[type="file"]');
        inputs.forEach(input => {
            for (let i = 0; i < input.files.length; i++) {
                const li = document.createElement('li');
                li.textContent = input.files[i].name;
                fileList.appendChild(li);
            }
        });
    }

    // Preview awal untuk input pertama
    document.querySelector('input[type="file"]').addEventListener('change', updateFileList);
</script>

<?= $this->endSection(); ?>