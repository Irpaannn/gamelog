<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth_check.php';

$stmt = $pdo->prepare('SELECT username, email FROM users WHERE id_user = :id LIMIT 1');
$stmt->execute([':id' => current_user_id()]);
$user = $stmt->fetch();

if (!$user) {
    redirect('auth/login.php');
}

$usernameVal = old('username', (string) $user['username']);
$emailVal    = old('email', (string) $user['email']);
clear_old_input();

$pageTitle = 'Edit Profil — GameLog';
$activeNav = '';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<main class="container py-4">
  <div class="mx-auto" style="max-width: 640px;">
    <?= render_flashes() ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h1 class="h3 fw-bold mb-1">Pengaturan Akun</h1>
        <p class="text-secondary small mb-0">Perbarui informasi profil atau ubah password Anda.</p>
      </div>
      <a href="<?= e(base_url('pages/profile.php')) ?>" class="btn gl-btn-ghost btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Kembali
      </a>
    </div>

    <div class="gl-panel mb-4">
      <h2 class="h5 fw-bold mb-3">Informasi Dasar</h2>
      <form action="<?= e(base_url('actions/profile_update.php')) ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="section" value="profile">

        <div class="mb-3">
          <label for="prof-username" class="form-label">Username</label>
          <input type="text" id="prof-username" name="username" class="form-control gl-control"
                 value="<?= e($usernameVal) ?>" minlength="3" maxlength="50" required>
          <div class="form-text text-subtle">3–50 karakter (huruf, angka, titik, strip, atau garis bawah).</div>
        </div>

        <div class="mb-4">
          <label for="prof-email" class="form-label">Email</label>
          <input type="email" id="prof-email" name="email" class="form-control gl-control"
                 value="<?= e($emailVal) ?>" maxlength="100" required>
        </div>

        <button type="submit" class="btn gl-btn-accent btn-sm px-4">
          <i class="bi bi-check2 me-1"></i>Simpan Profil
        </button>
      </form>
    </div>

    <div class="gl-panel">
      <h2 class="h5 fw-bold mb-1">Ubah Password</h2>
      <p class="text-secondary small mb-3">Masukkan password lama Anda untuk verifikasi keamanan.</p>
      <form action="<?= e(base_url('actions/profile_update.php')) ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="section" value="password">

        <div class="mb-3">
          <label for="current-password" class="form-label">Password Saat Ini</label>
          <input type="password" id="current-password" name="current_password" class="form-control gl-control"
                 required autocomplete="current-password">
        </div>

        <div class="mb-3">
          <label for="new-password" class="form-label">Password Baru</label>
          <input type="password" id="new-password" name="new_password" class="form-control gl-control"
                 minlength="6" required autocomplete="new-password">
        </div>

        <div class="mb-4">
          <label for="confirm-password" class="form-label">Konfirmasi Password Baru</label>
          <input type="password" id="confirm-password" name="password_confirmation" class="form-control gl-control"
                 minlength="6" required autocomplete="new-password">
        </div>

        <button type="submit" class="btn gl-btn-ghost btn-sm px-4">
          <i class="bi bi-shield-lock me-1"></i>Perbarui Password
        </button>
      </form>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
