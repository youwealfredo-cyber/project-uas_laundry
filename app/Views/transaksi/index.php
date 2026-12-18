<?php
/**
 * @var array $transaksi
 * @var \CodeIgniter\Pager\Pager $pager
 * @var string $status
 * @var string $keyword
 */
$badge = ['diterima' => 'secondary', 'dicuci' => 'info', 'selesai' => 'warning', 'diambil' => 'success'];
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Transaksi<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-head">
    <h3>Transaksi</h3>
    <a href="<?= base_url('transaksi/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Order Baru
    </a>
</div>

<div class="mb-3 d-flex flex-wrap gap-2">
    <a href="<?= base_url('transaksi') ?>" class="btn btn-sm <?= $status === '' ? 'btn-dark' : 'btn-outline-dark' ?>">Semua</a>
    <?php foreach (\App\Models\TransaksiModel::STATUS as $key => $label): ?>
        <a href="<?= base_url('transaksi?status=' . $key) ?>"
           class="btn btn-sm <?= $status === $key ? 'btn-' . $badge[$key] : 'btn-outline-' . $badge[$key] ?>">
            <?= $label ?>
        </a>
    <?php endforeach; ?>
</div>

<form method="get" action="<?= base_url('transaksi') ?>" class="row g-2 mb-3">
    <?php if ($status !== ''): ?>
        <input type="hidden" name="status" value="<?= esc($status) ?>">
    <?php endif; ?>
    <div class="col-md-5">
        <input type="text" name="q" class="form-control" placeholder="Cari no. nota atau nama pelanggan"
               value="<?= esc($keyword) ?>">
    </div>
    <div class="col-auto">
        <button class="btn btn-outline-primary"><i class="bi bi-search"></i> Cari</button>
    </div>
</form>

<div class="card">
    <div class="card-body p-0 table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>No. Nota</th>
                    <th>Pelanggan</th>
                    <th>Tgl Masuk</th>
                    <th class="text-end">Total</th>
                    <th>Pembayaran</th>
                    <th>Status</th>
                    <th width="80">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($transaksi)): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada transaksi.</td></tr>
            <?php endif; ?>

            <?php foreach ($transaksi as $row): ?>
                <tr>
                    <td><?= esc($row['no_nota']) ?></td>
                    <td><?= esc($row['nama']) ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($row['tgl_masuk'])) ?></td>
                    <td class="text-end">Rp <?= number_format($row['total'], 0, ',', '.') ?></td>
                    <td>
                        <?php if ($row['bayar'] >= $row['total']): ?>
                            <span class="badge bg-success">Lunas</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Belum lunas</span>
                        <?php endif; ?>
                    </td>
                    <td><span class="badge bg-<?= $badge[$row['status']] ?>"><?= \App\Models\TransaksiModel::STATUS[$row['status']] ?></span></td>
                    <td>
                        <a href="<?= base_url('transaksi/detail/' . $row['id']) ?>" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3"><?= $pager->links() ?></div>
<?= $this->endSection() ?>
