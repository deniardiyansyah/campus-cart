<?php
$cartCount = 0;
if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cartCount += (int) ($item['qty'] ?? 1);
    }
}

$navItems = [
    ['label' => 'Beranda', 'path' => '',        'url' => '/'],
    ['label' => 'Katalog', 'path' => 'katalog', 'url' => '/katalog'],
];
if (Auth::check()) {
    $navItems[] = ['label' => 'Pesanan Saya', 'path' => 'pesanan', 'url' => '/pesanan'];
}
if (Auth::hasRole(['seller', 'organization', 'vendor'])) {
    $navItems[] = ['label' => 'Seller', 'path' => 'seller', 'url' => '/seller'];
}
if (Auth::hasRole(['moderator', 'admin'])) {
    $navItems[] = ['label' => 'Moderator', 'path' => 'moderator', 'url' => '/moderator'];
}
$authUser = Auth::user();
?>
<nav class="navbar navbar-expand-md fixed-top cc-navbar">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 py-0" href="<?= base_url('/') ?>">
            <span class="cc-logo"><span class="material-symbols-outlined icon-20">storefront</span></span>
            <span class="cc-brand">CampusCart</span>
        </a>

        <div class="d-flex align-items-center gap-1 order-md-3 ms-auto">
            <a class="cc-icon-btn" href="<?= base_url('keranjang') ?>" aria-label="Keranjang">
                <span class="material-symbols-outlined">shopping_cart</span>
                <?php if ($cartCount > 0): ?><span class="cc-badge"><?= (int) $cartCount ?></span><?php endif; ?>
            </a>

            <?php if ($authUser): ?>
                <div class="dropdown">
                    <button class="btn p-0 border-0" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu akun">
                        <span class="cc-avatar"><?= e(mb_strtoupper(mb_substr($authUser['name'], 0, 1))) ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                        <li class="px-3 py-2">
                            <div class="fw-medium text-truncate" style="max-width:200px"><?= e($authUser['name']) ?></div>
                            <div class="fs-12 text-cc-muted text-truncate" style="max-width:200px"><?= e($authUser['email']) ?></div>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2" href="<?= base_url('pesanan') ?>">
                                <span class="material-symbols-outlined icon-18">receipt_long</span> Pesanan Saya
                            </a>
                        </li>
                        <li>
                            <form action="<?= base_url('logout') ?>" method="post" class="m-0">
                                <?= Csrf::field() ?>
                                <button type="submit" class="dropdown-item d-flex align-items-center gap-2">
                                    <span class="material-symbols-outlined icon-18">logout</span> Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>

            <?php else: ?>
                <a href="<?= base_url('login') ?>" class="btn btn-outline-primary btn-sm px-3">Masuk</a>
                <a href="<?= base_url('register') ?>" class="btn btn-primary btn-sm px-3 d-none d-sm-inline-flex">Daftar</a>
            <?php endif; ?>

            <button class="navbar-toggler border-0 shadow-none ms-1" type="button"
                data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Menu">
                <span class="material-symbols-outlined">menu</span>
            </button>
        </div>

        <div class="collapse navbar-collapse order-md-2" id="mainNav">
            <ul class="navbar-nav mx-md-auto gap-md-2 py-3 py-md-0">
                <?php foreach ($navItems as $nav): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= is_active($nav['path']) ? 'active' : '' ?>"
                            href="<?= base_url($nav['url']) ?>"><?= e($nav['label']) ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <form class="cc-search pb-3 pb-md-0" action="<?= base_url('katalog') ?>" method="get">
                <span class="material-symbols-outlined">search</span>
                <input type="text" name="q" class="form-control" placeholder="Cari barang..." value="<?= e($_GET['q'] ?? '') ?>">
            </form>
        </div>
    </div>
</nav>