<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= e(Csrf::token()) ?>">
    <title><?= e($title ?? 'Masuk') ?> - <?= e(config('config.app_name')) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0..1,0&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= asset('css/custom.css') ?>" rel="stylesheet">
</head>

<body class="cc-auth-body">
    <div class="container-fluid">
        <div class="row min-vh-100">

            <aside class="col-lg-5 d-none d-lg-flex flex-column justify-content-between p-5 cc-auth-aside">
                <a href="<?= base_url('/') ?>" class="d-flex align-items-center gap-2 text-white text-decoration-none position-relative">
                    <span class="cc-logo" style="background:rgba(255,255,255,.2)"><span class="material-symbols-outlined icon-20">storefront</span></span>
                    <span class="fs-5 fw-semibold">CampusCart</span>
                </a>

                <div class="position-relative">
                    <h2 class="cc-h1 mb-4">Marketplace komunitas sekolah yang aman dan terpercaya.</h2>
                    <div class="d-flex flex-column gap-3">
                        <div class="cc-auth-feature">
                            <span class="material-symbols-outlined icon-24">verified_user</span>
                            <div>Penjual diverifikasi dan listing dimoderasi pihak sekolah.</div>
                        </div>
                        <div class="cc-auth-feature">
                            <span class="material-symbols-outlined icon-24">handshake</span>
                            <div>Pickup dan pembayaran terawasi di area sekolah.</div>
                        </div>
                        <div class="cc-auth-feature">
                            <span class="material-symbols-outlined icon-24">groups</span>
                            <div>Group buy dan pre-order kolektif untuk harga lebih hemat.</div>
                        </div>
                    </div>
                </div>

                <small class="position-relative opacity-75">© <?= date('Y') ?> CampusCart</small>
            </aside>

            <section class="col-lg-7 d-flex align-items-center justify-content-center p-4">
                <div class="cc-auth-card">
                    <a href="<?= base_url('/') ?>" class="d-lg-none d-flex align-items-center gap-2 text-decoration-none mb-4">
                        <span class="cc-logo"><span class="material-symbols-outlined icon-20">storefront</span></span>
                        <span class="cc-brand">CampusCart</span>
                    </a>

                    <?php $flashes = Flash::get();
                    require APP_PATH . '/views/partials/flash.php'; ?>

                    <?= $content ?>
                </div>
            </section>

        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= asset('js/app.js') ?>"></script>
</body>

</html>