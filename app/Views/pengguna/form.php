<?php
/**
 * @var string $title
 * @var string $action
 * @var array|null $user
 */
$errors = session()->getFlashdata('errors') ?? [];
$edit   = $user !== null;
$self   = $edit && (int) $user['id'] === (int) session('user_id');
$role   = old('role', $user['role'] ?? 'kasir');
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?><?= esc($title) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-head"><h3><?= esc($title) ?></h3></div>

<div class="card" style="max-width:560px">
    <div class="card-body">
        <form action="<?= $action ?>" method="post" autocomplete="off">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>"
                       value="<?= esc(old('nama', $user['nama'] ?? '')) ?>">
                <div class="invalid-feedback"><?= esc($errors['nama'] ?? '') ?></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control <?= isset($errors['username']) ? 'is-invalid' : '' ?>"
                       value="<?= esc(old('username', $user['username'] ?? '')) ?>">
                <div class="invalid-feedback"><?= esc($errors['username'] ?? '') ?></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" autocomplete="new-password"
                       class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>">
                <div class="invalid-feedback"><?= esc($errors['password'] ?? '') ?></div>
                <?php if ($edit): ?>
                    <div class="form-text">Kosongkan jika tidak ingin mengganti password.</div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label">Role</label>
                <select name="role" class="form-select <?= isset($errors['role']) ? 'is-invalid' : '' ?>" <?= $self ? 'disabled' : '' ?>>
                    <option value="kasir" <?= $role === 'kasir' ? 'selected' : '' ?>>Kasir</option>
                    <option value="admin" <?= $role === 'admin' ? 'selected' : '' ?>>Admin</option>
                </select>
                <div class="invalid-feedback"><?= esc($errors['role'] ?? '') ?></div>
            </div>

            <?php if ($edit): ?>
                <div class="form-check mb-3">
                    <input type="checkbox" class="form-check-input" id="aktif" name="aktif" value="1"
                           <?= (int) $user['aktif'] === 1 ? 'checked' : '' ?> <?= $self ? 'disabled' : '' ?>>
                    <label class="form-check-label" for="aktif">Akun aktif</label>
                </div>
                <?php if ($self): ?>
                    <div class="form-text mb-3">Anda tidak bisa mengubah role atau menonaktifkan akun sendiri.</div>
                <?php endif; ?>
            <?php endif; ?>

            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
            <a href="<?= base_url('pengguna') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
