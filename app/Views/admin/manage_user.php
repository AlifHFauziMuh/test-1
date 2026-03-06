<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<form method="post" action="/admin/users/save" class="mb-4">

    <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">

    <div class="row mb-2">
        <div class="col-md-4">
            <label>Nama</label>
            <input name="nama" value="<?= $edit['nama'] ?? '' ?>" class="form-control">
        </div>

        <div class="col-md-4">
            <label>Username</label>
            <input name="email" value="<?= $edit['email'] ?? '' ?>" class="form-control">
        </div>

        <div class="col-md-4">
            <label>Password <?= $edit ? '(kosongi jika tidak diubah)' : '' ?></label>
            <input type="password" name="password" class="form-control">
        </div>
    </div>

    <div class="row mb-2">
        <div class="col-md-4">
            <label>Divisi</label>
            <select name="divisi" id="divisi" class="form-control">
                <option value="">-- Pilih Divisi --</option>

                <option value="HRD" <?= (isset($edit) && $edit['divisi'] == 'HRD') ? 'selected' : '' ?>>HRD</option>

                <option value="Marketing dan Kerjasama"
                    <?= (isset($edit) && $edit['divisi'] == 'Marketing dan Kerjasama') ? 'selected' : '' ?>>
                    Marketing dan Kerjasama
                </option>

                <option value="Keuangan" <?= (isset($edit) && $edit['divisi'] == 'Keuangan') ? 'selected' : '' ?>>Keuangan</option>

                <option value="Audit" <?= (isset($edit) && $edit['divisi'] == 'Audit') ? 'selected' : '' ?>>Audit</option>

                <option value="General Affair" <?= (isset($edit) && $edit['divisi'] == 'General Affair') ? 'selected' : '' ?>>
                    General Affair
                </option>

                <option value="Gudang dan Rumah Tangga"
                    <?= (isset($edit) && $edit['divisi'] == 'Gudang dan Rumah Tangga') ? 'selected' : '' ?>>
                    Gudang dan Rumah Tangga
                </option>

                <option value="RND" <?= (isset($edit) && $edit['divisi'] == 'RND') ? 'selected' : '' ?>>RND</option>

                <option value="Purchasing" <?= (isset($edit) && $edit['divisi'] == 'Purchasing') ? 'selected' : '' ?>>
                    Purchasing
                </option>

                <option value="Business Development"
                    <?= (isset($edit) && $edit['divisi'] == 'Business Development') ? 'selected' : '' ?>>
                    Business Development
                </option>

                <option value="Pengawas Internal"
                    <?= (isset($edit) && $edit['divisi'] == 'Pengawas Internal') ? 'selected' : '' ?>>
                    Pengawas Internal
                </option>

                <option value="Operasional"
                    <?= (isset($edit) && $edit['divisi'] == 'Operasional') ? 'selected' : '' ?>>
                    Operasional
                </option>

            </select>
        </div>

        <div class="col-md-4">
            <label>Posisi</label>
            <div id="posisi-wrapper">
                <input name="posisi" id="posisi"
                    value="<?= $edit['posisi'] ?? '' ?>" class="form-control">
            </div>
        </div>
        
        <div class="col-md-4">
            <label>Email</label>
            <div id="posisi-wrapper">
                <input name="email_asli" id="email_asli"
                    value="<?= $edit['email_asli'] ?? '' ?>" class="form-control">
            </div>
        </div>
    </div>

    <div class="row mb-2">
        <div class="col-md-4">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control"><?= $edit['alamat'] ?? '' ?></textarea>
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

    <div class="row mb-3">
        <div class="col-md-3 mt-4">
            <button class="btn btn-success">Simpan</button>
        </div>
    </div>

</form>

<hr>

<form method="get" action="/admin/users" class="row mb-3">

    <div class="col-md-3">
        <input type="text" name="search" value="<?= $search ?? '' ?>"
            class="form-control" placeholder="Cari nama">
    </div>

    <div class="col-md-3">
        <select name="divisi" class="form-control">
            <option value="">-- Semua Divisi --</option>

            <?php foreach ($divisi_list as $d): ?>
                <option value="<?= $d ?>"
                    <?= ($filter_divisi == $d) ? 'selected' : '' ?>>
                    <?= $d ?>
                </option>
            <?php endforeach; ?>

        </select>
    </div>

    <div class="col-md-2">
        <button class="btn btn-primary w-100">Filter</button>
    </div>

    <div class="col-md-2">
        <a href="/admin/users" class="btn btn-secondary w-100">Reset</a>
    </div>

</form>

<table class="table table-bordered table-striped">
    <tr>
        <th>Nama</th>
        <th>Username</th>
        <th>Divisi</th>
        <th>Posisi</th>
        <th>Aksi</th>
    </tr>

    <?php foreach ($users as $u): ?>
        <tr>
            <td><?= $u['nama'] ?></td>
            <td><?= $u['email'] ?></td>
            <td><?= $u['divisi'] ?></td>
            <td><?= $u['posisi'] ?></td>
            <td>
                <a href="/admin/users?edit=<?= $u['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="/admin/users/delete/<?= $u['id'] ?>" class="btn btn-danger btn-sm">Hapus</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<script>
    function setPosisi(divisi, selected = '') {

        const wrapper = document.getElementById('posisi-wrapper');

        if (divisi === 'Operasional') {

            wrapper.innerHTML = `
            <select name="posisi" class="form-control">
                <option value="">-- Pilih Posisi --</option>
                <option value="spv" ${selected==='spv'?'selected':''}>spv</option>
                <option value="ass_spv" ${selected==='ass_spv'?'selected':''}>ass_spv</option>
                <option value="spv_bonang" ${selected==='spv_bonang'?'selected':''}>spv_bonang</option>
                <option value="sar" ${selected==='sar'?'selected':''}>sar</option>
                <option value="training" ${selected==='training'?'selected':''}>training</option>
            </select>
        `;

        } else {

            wrapper.innerHTML = `
            <input name="posisi" class="form-control" value="${selected}">
        `;
        }
    }

    document.addEventListener('DOMContentLoaded', function() {

        const divisiSelect = document.getElementById('divisi');

        divisiSelect.addEventListener('change', function() {
            setPosisi(this.value);
        });

        // saat edit
        setPosisi(divisiSelect.value, "<?= $edit['posisi'] ?? '' ?>");
    });
</script>

<?= $this->endSection(); ?>