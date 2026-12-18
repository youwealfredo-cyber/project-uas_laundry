<?php
/**
 * @var array $pelanggan
 * @var \CodeIgniter\Pager\Pager $pager
 * @var string $keyword
 */
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Pelanggan<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-head">
    <h3>Data Pelanggan</h3>
    <a href="<?= base_url('pelanggan/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Pelanggan
    </a>
</div>

<form method="get" action="<?= base_url('pelanggan') ?>" class="row g-2 mb-3">
    <div class="col-md-5">
        <input type="text" name="q" class="form-control" placeholder="Cari nama atau telepon"
               value="<?= esc($keyword) ?>">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-outline-primary"><i class="bi bi-search"></i> Cari</button>
        <?php if ($keyword !== ''): ?>
            <a href="<?= base_url('pelanggan') ?>" class="btn btn-outline-secondary">Reset</a>
        <?php endif; ?>
    </div>
</form>

<div class="card">
    <div class="card-body p-0 table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th width="60">No</th>
                    <th>Nama</th>
                    <th>Telepon</th>
                    <th>Alamat</th>
                    <th width="160">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($pelanggan)): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data pelanggan.</td></tr>
            <?php endif; ?>

            <?php
            $no = 1 + (10 * ($pager->getCurrentPage() - 1));
            foreach ($pelanggan as $row): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= esc($row['nama']) ?></td>
                    <td><?= esc($row['telepon']) ?></td>
                    <td><?= esc($row['alamat'] ?: '-') ?></td>
                    <td>
                        <a href="<?= base_url('pelanggan/edit/' . $row['id']) ?>" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="<?= base_url('pelanggan/delete/' . $row['id']) ?>" method="post" class="d-inline"
                              onsubmit="return confirm('Yakin hapus pelanggan ini?')">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    <?= $pager->links() ?>
</div>
<?= $this->endSection() ?>
