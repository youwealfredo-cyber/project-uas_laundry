<?php
/**
 * @var int $orderHariIni
 * @var int $diproses
 * @var int $siapDiambil
 * @var int $pendapatan
 */
$role    = session('role');
$nama    = (string) session('nama');
$jam     = (int) date('G');
$salam   = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Dashboard<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="hero">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h3><?= $salam ?>, <?= esc($nama) ?> 👋</h3>
            <p>Berikut ringkasan operasional laundry hari ini.</p>
        </div>
        <a href="<?= base_url('transaksi/create') ?>" class="btn btn-light fw-semibold">
            <i class="bi bi-plus-lg"></i> Order Baru
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card tone-blue">
            <div class="stat-icon"><i class="bi bi-bag-check"></i></div>
            <div class="stat-label">Order Hari Ini</div>
            <div class="stat-value"><?= $orderHariIni ?></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card tone-amber">
            <div class="stat-icon"><i class="bi bi-arrow-repeat"></i></div>
            <div class="stat-label">Sedang Diproses</div>
            <div class="stat-value"><?= $diproses ?></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card tone-violet">
            <div class="stat-icon"><i class="bi bi-box-seam"></i></div>
            <div class="stat-label">Siap Diambil</div>
            <div class="stat-value"><?= $siapDiambil ?></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card tone-green">
            <div class="stat-icon"><i class="bi bi-cash-coin"></i></div>
            <div class="stat-label">Pendapatan Hari Ini</div>
            <div class="stat-value">Rp <?= number_format($pendapatan, 0, ',', '.') ?></div>
        </div>
    </div>
</div>

<h6 class="text-muted text-uppercase mb-3" style="font-size:.72rem;letter-spacing:.08em">Akses cepat</h6>
<div class="row g-3">
    <div class="col-md-6 col-xl-3">
        <a class="quick-link" href="<?= base_url('transaksi/create') ?>">
            <span class="qi"><i class="bi bi-plus-circle"></i></span>
            <span><div class="qt">Order Baru</div><div class="qs">Catat cucian masuk</div></span>
        </a>
    </div>
    <div class="col-md-6 col-xl-3">
        <a class="quick-link" href="<?= base_url('transaksi?status=selesai') ?>">
            <span class="qi"><i class="bi bi-box-seam"></i></span>
            <span><div class="qt">Siap Diambil</div><div class="qs">Cucian yang sudah selesai</div></span>
        </a>
    </div>
    <div class="col-md-6 col-xl-3">
        <a class="quick-link" href="<?= base_url('pelanggan/create') ?>">
            <span class="qi"><i class="bi bi-person-plus"></i></span>
            <span><div class="qt">Tambah Pelanggan</div><div class="qs">Daftarkan pelanggan baru</div></span>
        </a>
    </div>
    <?php if ($role === 'admin'): ?>
    <div class="col-md-6 col-xl-3">
        <a class="quick-link" href="<?= base_url('laporan') ?>">
            <span class="qi"><i class="bi bi-bar-chart-line"></i></span>
            <span><div class="qt">Laporan</div><div class="qs">Omzet &amp; kas masuk</div></span>
        </a>
    </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
