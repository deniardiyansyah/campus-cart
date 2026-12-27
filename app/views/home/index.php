<?php
$kategori = [
    ['nama' => 'Buku & Modul', 'ikon' => 'bi-book', 'jumlah' => 128],
    ['nama' => 'Seragam',        'ikon' => 'bi-person-badge', 'jumlah' => 64],
    ['nama' => 'Alat Tulis',     'ikon' => 'bi-pencil',       'jumlah' => 215],
    ['nama' => 'Elektronik',     'ikon' => 'bi-headphones',   'jumlah' => 47],
    ['nama' => 'Makanan',        'ikon' => 'bi-cup-hot',      'jumlah' => 89],
    ['nama' => 'Lainnya',        'ikon' => 'bi-grid',         'jumlah' => 33],
];
$produk = [
    ['nama' => 'Buku Matematika Kelas 10',  'harga' => 45000,  'penjual' => 'Rina • XI IPA 2',  'kondisi' => 'Bekas'],
    ['nama' => 'Kalkulator Scientific',     'harga' => 85000,  'penjual' => 'Dito • XII IPS 1', 'kondisi' => 'Bekas'],
    ['nama' => 'Seragam Pramuka Lengkap',   'harga' => 120000, 'penjual' => 'Sari • X IPA 3',   'kondisi' => 'Baru'],
    ['nama' => 'Tas Ransel Sekolah',        'harga' => 95000,  'penjual' => 'Budi • XI IPS 2',  'kondisi' => 'Bekas'],
    ['nama' => 'Set Alat Tulis Premium',    'harga' => 35000,  'penjual' => 'Maya • X IPA 1',   'kondisi' => 'Baru'],
    ['nama' => 'Kue Brownies Box',          'harga' => 25000,  'penjual' => 'Lia • XII IPA 2',  'kondisi' => 'Baru'],
    ['nama' => 'Headset Kabel',             'harga' => 55000,  'penjual' => 'Raka • XI IPA 1',  'kondisi' => 'Bekas'],
    ['nama' => 'Novel Remaja Bestseller',   'harga' => 40000,  'penjual' => 'Nina • X IPS 2',   'kondisi' => 'Bekas'],
];

?>

<section class="cc-hero">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <span class="cc-hero-badge mb-3">Marketplace Komunitas Sekolah</span>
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
<section class = "pb-5">
    <div class ="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class ="cc-section-title mb-1">Produk Terbaru </h2>
                <p class="text-muted mb-0">Baru saja diunggah oleh teman-temanmu    </p>
            </div>
            <a href="<?=$base ?>/katalog" class="cc-link">Lihat semua &rarr;</a>
        </div>
        <div class="row g-3">
            <?php foreach ($produk as $i => $p): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="<?= $base ?>/produk?id=<?= $i + 1 ?>" class="cc-product-card">
                        <div class="cc-product-img">
                            <span class="cc-chip <?= $p['kondisi'] === 'Baru' ? 'cc-chip-new' : '' ?>">
                                <?= htmlspecialchars($p['kondisi']) ?>
                            </span>
                            <i class="bi bi-image"></i>
                        </div>
                        <div class="cc-product-body">
                            <h3 class="cc-product-name"><?= htmlspecialchars($p['nama']) ?></h3>
                            <div class="cc-product-price">Rp <?= number_format($p['harga'], 0, ',', '.') ?></div>
                            <small class="text-muted"><i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($p['penjual']) ?></small>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    
<section>
    
<section class="cc-how py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="cc-section-title mb-1">Cara Kerja CampusCart</h2>
            <p class="text-muted">Empat langkah mudah untuk bertransaksi</p>
        </div>

        <div class="row g-4">
            <div class="col-6 col-md-3">
                <div class="cc-step">
                    <div class="cc-step-num">1</div>
                    <h3>Daftar</h3>
                    <p>Buat akun dengan data siswa agar komunitas tetap terpercaya.</p>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="cc-step">
                    <div class="cc-step-num">2</div>
                    <h3>Cari Produk</h3>
                    <p>Temukan barang yang kamu butuhkan dari siswa lain di sekolah.</p>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="cc-step">
                    <div class="cc-step-num">3</div>
                    <h3>Bayar ke CampusCart</h3>
                    <p>Lakukan pembayaran melalui CampusCart untuk melanjutkan transaksi.</p>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="cc-step">
                    <div class="cc-step-num">4</div>
                    <h3>Bertemu Seller</h3>
                    <p>Temui seller secara langsung di sekolah untuk mengambil barang pesananmu.</p>
                </div>
            </div>
        </div>
    </div>
</section>

    <div class="container">
        <div class="cc-cta">
            <div>
                <h2>Punya barang yang tidak terpakai?</h2>
                <p class="mb-0">Ubah jadi uang saku tambahan, dan bantu teman yang membutuhkan.</p>
            </div>
            <a href="<?= $base ?>/register" class="btn btn-light btn-lg">Daftar Jadi Penjual</a>
        </div>
    </div>
</section>