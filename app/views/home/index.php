<?php
$kategori = [
    ['nama' => 'Buku & Modul', 'ikon' => 'bi-book', 'jumlah' => 128],
    ['nama' => 'Seragam',        'ikon' => 'bi-person-badge', 'jumlah' => 64],
    ['nama' => 'Alat Tulis',     'ikon' => 'bi-pencil',       'jumlah' => 215],
    ['nama' => 'Elektronik',     'ikon' => 'bi-headphones',   'jumlah' => 47],
    ['nama' => 'Makanan',        'ikon' => 'bi-cup-hot',      'jumlah' => 89],
    ['nama' => 'Lainnya',        'ikon' => 'bi-grid',         'jumlah' => 33],
];
?>

<section class="cc-hero">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <span class="cc-badge mb-3">Marketplace Komunitas Sekolah</span>
                <h1 class="cc-hero-title">Jual beli antar siswa, <span>aman dan mudah</span></h1>
                <p class="cc-hero-text">
                    Temukan buku, seragam, alat tulis, dan kebutuhan sekolah lainnya
                    dari teman satu sekolah. Hemat, praktis, dan saling membantu.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?= $base ?>/katalog" class="btn btn-cc-primary btn-lg">Jelajahi Katalog</a>
                    <a href="<?= $base ?>/register" class="btn btn-cc-accent btn-lg">Mulai Jualan</a>
                </div>
                <div class="d-flex gap-4 mt-4 cc-stats">
                    <div><strong>500+</strong><span>Produk</span></div>
                    <div><strong>200+</strong><span>Siswa</span></div>
                    <div><strong>100%</strong><span>Sesama Sekolah</span></div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="cc-hero-stage">
                    <div class="cc-hero-card cc-hero-card-1">
                        <i class="bi bi-book"></i>
                        <div><strong>Buku Matematika</strong><small>Rp 45.000</small></div>
                    </div>
                    <div class="cc-hero-card cc-hero-card-2">
                        <i class="bi bi-backpack"></i>
                        <div><strong>Tas Ransel</strong><small>Rp 95.000</small></div>
                    </div>
                    <div class="cc-hero-card cc-hero-card-3">
                        <i class="bi bi-calculator"></i>
                        <div><strong>Kalkulator</strong><small>Rp 85.000</small></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Kategori -->
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="cc-section-title mb-1">Kategori Populer</h2>
                <p class="text-muted mb-0">Cari berdasarkan kebutuhanmu</p>
            </div>
            <a href="<?= $base ?>/katalog" class="cc-link">Lihat semua &rarr;</a>
        </div>
        <div class="row g-3">
            <?php foreach ($kategori as $k): ?>
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="<?= $base ?>/katalog?kategori=<?= urlencode($k['nama']) ?>" class="cc-cat-card">
                        <div class="cc-cat-ico"><i class="bi <?= $k['ikon'] ?>"></i></div>
                        <div class="cc-cat-name"><?= htmlspecialchars($k['nama']) ?></div>
                        <small class="text-muted"><?= $k['jumlah'] ?> produk</small>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>