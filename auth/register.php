<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if (is_logged_in()) {
    redirect('index.php');
}

$errors   = [];
$username = '';
$email    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Sesi formulir tidak valid. Silakan muat ulang halaman dan coba lagi.';
    } else {
        $username = trim((string) ($_POST['username'] ?? ''));
        $email    = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $confirm  = (string) ($_POST['password_confirmation'] ?? '');

        if ($username === '' || $email === '' || $password === '' || $confirm === '') {
            $errors[] = 'Semua kolom wajib diisi.';
        }
        if ($username !== '' && !preg_match('/^[a-zA-Z0-9_.-]{3,50}$/', $username)) {
            $errors[] = 'Username harus 3–50 karakter dan hanya boleh berisi huruf, angka, titik, strip, atau garis bawah.';
        }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Format email tidak valid.';
        }
        if ($password !== '' && strlen($password) < 6) {
            $errors[] = 'Password minimal 6 karakter.';
        }
        if ($password !== $confirm) {
            $errors[] = 'Password dan konfirmasi password tidak cocok.';
        }

        if ($errors === []) {
            $chk = $pdo->prepare(
                'SELECT username, email FROM users WHERE username = :username OR email = :email LIMIT 1'
            );
            $chk->execute([':username' => $username, ':email' => $email]);
            $existing = $chk->fetch();

            if ($existing) {
                if (strcasecmp((string) $existing['email'], $email) === 0) {
                    $errors[] = 'Email sudah terdaftar. Silakan gunakan email lain atau login.';
                }
                if (strcasecmp((string) $existing['username'], $username) === 0) {
                    $errors[] = 'Username sudah digunakan. Silakan pilih username lain.';
                }
            }
        }

        if ($errors === []) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            // Registrasi publik selalu membuat akun dengan role 'user'
            $ins = $pdo->prepare(
                "INSERT INTO users (username, email, password, role) VALUES (:username, :email, :password, 'user')"
            );
            $ins->execute([
                ':username' => $username,
                ':email'    => $email,
                ':password' => $hash,
            ]);

            set_flash('success', 'Pendaftaran berhasil! Silakan masuk menggunakan akun baru Anda.');
            redirect('auth/login.php');
        }
    }
}

$pageTitle = 'Daftar Akun — GameLog';
$activeNav = '';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<main class="container py-4">
  <div class="gl-auth-wrap">
    <?= render_flashes() ?>

    <div class="gl-auth-card">
      <div class="mb-4">
        <h1 class="h3 fw-bold mb-1">Buat Akun Baru</h1>
        <p class="text-secondary small mb-0">Bergabung untuk memberikan rating dan ulasan video game.</p>
      </div>

      <?php if ($errors !== []): ?>
        <div class="alert alert-danger gl-alert mb-3" role="alert">
          <ul class="mb-0 ps-3">
            <?php foreach ($errors as $err): ?>
              <li><?= e($err) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form method="post" action="<?= e(base_url('auth/register.php')) ?>" novalidate>
        <?= csrf_field() ?>

        <div class="mb-3">
          <label for="reg-username" class="form-label">Username</label>
          <input type="text" id="reg-username" name="username" class="form-control gl-control"
                 value="<?= e($username) ?>" placeholder="contoh: rina_gaming" minlength="3" maxlength="50" required autocomplete="username">
        </div>

        <div class="mb-3">
          <label for="reg-email" class="form-label">Email</label>
          <input type="email" id="reg-email" name="email" class="form-control gl-control"
                 value="<?= e($email) ?>" placeholder="nama@email.com" maxlength="100" required autocomplete="email">
        </div>

        <div class="mb-3">
          <label for="reg-password" class="form-label">Password</label>
          <input type="password" id="reg-password" name="password" class="form-control gl-control"
                 placeholder="Minimal 6 karakter" minlength="6" required autocomplete="new-password">
        </div>

        <div class="mb-4">
          <label for="reg-confirm" class="form-label">Konfirmasi Password</label>
          <input type="password" id="reg-confirm" name="password_confirmation" class="form-control gl-control"
                 placeholder="Ulangi password" minlength="6" required autocomplete="new-password">
        </div>

        <button type="submit" class="btn gl-btn-accent w-100 py-2">
          <i class="bi bi-person-plus me-1"></i>Daftar Akun
        </button>
      </form>

      <p class="text-center text-secondary small mt-4 mb-0">
        Sudah memiliki akun?
        <a href="<?= e(base_url('auth/login.php')) ?>" class="text-warning fw-semibold">Masuk di sini</a>
      </p>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
