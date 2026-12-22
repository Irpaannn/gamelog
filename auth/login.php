<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if (is_logged_in()) {
    redirect(is_admin() ? 'admin/dashboard.php' : 'index.php');
}

$errors = [];
$email  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Sesi formulir tidak valid. Silakan muat ulang halaman dan coba lagi.';
    } else {
        $email    = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            $errors[] = 'Email dan password wajib diisi.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Format email tidak valid.';
        } else {
            $stmt = $pdo->prepare(
                'SELECT id_user, username, email, password, role FROM users WHERE email = :email LIMIT 1'
            );
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, (string) $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['id_user']  = (int) $user['id_user'];
                $_SESSION['username'] = (string) $user['username'];
                $_SESSION['role']     = (string) $user['role'];

                set_flash('success', 'Selamat datang kembali, ' . $user['username'] . '!');

                $intended = $_SESSION['intended_url'] ?? '';
                unset($_SESSION['intended_url']);

                if ($user['role'] === 'admin') {
                    redirect('admin/dashboard.php');
                }
                if (is_string($intended) && $intended !== '' && !str_contains($intended, '://') && !str_starts_with($intended, 'auth/')) {
                    redirect($intended);
                }
                redirect('index.php');
            } else {
                // Pesan umum agar tidak membocorkan apakah email atau password yang salah
                $errors[] = 'Email atau password tidak sesuai.';
            }
        }
    }
}

$pageTitle = 'Masuk — GameLog';
$activeNav = '';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<main class="container py-4">
  <div class="gl-auth-wrap">
    <?= render_flashes() ?>

    <div class="gl-auth-card">
      <div class="mb-4">
        <h1 class="h3 fw-bold mb-1">Masuk ke GameLog</h1>
        <p class="text-secondary small mb-0">Kelola ulasan dan rating video game Anda.</p>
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

      <form method="post" action="<?= e(base_url('auth/login.php')) ?>" novalidate>
        <?= csrf_field() ?>

        <div class="mb-3">
          <label for="login-email" class="form-label">Email</label>
          <input type="email" id="login-email" name="email" class="form-control gl-control"
                 value="<?= e($email) ?>" placeholder="nama@email.com" required autocomplete="email">
        </div>

        <div class="mb-4">
          <label for="login-password" class="form-label">Password</label>
          <input type="password" id="login-password" name="password" class="form-control gl-control"
                 placeholder="Masukkan password" required autocomplete="current-password">
        </div>

        <button type="submit" class="btn gl-btn-accent w-100 py-2">
          <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
        </button>
      </form>

      <p class="text-center text-secondary small mt-4 mb-0">
        Belum punya akun?
        <a href="<?= e(base_url('auth/register.php')) ?>" class="text-warning fw-semibold">Daftar di sini</a>
      </p>
    </div>

    <div class="text-center mt-3 small text-subtle">
      <details>
        <summary class="text-secondary" style="cursor: pointer;">Akun demo lokal</summary>
        <div class="mt-2 p-2 rounded border border-secondary border-opacity-25 bg-black bg-opacity-25 text-start">
          <div><strong class="text-light">Admin:</strong> <code>admin@gamelog.local</code> / <code>Admin123!</code></div>
          <div><strong class="text-light">User:</strong> <code>andi@gamelog.local</code> / <code>User123!</code></div>
        </div>
      </details>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
