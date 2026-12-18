<?php $errors = session()->getFlashdata('errors') ?? []; ?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Ganti Password<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-head"><h3>Ganti Password</h3></div>

<div class="card" style="max-width:480px">
    <div class="card-body">
        <form action="<?= base_url('akun/password') ?>" method="post">
            <?= csrf_field() ?>

            <?php foreach (
                [
                    'password_lama' => ['Password lama', 'current-password'],
                    'password_baru' => ['Password baru (minimal 8 karakter)', 'new-password'],
                    'konfirmasi'    => ['Ulangi password baru', 'new-password'],
                ] as $name => [$label, $auto]
            ): ?>
                <div class="mb-3">
                    <label class="form-label"><?= $label ?></label>
                    <input type="password" name="<?= $name ?>" autocomplete="<?= $auto ?>"
                        class="form-control <?= isset($errors[$name]) ? 'is-invalid' : '' ?>">
                    <div class="invalid-feedback"><?= esc($errors[$name] ?? '') ?></div>
                </div>
            <?php endforeach; ?>

            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
            <a href="<?= base_url('dashboard') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>