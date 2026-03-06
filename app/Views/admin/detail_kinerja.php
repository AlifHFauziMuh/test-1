<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<div class="container mt-4">

    <h3><i class="fa fa-eye"></i> Detail Laporan</h3>
    <hr>

    <!-- Informasi User & Laporan -->
    <div class="card mb-3 shadow-sm">
        <div class="card-body">
            <p><strong>Nama:</strong> <?= isset($laporan['nama']) ? esc($laporan['nama']) : '-' ?></p>
            <p><strong>Divisi:</strong> <?= isset($laporan['divisi']) ? esc($laporan['divisi']) : '-' ?></p>
            <p><strong>Tanggal:</strong> <?= isset($laporan['tanggal']) ? tanggalIndo($laporan['tanggal']) : '-' ?></p>
            <p><strong>Kegiatan:</strong></p>
            <p><?= isset($laporan['kegiatan']) ? (esc($laporan['kegiatan'])) : '-' ?></p>
        </div>
    </div>

    <!-- File Laporan -->
    <div class="card shadow-sm">
        <div class="card-body">
            <h6><i class="fa fa-file"></i> File Lampiran</h6>
            <hr>
            <?php if(!empty($files) && is_array($files)): ?>
                <ul class="list-group">
                    <?php foreach($files as $file): ?>
                        <?php if(isset($file['file_name'], $file['file_path'])): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <?= esc($file['file_name']) ?>
                            <a href="/<?= esc($file['file_path']) ?>" target="_blank" class="btn btn-sm btn-primary">
                                <i class="fa fa-download"></i> Download
                            </a>
                        </li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="text-muted">Tidak ada file lampiran.</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="mt-3">
        <a href="/admin/kinerja" class="btn btn-secondary">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>
    </div>

</div>

<?= $this->endSection(); ?>
