<?php
/**
 * @var string $dari
 * @var string $sampai
 * @var array $ringkas
 * @var int $kas
 * @var array $hari
 * @var array $perLayanan
 */
$rp      = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
$piutang = $ringkas['omzet'] - $ringkas['terbayar'];
$hariIni = date('Y-m-d');
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Laporan<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-head">
    <h3 class="mb-0">Laporan</h3>
    <div class="d-flex gap-2 no-print">
        <a href="<?= base_url('laporan/export?dari=' . esc($dari) . '&sampai=' . esc($sampai)) ?>"
           class="btn btn-outline-success btn-sm"><i class="bi bi-file-earmark-spreadsheet"></i> Export CSV</a>
        <button type="button" class="btn btn-outline-dark btn-sm" onclick="window.print()">
            <i class="bi bi-printer"></i> Cetak
        </button>
    </div>
</div>

<form method="get" action="<?= base_url('laporan') ?>" class="row g-2 align-items-end mb-2 no-print">
    <div class="col-auto">
        <label class="form-label mb-0 small">Dari</label>
        <input type="date" name="dari" class="form-control" value="<?= esc($dari) ?>">
    </div>
    <div class="col-auto">
        <label class="form-label mb-0 small">Sampai</label>
        <input type="date" name="sampai" class="form-control" value="<?= esc($sampai) ?>">
    </div>
    <div class="col-auto">
        <button class="btn btn-primary"><i class="bi bi-funnel"></i> Tampilkan</button>
    </div>
</form>

<div class="mb-3 no-print">
    <a class="btn btn-sm btn-outline-secondary" href="<?= base_url('laporan?dari=' . $hariIni . '&sampai=' . $hariIni) ?>">Hari ini</a>
    <a class="btn btn-sm btn-outline-secondary" href="<?= base_url('laporan?dari=' . date('Y-m-d', strtotime('-6 days')) . '&sampai=' . $hariIni) ?>">7 hari terakhir</a>
    <a class="btn btn-sm btn-outline-secondary" href="<?= base_url('laporan?dari=' . date('Y-m-01') . '&sampai=' . $hariIni) ?>">Bulan ini</a>
</div>

<p class="text-muted">Periode <?= date('d/m/Y', strtotime($dari)) ?> sampai <?= date('d/m/Y', strtotime($sampai)) ?></p>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card"><div class="card-body">
            <div class="text-muted small">Jumlah order</div>
            <div class="fs-3 fw-semibold"><?= (int) $ringkas['jumlah'] ?></div>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card"><div class="card-body">
            <div class="text-muted small">Omzet</div>
            <div class="fs-3 fw-semibold"><?= $rp($ringkas['omzet']) ?></div>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card"><div class="card-body">
            <div class="text-muted small">Kas masuk</div>
            <div class="fs-3 fw-semibold text-success"><?= $rp($kas) ?></div>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card"><div class="card-body">
            <div class="text-muted small">Piutang</div>
            <div class="fs-3 fw-semibold <?= $piutang > 0 ? 'text-danger' : '' ?>"><?= $rp($piutang) ?></div>
        </div></div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">Rekap per hari</div>
            <div class="card-body p-0 table-responsive">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th class="text-end">Order</th>
                            <th class="text-end">Omzet</th>
                            <th class="text-end">Kas masuk</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($hari)): ?>
                        <tr><td colspan="4" class="text-center text-muted py-3">Tidak ada data pada periode ini.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($hari as $h): ?>
                        <tr>
                            <td><?= date('d/m/Y', strtotime($h['tgl'])) ?></td>
                            <td class="text-end"><?= $h['jumlah'] ?></td>
                            <td class="text-end"><?= $rp($h['omzet']) ?></td>
                            <td class="text-end"><?= $rp($h['kas']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">Rekap per layanan</div>
            <div class="card-body p-0 table-responsive">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Layanan</th>
                            <th class="text-end">Jumlah</th>
                            <th class="text-end">Omzet</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($perLayanan)): ?>
                        <tr><td colspan="3" class="text-center text-muted py-3">Tidak ada data.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($perLayanan as $l): ?>
                        <tr>
                            <td><?= esc($l['nama_layanan']) ?></td>
                            <td class="text-end"><?= rtrim(rtrim(number_format((float) $l['qty'], 2, ',', '.'), '0'), ',') ?> <?= esc($l['satuan']) ?></td>
                            <td class="text-end"><?= $rp($l['omzet']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<p class="text-muted small mt-3 mb-0">
    Omzet adalah nilai order yang masuk pada periode. Kas masuk adalah uang yang diterima pada periode, termasuk pelunasan order sebelumnya. Piutang adalah sisa tagihan dari order periode ini.
</p>
<?= $this->endSection() ?>
