<?php
/**
 * @var array $transaksi
 * @var array $items
 * @var array $pembayaran
 * @var string $waUrl
 */
$badge = ['diterima' => 'secondary', 'dicuci' => 'info', 'selesai' => 'warning', 'diambil' => 'success'];
$aksi  = ['diterima' => 'Mulai cuci', 'dicuci' => 'Tandai selesai', 'selesai' => 'Tandai diambil'];
$sisa  = $transaksi['total'] - $transaksi['bayar'];
$steps = \App\Models\TransaksiModel::STATUS;
$aktif = array_search($transaksi['status'], array_keys($steps), true);
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Nota <?= esc($transaksi['no_nota']) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-head">
    <h3 class="mb-0">Nota <?= esc($transaksi['no_nota']) ?></h3>
    <div class="d-flex gap-2">
        <a href="<?= base_url('transaksi/nota/' . $transaksi['id']) ?>" target="_blank" rel="noopener"
           class="btn btn-outline-dark btn-sm"><i class="bi bi-printer"></i> Cetak nota</a>
        <a href="<?= esc($waUrl) ?>" target="_blank" rel="noopener"
           class="btn btn-outline-success btn-sm"><i class="bi bi-whatsapp"></i> Kirim WhatsApp</a>
        <a href="<?= base_url('transaksi') ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="stepper">
    <?php $i = 0; foreach ($steps as $key => $label): ?>
        <div class="step <?= $i < $aktif ? 'done' : ($i === $aktif ? 'done current' : '') ?>">
            <span class="dot"><?= $i <= $aktif ? '<i class="bi bi-check-lg"></i>' : ($i + 1) ?></span>
            <?= $label ?>
        </div>
    <?php $i++; endforeach; ?>
</div>

<div class="row g-3">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="text-muted small">Pelanggan</div>
                        <div><strong><?= esc($transaksi['nama']) ?></strong></div>
                        <div><?= esc($transaksi['telepon']) ?></div>
                        <div class="text-muted small"><?= esc($transaksi['alamat'] ?: '-') ?></div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">Tanggal masuk</div>
                        <div><?= date('d/m/Y H:i', strtotime($transaksi['tgl_masuk'])) ?></div>
                        <div class="text-muted small mt-2">Estimasi selesai</div>
                        <div><?= $transaksi['tgl_selesai'] ? date('d/m/Y', strtotime($transaksi['tgl_selesai'])) : '-' ?></div>
                    </div>
                </div>
                <?php if (! empty($transaksi['catatan'])): ?>
                    <hr>
                    <div class="text-muted small">Catatan</div>
                    <div><?= esc($transaksi['catatan']) ?></div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-0 table-responsive">
                <table class="table mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Layanan</th>
                            <th class="text-end">Harga</th>
                            <th class="text-end">Jumlah</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($items as $it): ?>
                        <tr>
                            <td><?= esc($it['nama_layanan']) ?></td>
                            <td class="text-end">Rp <?= number_format($it['harga'], 0, ',', '.') ?>/<?= esc($it['satuan']) ?></td>
                            <td class="text-end"><?= rtrim(rtrim(number_format($it['qty'], 2, ',', '.'), '0'), ',') ?> <?= esc($it['satuan']) ?></td>
                            <td class="text-end">Rp <?= number_format($it['subtotal'], 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr><th colspan="3" class="text-end">Total</th><th class="text-end">Rp <?= number_format($transaksi['total'], 0, ',', '.') ?></th></tr>
                        <tr><td colspan="3" class="text-end">Dibayar</td><td class="text-end">Rp <?= number_format($transaksi['bayar'], 0, ',', '.') ?></td></tr>
                        <tr><td colspan="3" class="text-end">Sisa</td>
                            <td class="text-end <?= $sisa > 0 ? 'text-danger' : 'text-success' ?>">
                                <?= $sisa > 0 ? 'Rp ' . number_format($sisa, 0, ',', '.') : 'Lunas' ?>
                            </td></tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <?php if (! empty($pembayaran)): ?>
            <div class="card mt-3">
                <div class="card-header">Riwayat pembayaran</div>
                <ul class="list-group list-group-flush">
                    <?php foreach ($pembayaran as $p): ?>
                        <li class="list-group-item d-flex justify-content-between">
                            <span><?= date('d/m/Y H:i', strtotime($p['tanggal'])) ?></span>
                            <span>Rp <?= number_format($p['jumlah'], 0, ',', '.') ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>

    <div class="col-md-4">
        <?php if (isset($aksi[$transaksi['status']])): ?>
            <div class="card mb-3">
                <div class="card-body">
                    <h6>Proses cucian</h6>
                    <form action="<?= base_url('transaksi/status/' . $transaksi['id']) ?>" method="post">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-primary w-100">
                            <?= $aksi[$transaksi['status']] ?>
                        </button>
                    </form>
                    <?php if ($transaksi['status'] === 'selesai' && $sisa > 0): ?>
                        <div class="form-text text-danger">Lunasi tagihan dulu sebelum cucian diambil.</div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($sisa > 0): ?>
            <div class="card">
                <div class="card-body">
                    <h6>Catat pembayaran</h6>
                    <form action="<?= base_url('transaksi/bayar/' . $transaksi['id']) ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="input-group mb-2">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="jumlah" class="form-control" min="1" max="<?= $sisa ?>"
                                   value="<?= $sisa ?>" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Simpan pembayaran</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
