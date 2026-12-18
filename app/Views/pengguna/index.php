<?php /** @var array $users */ ?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Pengguna<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-head">
    <h3>Pengguna</h3>
    <a href="<?= base_url('pengguna/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Pengguna
    </a>
</div>

<div class="card">
    <div class="card-body p-0 table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th width="80">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= esc($u['nama']) ?></td>
                    <td><?= esc($u['username']) ?></td>
                    <td><span class="badge bg-<?= $u['role'] === 'admin' ? 'primary' : 'secondary' ?>"><?= esc($u['role']) ?></span></td>
                    <td>
                        <?= (int) $u['aktif'] === 1
                            ? '<span class="badge bg-success">Aktif</span>'
                            : '<span class="badge bg-danger">Nonaktif</span>' ?>
                    </td>
                    <td>
                        <a href="<?= base_url('pengguna/edit/' . $u['id']) ?>" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
