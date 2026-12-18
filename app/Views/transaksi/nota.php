<?php
/**
 * @var array $transaksi
 * @var array $items
 */
$cfg  = config('Laundry');
$rp   = fn ($n) => number_format((float) $n, 0, ',', '.');
$sisa = $transaksi['total'] - $transaksi['bayar'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nota <?= esc($transaksi['no_nota']) ?></title>
    <style>
        @page { size: 80mm auto; margin: 0; }
        * { box-sizing: border-box; }
        body { font-family: 'Courier New', monospace; font-size: 12px; margin: 0; background: #e9ecef; color: #000; }
        .nota { width: 80mm; margin: 10px auto; background: #fff; padding: 6mm 5mm; box-shadow: 0 4px 24px rgba(15,23,42,.12); border-radius: 4px; }
        .c { text-align: center; }
        hr { border: 0; border-top: 1px dashed #000; margin: 7px 0; }
        .row { display: flex; justify-content: space-between; gap: 8px; }
        .b { font-weight: bold; }
        .no-print { text-align: center; margin: 12px; }
        .no-print button { padding: 9px 18px; font-size: 14px; cursor: pointer; font-family: system-ui, sans-serif; font-weight: 600; border-radius: 8px; border: 1px solid #cbd5e1; background: #fff; color: #334155; margin: 0 3px; }
        .no-print button:first-child { background: #0891b2; border-color: #0891b2; color: #fff; }
        @media print {
            body { background: #fff; }
            .nota { margin: 0; box-shadow: none; border-radius: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
<div class="no-print">
    <button onclick="window.print()">Cetak nota</button>
    <button onclick="window.close()">Tutup</button>
</div>

<div class="nota">
    <div class="c b" style="font-size:15px"><?= esc($cfg->nama) ?></div>
    <div class="c"><?= esc($cfg->alamat) ?></div>
    <div class="c"><?= esc($cfg->telepon) ?></div>
    <hr>

    <div class="row"><span>No. nota</span><span><?= esc($transaksi['no_nota']) ?></span></div>
    <div class="row"><span>Tanggal</span><span><?= date('d/m/Y H:i', strtotime($transaksi['tgl_masuk'])) ?></span></div>
    <div class="row"><span>Pelanggan</span><span><?= esc($transaksi['nama']) ?></span></div>
    <div class="row"><span>Estimasi</span><span><?= $transaksi['tgl_selesai'] ? date('d/m/Y', strtotime($transaksi['tgl_selesai'])) : '-' ?></span></div>
    <hr>

    <?php foreach ($items as $it):
        $qty = rtrim(rtrim(number_format($it['qty'], 2, '.', ''), '0'), '.');
    ?>
        <div><?= esc($it['nama_layanan']) ?></div>
        <div class="row">
            <span><?= $qty ?> <?= esc($it['satuan']) ?> x <?= $rp($it['harga']) ?></span>
            <span><?= $rp($it['subtotal']) ?></span>
        </div>
    <?php endforeach; ?>
    <hr>

    <div class="row b"><span>TOTAL</span><span>Rp <?= $rp($transaksi['total']) ?></span></div>
    <div class="row"><span>Dibayar</span><span>Rp <?= $rp($transaksi['bayar']) ?></span></div>
    <div class="row b"><span>Sisa</span><span><?= $sisa > 0 ? 'Rp ' . $rp($sisa) : 'LUNAS' ?></span></div>
    <hr>

    <?php if (! empty($transaksi['catatan'])): ?>
        <div>Catatan: <?= esc($transaksi['catatan']) ?></div>
        <hr>
    <?php endif; ?>

    <div class="c">Terima kasih</div>
    <div class="c" style="font-size:10px;margin-top:4px"><?= esc($cfg->catatanNota) ?></div>
</div>
</body>
</html>
