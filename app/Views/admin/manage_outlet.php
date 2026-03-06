<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<form method="post" action="/admin/outlets/save" class="mb-4">

    <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">

    <div class="row mb-2">

        <div class="col-md-4">
            <label>Nama Outlet</label>
            <input name="nama_outlet" value="<?= $edit['nama_outlet'] ?? '' ?>" class="form-control">
        </div>

        <div class="col-md-4">
            <label>Latitude</label>
            <input name="lat" value="<?= $edit['lat'] ?? '' ?>" class="form-control">
        </div>

        <div class="col-md-4">
            <label>Longitude</label>
            <input name="lng" value="<?= $edit['lng'] ?? '' ?>" class="form-control">
        </div>

    </div>

    <div class="mb-2">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control"><?= $edit['alamat'] ?? '' ?></textarea>
    </div>

    <button class="btn btn-success">Simpan</button>

</form>

<hr>

<form method="get" action="/admin/outlets" class="row mb-3">
    <div class="col-md-3">
        <input type="text" name="search" value="<?= $search ?? '' ?>"
            class="form-control" placeholder="Cari nama outlet">
    </div>
    <div class="col-md-2">
        <button class="btn btn-primary w-100">Search</button>
    </div>
    <div class="col-md-2">
        <a href="/admin/outlets" class="btn btn-secondary w-100">Reset</a>
    </div>
</form>

<table class="table table-bordered">
    <tr>
        <th>Nama Outlet</th>
        <th>Alamat</th>
        <th>Latitude</th>
        <th>Longitude</th>
        <th>Aksi</th>
    </tr>

    <?php foreach ($outlets as $o): ?>
        <tr>
            <td><?= $o['nama_outlet'] ?></td>
            <td><?= $o['alamat'] ?></td>
            <td><?= $o['lat'] ?></td>
            <td><?= $o['lng'] ?></td>
            <td>
                <a href="/admin/outlets?edit=<?= $o['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="/admin/outlets/delete/<?= $o['id'] ?>" class="btn btn-danger btn-sm">Hapus</a>
            </td>
        </tr>
    <?php endforeach; ?>

</table>

<?= $this->endSection(); ?>