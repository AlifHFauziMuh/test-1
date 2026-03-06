<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<div class="container py-4">
    <h4 class="mb-4">Input Transport</h4>

    <form method="post" action="<?= base_url('/admin/transport/simpan') ?>">
        <?= csrf_field(); ?>
        <?php if (!empty($transport['id'])): ?>
            <input type="hidden" name="id" value="<?= $transport['id'] ?>">
        <?php endif; ?>

        <div class="mb-3">
            <label>User</label>
            <select class="form-select" name="user_id" id="userSelect" required>
                <option value="">-- Pilih User --</option>
                <?php foreach ($users as $u): ?>
                    <option value="<?= $u['id'] ?>"
                        <?= (!empty($transport['user_id']) && $transport['user_id'] == $u['id']) ? 'selected' : '' ?>>
                        <?= esc($u['nama']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control"
                value="<?= !empty($transport['tanggal']) ? $transport['tanggal'] : date('Y-m-d') ?>"
                required>
        </div>

        <!-- CONTAINER OUTLET -->
        <div id="outletContainer"></div>

        <button type="button" class="btn btn-primary btn-sm mb-3" id="addOutlet">
            + Tambah Outlet
        </button>

        <div class="alert alert-light border">
            <b>Live Preview</b>
            <hr>
            <div id="preview-list"></div>
            <hr>
            <b>Total : Rp <span id="total">0</span></b>
        </div>

        <button class="btn btn-primary w-100">SIMPAN</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    let existingTransport = <?= json_encode($transport ?? null); ?>;
</script>
<script>
    $(document).ready(function() {

        $('#userSelect').select2({
            width: '100%'
        });

        const maxOutlet = 10;

        function buildRow(no) {

            let disableDelete = no <= 2 ? 'd-none' : '';

            return `
            <div class="row mb-3 outlet-row">
                <div class="col-md-6">
                    <label class="outlet-label">Outlet ${no}</label>
                    <select class="form-select outletSelect" name="outlets[]">
                        <option value="">-- Kosong --</option>
                        <option value="custom">+ Custom Outlet</option>
                        <?php foreach ($outlets as $o): ?>
                            <option value="<?= $o['id'] ?>">
                                <?= esc($o['nama_outlet']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" 
                            class="btn btn-danger btn-sm removeOutlet ${disableDelete}">
                            Hapus
                    </button>
                </div>

                <div class="col-12 mt-3 custom-area d-none">
                    <div class="row">
                        <div class="col-md-4">
                            <input name="custom_nama[]" type="text" class="form-control custom-name" placeholder="Nama Tempat">
                        </div>
                        <div class="col-md-4">
                            <input name="custom_lat[]" type="text" class="form-control custom-lat" placeholder="Latitude">
                        </div>
                        <div class="col-md-4">
                            <input name="custom_lng[]" type="text" class="form-control custom-lng" placeholder="Longitude">
                        </div>
                    </div>
                </div>
            </div>`;
        }

        function getCurrentCount() {
            return $('.outlet-row').length;
        }

        function renumberOutlet() {
            $('.outlet-row').each(function(index) {

                let no = index + 1;

                $(this).find('.outlet-label').text('Outlet ' + no);

                let btn = $(this).find('.removeOutlet');

                if (no <= 2) {
                    btn.addClass('d-none');
                } else {
                    btn.removeClass('d-none');
                }

            });
        }

        // INIT OUTLET 1 & 2
        function initDefaultOutlet() {
            for (let i = 1; i <= 2; i++) {
                $('#outletContainer').append(buildRow(i));
            }
            $('.outletSelect').select2({
                width: '100%'
            });
        }

        function initFromEdit() {

            if (!existingTransport) {
                for (let i = 1; i <= 2; i++) {
                    $('#outletContainer').append(buildRow(i));
                }
                return;
            }

            let found = 0;

            for (let i = 1; i <= 10; i++) {

                let label = existingTransport['outlet' + i + '_label'];

                if (label) {

                    $('#outletContainer').append(buildRow(i));

                    let row = $('.outlet-row').last();

                    // cek custom atau database
                    if (existingTransport['outlet' + i + '_id']) {

                        row.find('.outletSelect')
                            .val(existingTransport['outlet' + i + '_id'])
                            .trigger('change');

                    } else {

                        row.find('.outletSelect')
                            .val('custom')
                            .trigger('change');

                        row.find('.custom-name')
                            .val(existingTransport['outlet' + i + '_label']);

                        row.find('.custom-lat')
                            .val(existingTransport['outletcustom' + i + '_lat']);

                        row.find('.custom-lng')
                            .val(existingTransport['outletcustom' + i + '_lng']);

                        row.find('.custom-area').removeClass('d-none');
                    }

                    found++;
                }
            }

            if (found < 2) {
                for (let i = found + 1; i <= 2; i++) {
                    $('#outletContainer').append(buildRow(i));
                }
            }

            setTimeout(function(){
                updatePreview();
            }, 300);
        }

        initFromEdit();
        $('.outletSelect').select2({
            width: '100%'
        });

        setTimeout(function(){
            updatePreview();
        }, 300);

        // TAMBAH OUTLET
        $('#addOutlet').click(function() {

            let current = getCurrentCount();

            if (current >= maxOutlet) {
                alert('Maksimal 10 outlet');
                return;
            }

            $('#outletContainer').append(buildRow(current + 1));
            $('.outletSelect').select2({
                width: '100%'
            });

            renumberOutlet();
        });

        // HAPUS OUTLET
        $(document).on('click', '.removeOutlet', function() {

            let row = $(this).closest('.outlet-row');
            let index = row.index() + 1;

            if (index <= 2) return; // safety

            row.remove();

            renumberOutlet();
            updatePreview();
        });

        // CUSTOM SHOW/HIDE
        $(document).on('change', '.outletSelect', function() {
            let row = $(this).closest('.outlet-row');

            if ($(this).val() === 'custom') {
                row.find('.custom-area').removeClass('d-none');
            } else {
                row.find('.custom-area').addClass('d-none');
            }

            updatePreview();
        });

        $(document).on('input', '.custom-name, .custom-lat, .custom-lng', function() {
            updatePreview();
        });

        $('#userSelect').on('change', function() {
            updatePreview();
        });

        function updatePreview() {

            let userId = $('#userSelect').val();

            if (!userId) {
                $('#preview-list').html('');
                $('#total').text('0');
                return;
            }

            let outlets = [];
            let customOutlets = [];

            $('.outlet-row').each(function() {

                let selected = $(this).find('.outletSelect').val();

                if (selected === 'custom') {
                    let name = $(this).find('.custom-name').val();
                    let lat = $(this).find('.custom-lat').val();
                    let lng = $(this).find('.custom-lng').val();

                    if (name && lat && lng) {
                        customOutlets.push({
                            nama: name,
                            latitude: lat,
                            longitude: lng
                        });
                    }

                } else if (selected !== '') {
                    outlets.push(selected);
                }

            });

            if (outlets.length === 0 && customOutlets.length === 0) {
                $('#preview-list').html('<i>LIBUR</i>');
                $('#total').text('0');
                return;
            }

            $.ajax({
                url: '<?= base_url("/admin/transport/preview") ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                    user_id: userId,
                    outlets: outlets,
                    custom_outlets: customOutlets
                },
                success: function(res) {

                    if (!res.status) {
                        $('#preview-list').html('<i>LIBUR</i>');
                        $('#total').text('0');
                        return;
                    }

                    let html = '';
                    let total = 0;

                    res.details.forEach(function(d, i) {

                        let jarak = d.jarak;
                        let biaya = d.biaya;

                        if (i === 0) {
                            jarak = jarak * 2;
                        }

                        html += `
                            ${d.nama_outlet}
                            - ${parseFloat(jarak).toFixed(2)} KM
                            - Rp ${biaya.toLocaleString()}
                            <br>
                        `;

                        total += biaya;
                    });

                    $('#preview-list').html(html);
                    $('#total').text(total.toLocaleString());
                }
            });
        }

    });
</script>

<?= $this->endSection(); ?>