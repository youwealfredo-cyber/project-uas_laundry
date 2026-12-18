<?php
$error    = session()->getFlashdata('error');
$success  = session()->getFlashdata('success');
$username = session()->getFlashdata('username') ?? '';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | <?= esc(config('Laundry')->nama) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/app.css') ?>" rel="stylesheet">
</head>

<body>
    <div class="login-wrap">
        <section class="login-side">
            <span class="bubble" style="width:260px;height:260px;right:-70px;bottom:90px"></span>
            <span class="bubble" style="width:120px;height:120px;right:150px;bottom:-30px"></span>
            <span class="bubble" style="width:80px;height:80px;left:45%;top:18%"></span>

            <div class="d-flex align-items-center gap-3">
                <span class="brand-logo"><i class="bi bi-droplet-half"></i></span>
                <strong class="fs-5"><?= esc(config('Laundry')->nama) ?></strong>
            </div>

            <div>
                <h1 class="mb-3">Kelola laundry lebih rapi, cepat, dan terpantau.</h1>
                <p class="mb-4">Catat order, pantau status cucian, dan lihat pendapatan harian dalam satu tempat.</p>
                <div class="login-feature"><i class="bi bi-check2-circle"></i> Order &amp; nota cetak otomatis</div>
                <div class="login-feature"><i class="bi bi-check2-circle"></i> Status cucian dari diterima hingga diambil</div>
                <div class="login-feature"><i class="bi bi-check2-circle"></i> Laporan omzet dan kas masuk</div>
            </div>

            <small class="text-white-50">&copy; <?= date('Y') ?> <?= esc(config('Laundry')->nama) ?></small>
        </section>

        <section class="login-form-area">
            <div class="box">
                <div class="d-flex d-lg-none align-items-center gap-2 mb-4">
                    <span class="brand-logo"><i class="bi bi-droplet-half"></i></span>
                    <strong><?= esc(config('Laundry')->nama) ?></strong>
                </div>

                <h3 class="mb-1">Selamat datang 👋</h3>
                <p class="text-muted mb-4">Masuk untuk melanjutkan ke dashboard.</p>

                <?php if ($error): ?>
                    <div class="alert alert-danger py-2 d-flex align-items-center gap-2">
                        <i class="bi bi-exclamation-triangle-fill"></i> <?= esc($error) ?>
                    </div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert alert-success py-2 d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle-fill"></i> <?= esc($success) ?>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('login') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" name="username" class="form-control" value="<?= esc($username) ?>"
                                placeholder="Masukkan username" autocomplete="username" autofocus required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" id="pw" class="form-control"
                                placeholder="Masukkan password" autocomplete="current-password" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2">
                        Masuk <i class="bi bi-arrow-right ms-1"></i>
                    </button>
                </form>
            </div>
        </section>
    </div>
</body>

</html>
