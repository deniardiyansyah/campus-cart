<h1 class="cc-h2 mb-1">Masuk</h1>
<p class="text-cc-muted mb-4">Masuk untuk mulai belanja atau berjualan di CampusCart.</p>

<?php if (!empty($errors['general'])): ?>
    <div class="alert alert-danger d-flex align-items-start gap-2" role="alert">
        <span class="material-symbols-outlined icon-20">error</span>
        <div><?= e($errors['general']) ?></div>
    </div>
<?php endif; ?>

<form action="<?= base_url('login') ?>" method="post" novalidate>
    <?= Csrf::field() ?>

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email"
            value="<?= e($old['email'] ?? '') ?>" autocomplete="email" required autofocus>
    </div>

    <div class="mb-4">
        <label for="password" class="form-label">Kata sandi</label>
        <div class="input-group">
            <input type="password" class="form-control" id="password" name="password"
                autocomplete="current-password" required>
            <button class="btn btn-outline-secondary toggle-password" type="button" tabindex="-1" aria-label="Tampilkan kata sandi">
                <span class="material-symbols-outlined icon-20">visibility</span>
            </button>
        </div>
    </div>

    <button type="submit" class="btn btn-primary w-100 py-2">Masuk</button>
</form>

<p class="text-center text-cc-muted mt-4 mb-0">
    Belum punya akun? <a href="<?= base_url('register') ?>" class="fw-medium">Daftar sekarang</a>
</p>