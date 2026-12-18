<?php
/**
 * @var string $title
 * @var string $action
 * @var array|null $layanan
 */
$errors = session()->getFlashdata('errors') ?? [];
$satuan = old('satuan', $layanan['satuan'] ?? 'kg');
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
                <label class="form-label">Nama Layanan</label>
                <input type="text" name="nama_layanan"
                       class="form-control <?= isset($errors['nama_layanan']) ? 'is-invalid' : '' ?>"
                       value="<?= esc(old('nama_layanan', $layanan['nama_layanan'] ?? '')) ?>"
                       placeholder="Contoh: Cuci Kiloan Reguler">
                <div class="invalid-feedback"><?= esc($errors['nama_layanan'] ?? '') ?></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga (Rp)</label>
                <input type="number" name="harga"
                       class="form-control <?= isset($errors['harga']) ? 'is-invalid' : '' ?>"
                       value="<?= esc(old('harga', $layanan['harga'] ?? '')) ?>"
                       placeholder="7000">
                <div class="invalid-feedback"><?= esc($errors['harga'] ?? '') ?></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Satuan</label>
                <select name="satuan" class="form-select <?= isset($errors['satuan']) ? 'is-invalid' : '' ?>">
                    <option value="kg" <?= $satuan === 'kg' ? 'selected' : '' ?>>Kilogram (kg)</option>
                    <option value="pcs" <?= $satuan === 'pcs' ? 'selected' : '' ?>>Satuan (pcs)</option>
                </select>
                <div class="invalid-feedback"><?= esc($errors['satuan'] ?? '') ?></div>
            </div>

            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
            <a href="<?= base_url('layanan') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
