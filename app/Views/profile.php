<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<h3>Profil Saya</h3>

<?php if(session()->getFlashdata('success')): ?>
<div class="alert alert-success">
    <?= session()->getFlashdata('success') ?>
</div>
<?php endif; ?>

<form method="post" action="/profile/update">

<div class="row mb-3">
    <div class="col-md-4">
        <label>Nama</label>
        <input name="nama" value="<?= $user['nama'] ?>" class="form-control">
    </div>

    <div class="col-md-4">
        <label>Username</label>
        <input name="email" value="<?= $user['email'] ?>" class="form-control">
    </div>

    <div class="col-md-4">
        <label>Password Baru (opsional)</label>
        <input type="password" name="password" class="form-control">
    </div>
</div>

<button class="btn btn-primary">Update Profil</button>

</form>

<?= $this->endSection(); ?>
