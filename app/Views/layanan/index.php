<?php

/**
 * @var array $layanan
 * @var \CodeIgniter\Pager\Pager $pager
 */
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Layanan<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-head">
    <h3>Data Layanan</h3>
    <a href="<?= base_url('layanan/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Layanan
    </a>
</div>

<div class="card">
    <div class="card-body p-0 table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th width="60">No</th>
                    <th>Nama Layanan</th>
                    <th>Harga</th>
                    <th>Satuan</th>
                    <th width="160">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($layanan)): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada data layanan.</td>
                    </tr>
                <?php endif; ?>

                <?php
                $no = 1 + (10 * ($pager->getCurrentPage() - 1));
                foreach ($layanan as $row): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= esc($row['nama_layanan']) ?></td>
                        <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                        <td><span class="badge bg-secondary"><?= esc($row['satuan']) ?></span></td>
                        <td>
                            <a href="<?= base_url('layanan/edit/' . $row['id']) ?>" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="<?= base_url('layanan/delete/' . $row['id']) ?>" method="post" class="d-inline"
                                onsubmit="return confirm('Yakin hapus layanan ini?')">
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