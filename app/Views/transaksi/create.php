<?php
/**
 * @var array $pelanggan
 * @var array $layanan
 */
$errors = session()->getFlashdata('errors') ?? [];
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Order Baru<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-head"><h3>Order Baru</h3></div>

<?php if ($errors): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="<?= base_url('transaksi/store') ?>" method="post">
    <?= csrf_field() ?>

    <div class="card mb-3">
        <div class="card-body row g-3">
            <div class="col-md-6">
                <label class="form-label">Pelanggan</label>
                <select name="pelanggan_id" class="form-select" required>
                    <option value="">- Pilih pelanggan -</option>
                    <?php foreach ($pelanggan as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= (string) old('pelanggan_id') === (string) $p['id'] ? 'selected' : '' ?>>
                            <?= esc($p['nama']) ?> (<?= esc($p['telepon']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="form-text">
                    Belum terdaftar? <a href="<?= base_url('pelanggan/create') ?>">Tambah pelanggan</a>
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Estimasi Selesai</label>
                <input type="date" name="tgl_selesai" class="form-control"
                       value="<?= esc(old('tgl_selesai', date('Y-m-d', strtotime('+2 days')))) ?>">
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <strong>Layanan</strong>
            <button type="button" id="btn-tambah" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-plus-lg"></i> Tambah baris
            </button>
        </div>
        <div class="card-body p-0">
            <table class="table mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Layanan</th>
                        <th width="180">Jumlah</th>
                        <th width="160" class="text-end">Subtotal</th>
                        <th width="50"></th>
                    </tr>
                </thead>
                <tbody id="item-body"></tbody>
                <tfoot>
                    <tr>
                        <th colspan="2" class="text-end">Total</th>
                        <th class="text-end" id="total">Rp 0</th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body row g-3">
            <div class="col-md-4">
                <label class="form-label">Dibayar sekarang (Rp)</label>
                <input type="number" name="bayar" id="bayar" min="0" class="form-control"
                       value="<?= esc(old('bayar', 0)) ?>">
                <div class="form-text">Isi 0 jika bayar saat ambil. Isi DP atau jumlah penuh jika bayar di muka.</div>
            </div>
            <div class="col-md-4">
                <label class="form-label">Sisa tagihan</label>
                <input type="text" id="sisa" class="form-control" value="Rp 0" readonly>
            </div>
            <div class="col-12">
                <label class="form-label">Catatan <span class="text-muted">(opsional)</span></label>
                <textarea name="catatan" rows="2" class="form-control"
                          placeholder="Contoh: jangan dicampur, ada noda di kemeja putih"><?= esc(old('catatan')) ?></textarea>
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Order</button>
    <a href="<?= base_url('transaksi') ?>" class="btn btn-secondary">Batal</a>
</form>

<template id="row-tpl">
    <tr>
        <td>
            <select name="items[__i__][layanan_id]" class="form-select item-layanan" required>
                <option value="">- Pilih layanan -</option>
                <?php foreach ($layanan as $l): ?>
                    <option value="<?= $l['id'] ?>" data-harga="<?= $l['harga'] ?>" data-satuan="<?= esc($l['satuan']) ?>">
                        <?= esc($l['nama_layanan']) ?> (Rp <?= number_format($l['harga'], 0, ',', '.') ?>/<?= esc($l['satuan']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </td>
        <td>
            <div class="input-group">
                <input type="number" name="items[__i__][qty]" class="form-control item-qty"
                       min="0.1" step="0.1" value="1" required>
                <span class="input-group-text item-satuan">-</span>
            </div>
        </td>
        <td class="text-end item-subtotal">Rp 0</td>
        <td>
            <button type="button" class="btn btn-sm btn-outline-danger btn-hapus" aria-label="Hapus baris">
                <i class="bi bi-x-lg"></i>
            </button>
        </td>
    </tr>
</template>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    const tbody   = document.getElementById('item-body');
    const tpl     = document.getElementById('row-tpl').innerHTML;
    const totalEl = document.getElementById('total');
    const sisaEl  = document.getElementById('sisa');
    const bayarEl = document.getElementById('bayar');
    const rp      = n => 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(n));
    const oldItems = <?= json_encode(array_values((array) old('items')), JSON_HEX_TAG | JSON_HEX_AMP) ?>;
    let idx = 0;

    function hitung() {
        let total = 0;
        tbody.querySelectorAll('tr').forEach(tr => {
            const opt   = tr.querySelector('.item-layanan').selectedOptions[0];
            const harga = opt ? Number(opt.dataset.harga || 0) : 0;
            const qty   = Number(tr.querySelector('.item-qty').value || 0);
            const sub   = Math.round(harga * qty);

            tr.querySelector('.item-satuan').textContent = opt && opt.dataset.satuan ? opt.dataset.satuan : '-';
            tr.querySelector('.item-subtotal').textContent = rp(sub);
            total += sub;
        });
        totalEl.textContent = rp(total);
        sisaEl.value = rp(total - Number(bayarEl.value || 0));
    }

    function tambah(data) {
        tbody.insertAdjacentHTML('beforeend', tpl.replaceAll('__i__', idx++));
        const tr = tbody.lastElementChild;
        if (data) {
            tr.querySelector('.item-layanan').value = data.layanan_id || '';
            tr.querySelector('.item-qty').value     = data.qty || 1;
        }
        hitung();
    }

    document.getElementById('btn-tambah').addEventListener('click', () => tambah());

    tbody.addEventListener('input', hitung);
    tbody.addEventListener('change', hitung);
    bayarEl.addEventListener('input', hitung);

    tbody.addEventListener('click', e => {
        if (e.target.closest('.btn-hapus') && tbody.children.length > 1) {
            e.target.closest('tr').remove();
            hitung();
        }
    });

    if (oldItems.length) { oldItems.forEach(tambah); } else { tambah(); }
})();
</script>
<?= $this->endSection() ?>
