<?= var_dump("OK"); ?>
<h1 class="cc-h2 mb-1">Buat akun</h1>
<p class="text-cc-muted mb-4">Daftar sebagai siswa untuk belanja dan menjual barang bekas.</p>

<form action="<?= base_url('register') ?>" method="post" novalidate>
    <?= Csrf::field() ?>

    <div class="mb-3">
        <label for="name" class="form-label">Nama lengkap</label>
        <input type="text" class="form-control<?= invalid_class($errors, 'name') ?>" id="name" name="name"
            value="<?= e($old['name'] ?? '') ?>" autocomplete="name" required autofocus>
        <?= field_error($errors, 'name') ?>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control<?= invalid_class($errors, 'email') ?>" id="email" name="email"
            value="<?= e($old['email'] ?? '') ?>" autocomplete="email" required>
        <?= field_error($errors, 'email') ?>
    </div>

    <div class="mb-3">
        <label for="organization_id" class="form-label">Sekolah</label>
        <select class="form-select<?= invalid_class($errors, 'organization_id') ?>" id="organization_id" name="organization_id" required>
            <option value="">Pilih sekolah</option>
            <?php foreach ($schools as $s): ?>
                <option value="<?= (int) $s['id'] ?>"
                    <?= (int) ($old['organization_id'] ?? 0) === (int) $s['id'] ? 'selected' : '' ?>>
                    <?= e($s['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?= field_error($errors, 'organization_id') ?>
        <?php if (!$schools): ?>
            <div class="form-text text-cc-error">Belum ada sekolah terdaftar. Hubungi admin.</div>
        <?php endif; ?>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-sm-6">
            <label for="student_id_number" class="form-label">NIS <span class="text-cc-outline fw-normal">(opsional)</span></label>
            <input type="text" class="form-control<?= invalid_class($errors, 'student_id_number') ?>" id="student_id_number"
                name="student_id_number" value="<?= e($old['student_id_number'] ?? '') ?>">
            <?= field_error($errors, 'student_id_number') ?>
        </div>
        <div class="col-sm-6">
            <label for="grade_class" class="form-label">Kelas <span class="text-cc-outline fw-normal">(opsional)</span></label>
            <input type="text" class="form-control<?= invalid_class($errors, 'grade_class') ?>" id="grade_class"
                name="grade_class" placeholder="mis. XI-IPA 2" value="<?= e($old['grade_class'] ?? '') ?>">
            <?= field_error($errors, 'grade_class') ?>
        </div>
    </div>

    <div class="mb-3">
        <label for="phone" class="form-label">No. HP / WhatsApp <span class="text-cc-outline fw-normal">(opsional)</span></label>
        <input type="tel" class="form-control<?= invalid_class($errors, 'phone') ?>" id="phone" name="phone"
            value="<?= e($old['phone'] ?? '') ?>" autocomplete="tel">
        <?= field_error($errors, 'phone') ?>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6">
            <label for="password" class="form-label">Kata sandi</label>
            <div class="input-group has-validation">
                <input type="password" class="form-control<?= invalid_class($errors, 'password') ?>" id="password"
                    name="password" autocomplete="new-password" required>
                <button class="btn btn-outline-secondary toggle-password" type="button" tabindex="-1" aria-label="Tampilkan kata sandi">
                    <span class="material-symbols-outlined icon-20">visibility</span>
                </button>
                <?= field_error($errors, 'password') ?>
            </div>
            <div class="form-text">Minimal 8 karakter, huruf dan angka.</div>
        </div>
        <div class="col-sm-6">
            <label for="password_confirm" class="form-label">Ulangi kata sandi</label>
            <div class="input-group has-validation">
                <input type="password" class="form-control<?= invalid_class($errors, 'password_confirm') ?>" id="password_confirm"
                    name="password_confirm" autocomplete="new-password" required>
                <button class="btn btn-outline-secondary toggle-password" type="button" tabindex="-1" aria-label="Tampilkan kata sandi">
                    <span class="material-symbols-outlined icon-20">visibility</span>
                </button>
                <?= field_error($errors, 'password_confirm') ?>
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary w-100 py-2">Daftar</button>
</form>

<p class="text-center text-cc-muted mt-4 mb-0">
    Sudah punya akun? <a href="<?= base_url('login') ?>" class="fw-medium">Masuk</a>
</p>