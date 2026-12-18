<?php
/**
 * @var string $title
 * @var string $action
 * @var array|null $pelanggan
 */
$errors = session()->getFlashdata('errors') ?? [];
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?><?= esc($title) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-head"><h3><?= esc($title) ?></h3></div>

<div class="card">
    <div class="card-body">
        <form action="<?= $action ?>" method="post">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="nama"
                       class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>"
                       value="<?= esc(old('nama', $pelanggan['nama'] ?? '')) ?>"
                       placeholder="Budi Santoso">
                <div class="invalid-feedback"><?= esc($errors['nama'] ?? '') ?></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Telepon</label>
                <input type="text" name="telepon" inputmode="numeric"
                       class="form-control <?= isset($errors['telepon']) ? 'is-invalid' : '' ?>"
                       value="<?= esc(old('telepon', $pelanggan['telepon'] ?? '')) ?>"
                       placeholder="081234567890">
                <div class="invalid-feedback"><?= esc($errors['telepon'] ?? '') ?></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat <span class="text-muted">(opsional)</span></label>
                <textarea name="alamat" rows="3"
                          class="form-control <?= isset($errors['alamat']) ? 'is-invalid' : '' ?>"
                          placeholder="Jl. Contoh No. 1"><?= esc(old('alamat', $pelanggan['alamat'] ?? '')) ?></textarea>
                <div class="invalid-feedback"><?= esc($errors['alamat'] ?? '') ?></div>
            </div>

            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
            <a href="<?= base_url('pelanggan') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
