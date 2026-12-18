<?php
$role    = session('role');
$nama    = (string) session('nama');
$inisial = strtoupper(mb_substr($nama !== '' ? $nama : 'U', 0, 1));
$bulan   = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$hari    = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$tanggal = $hari[(int) date('w')] . ', ' . date('j') . ' ' . $bulan[(int) date('n')] . ' ' . date('Y');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->renderSection('title') ?> | <?= esc(config('Laundry')->nama) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/app.css') ?>" rel="stylesheet">
</head>
<body>
<div class="app-shell">

    <aside class="sidebar" id="sidebar">
        <a class="brand" href="<?= base_url('dashboard') ?>">
            <span class="brand-logo"><i class="bi bi-droplet-half"></i></span>
            <span>
                <div class="brand-name"><?= esc(config('Laundry')->nama) ?></div>
                <div class="brand-sub">SISTEM LAUNDRY</div>
            </span>
        </a>

        <ul class="nav flex-column gap-1">
            <li class="nav-label">Utama</li>
            <li class="nav-item">
                <a class="nav-link <?= url_is('dashboard*') || url_is('/') ? 'active' : '' ?>" href="<?= base_url('dashboard') ?>">
                    <i class="bi bi-grid-1x2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= url_is('transaksi*') ? 'active' : '' ?>" href="<?= base_url('transaksi') ?>">
                    <i class="bi bi-receipt"></i> Transaksi
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= url_is('pelanggan*') ? 'active' : '' ?>" href="<?= base_url('pelanggan') ?>">
                    <i class="bi bi-people"></i> Pelanggan
                </a>
            </li>

            <?php if ($role === 'admin'): ?>
                <li class="nav-label">Manajemen</li>
                <li class="nav-item">
                    <a class="nav-link <?= url_is('layanan*') ? 'active' : '' ?>" href="<?= base_url('layanan') ?>">
                        <i class="bi bi-basket"></i> Layanan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= url_is('laporan*') ? 'active' : '' ?>" href="<?= base_url('laporan') ?>">
                        <i class="bi bi-bar-chart-line"></i> Laporan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= url_is('pengguna*') ? 'active' : '' ?>" href="<?= base_url('pengguna') ?>">
                        <i class="bi bi-person-gear"></i> Pengguna
                    </a>
                </li>
            <?php endif; ?>
        </ul>

        <div class="sidebar-user">
            <div class="d-flex align-items-center gap-2">
                <a href="<?= base_url('akun/password') ?>" class="d-flex align-items-center gap-2 flex-grow-1 text-truncate" title="Ganti password">
                    <span class="avatar"><?= esc($inisial) ?></span>
                    <span class="text-truncate">
                        <div class="u-name text-truncate"><?= esc($nama) ?></div>
                        <div class="u-role"><?= esc($role) ?></div>
                    </span>
                </a>
                <form action="<?= base_url('logout') ?>" method="post" class="m-0">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-sm btn-outline-light border-0" title="Keluar" aria-label="Keluar">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>
    <div class="sidebar-backdrop" id="backdrop"></div>

    <div class="main-area">
        <header class="topbar no-print">
            <div class="d-flex align-items-center gap-2">
                <button class="menu-toggle" id="menuToggle" type="button" aria-label="Buka menu"><i class="bi bi-list"></i></button>
                <span class="date"><i class="bi bi-calendar3 me-1"></i><?= $tanggal ?></span>
            </div>
            <a href="<?= base_url('akun/password') ?>" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-shield-lock"></i> <span class="d-none d-sm-inline">Ganti Password</span>
            </a>
        </header>

        <main class="content">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success d-flex align-items-center gap-2">
                    <i class="bi bi-check-circle-fill"></i> <?= esc(session()->getFlashdata('success')) ?>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger d-flex align-items-center gap-2">
                    <i class="bi bi-exclamation-triangle-fill"></i> <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    (function () {
        var sb = document.getElementById('sidebar'), bd = document.getElementById('backdrop');
        function toggle(open) { sb.classList.toggle('open', open); bd.classList.toggle('show', open); }
        document.getElementById('menuToggle').addEventListener('click', function () { toggle(!sb.classList.contains('open')); });
        bd.addEventListener('click', function () { toggle(false); });
    })();
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
