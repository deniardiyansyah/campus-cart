<?php

class AuthController extends Controller
{
    private const MAX_ATTEMPTS = 5;
    private const LOCK_SECONDS = 300;

    /* ---------- LOGIN ---------- */

    public function showLogin(): void
    {
        $this->renderLogin([], []);
    }

    public function login(): void
    {
        $email    = strtolower(trim($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $errors   = [];

        if ($this->isLocked()) {
            $errors['general'] = 'Terlalu banyak percobaan gagal. Coba lagi dalam beberapa menit.';
        } elseif ($email === '' || $password === '') {
            $errors['general'] = 'Email dan kata sandi wajib diisi.';
        } else {
            $user = User::findByEmail($email);
            // hash palsu agar waktu proses tetap mirip saat email tidak ditemukan
            $hash = $user['password_hash'] ?? '$2y$10$abcdefghijklmnopqrstuvABCDEFGHIJKLMNOPQRSTUVWXYZ01234';

            if (!$user || !password_verify($password, $hash)) {
                $this->failAttempt();
                $errors['general'] = 'Email atau kata sandi salah.';
            } elseif ($user['status'] === 'suspended') {
                $errors['general'] = 'Akun kamu ditangguhkan. Hubungi moderator sekolah.';
            } elseif ($user['status'] === 'pending') {
                $errors['general'] = 'Akun kamu masih menunggu persetujuan.';
            } else {
                unset($_SESSION['_login']);

                if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
                    Database::update('users', ['password_hash' => password_hash($password, PASSWORD_DEFAULT)], 'id = ?', [$user['id']]);
                }

                Auth::login($user);
                Flash::set('success', 'Selamat datang, ' . $user['name'] . '!');

                $intended = $_SESSION['intended'] ?? null;
                unset($_SESSION['intended']);
                redirect($intended ?: Auth::homePath());
            }
        }

        $this->renderLogin($errors, ['email' => $email]);
    }

    /* ---------- REGISTER ---------- */

    public function showRegister(): void
    {
        $this->renderRegister([], []);
    }

    public function register(): void
    {
        $data = [
            'name'              => trim($_POST['name'] ?? ''),
            'email'             => strtolower(trim($_POST['email'] ?? '')),
            'organization_id'   => (int) ($_POST['organization_id'] ?? 0),
            'student_id_number' => trim($_POST['student_id_number'] ?? ''),
            'grade_class'       => trim($_POST['grade_class'] ?? ''),
            'phone'             => trim($_POST['phone'] ?? ''),
        ];
        $password = (string) ($_POST['password'] ?? '');
        $confirm  = (string) ($_POST['password_confirm'] ?? '');
        $errors   = [];

        $nameLen = mb_strlen($data['name']);
        if ($nameLen < 3 || $nameLen > 120) {
            $errors['name'] = 'Nama harus 3-120 karakter.';
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || strlen($data['email']) > 150) {
            $errors['email'] = 'Format email tidak valid.';
        } elseif (User::emailExists($data['email'])) {
            $errors['email'] = 'Email sudah terdaftar.';
        }

        if (!Organization::schoolExists($data['organization_id'])) {
            $errors['organization_id'] = 'Pilih sekolah kamu.';
        }

        if (mb_strlen($data['student_id_number']) > 50) {
            $errors['student_id_number'] = 'Maksimal 50 karakter.';
        }
        if (mb_strlen($data['grade_class']) > 30) {
            $errors['grade_class'] = 'Maksimal 30 karakter.';
        }
        if ($data['phone'] !== '' && !preg_match('/^[0-9+\-\s]{8,25}$/', $data['phone'])) {
            $errors['phone'] = 'Nomor HP tidak valid.';
        }

        if (
            strlen($password) < 8 || strlen($password) > 72
            || !preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)
        ) {
            $errors['password'] = 'Panjang 8-72 karakter, kombinasi huruf dan angka.';
        } elseif (!hash_equals($password, $confirm)) {
            $errors['password_confirm'] = 'Konfirmasi kata sandi tidak sama.';
        }

        if (!$errors) {
            try {
                $id = User::create([
                    'organization_id'   => $data['organization_id'],
                    'name'              => $data['name'],
                    'email'             => $data['email'],
                    'password_hash'     => password_hash($password, PASSWORD_DEFAULT),
                    'phone'             => $data['phone'] !== '' ? $data['phone'] : null,
                    'student_id_number' => $data['student_id_number'] !== '' ? $data['student_id_number'] : null,
                    'grade_class'       => $data['grade_class'] !== '' ? $data['grade_class'] : null,
                    'role'              => 'student',
                    'status'            => 'active',
                ]);

                Auth::login(User::findById($id));
                Flash::set('success', 'Akun berhasil dibuat. Selamat datang di CampusCart!');
                redirect('/');
            } catch (PDOException $e) {
                if ($e->getCode() !== '23000') { // 23000 = email duplikat (race condition)
                    throw $e;
                }
                $errors['email'] = 'Email sudah terdaftar.';
            }
        }

        $this->renderRegister($errors, $data);
    }

    /* ---------- LOGOUT ---------- */

    public function logout(): void
    {
        Auth::logout();
        Flash::set('success', 'Kamu telah keluar.');
        redirect('/');
    }

    /* ---------- HELPER ---------- */

    private function renderLogin(array $errors, array $old): void
    {
        $this->view('auth/login', ['title' => 'Masuk', 'errors' => $errors, 'old' => $old], 'auth');
    }

    private function renderRegister(array $errors, array $old): void
    {

        $this->view('auth/register', [
            'title'   => 'Daftar',
            'errors'  => $errors,
            'old'     => $old,
            'schools' => Organization::schools(),
        ], 'auth');
    }

    // Pembatasan percobaan login berbasis session (dasar saja)
    private function isLocked(): bool
    {
        return ($_SESSION['_login']['until'] ?? 0) > time();
    }

    private function failAttempt(): void
    {
        $state = $_SESSION['_login'] ?? ['count' => 0, 'until' => 0];
        $state['count']++;
        if ($state['count'] >= self::MAX_ATTEMPTS) {
            $state = ['count' => 0, 'until' => time() + self::LOCK_SECONDS];
        }
        $_SESSION['_login'] = $state;
    }
}
