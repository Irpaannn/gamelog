<?php
declare(strict_types=1);

$activeNav = $activeNav ?? '';
$navSearch = trim((string) ($_GET['q'] ?? ''));
?>
<header class="gl-header sticky-top">
  <nav class="navbar navbar-expand-lg gl-navbar" aria-label="Navigasi Utama">
    <div class="container">
      <a class="navbar-brand gl-brand" href="<?= e(base_url('index.php')) ?>">
        <span class="gl-brand-mark" aria-hidden="true">
          <i class="bi bi-controller"></i>
        </span>
        <span class="gl-brand-text">Game<span>Log</span></span>
      </a>

      <button class="navbar-toggler gl-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#glMainNav"
              aria-controls="glMainNav" aria-expanded="false" aria-label="Buka menu navigasi">
        <i class="bi bi-list"></i>
      </button>

      <div class="collapse navbar-collapse" id="glMainNav">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-lg-1">
          <li class="nav-item">
            <a class="nav-link <?= $activeNav === 'home' ? 'active' : '' ?>" href="<?= e(base_url('index.php')) ?>">
              Beranda
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $activeNav === 'games' ? 'active' : '' ?>" href="<?= e(base_url('pages/games.php')) ?>">
              Katalog
            </a>
          </li>
          <?php if (is_logged_in()): ?>
            <li class="nav-item">
              <a class="nav-link <?= $activeNav === 'my_reviews' ? 'active' : '' ?>" href="<?= e(base_url('pages/my_reviews.php')) ?>">
                Ulasan Saya
              </a>
            </li>
          <?php endif; ?>
          <?php if (is_admin()): ?>
            <li class="nav-item">
              <a class="nav-link <?= $activeNav === 'admin' ? 'active' : '' ?>" href="<?= e(base_url('admin/dashboard.php')) ?>">
                Admin
              </a>
            </li>
          <?php endif; ?>
        </ul>

        <form class="gl-nav-search me-lg-3 my-2 my-lg-0" action="<?= e(base_url('pages/games.php')) ?>" method="get" role="search">
          <i class="bi bi-search gl-search-icon" aria-hidden="true"></i>
          <input class="form-control form-control-sm gl-search-input" type="search" name="q"
                 value="<?= e($navSearch) ?>" placeholder="Cari judul game..." aria-label="Cari judul game">
        </form>

        <div class="d-flex align-items-center gap-2">
          <?php if (is_logged_in()): ?>
            <div class="dropdown">
              <button class="btn gl-user-btn dropdown-toggle" type="button" id="userMenuBtn"
                      data-bs-toggle="dropdown" aria-expanded="false">
                <span class="gl-avatar-sm" aria-hidden="true"><?= e(mb_strtoupper(mb_substr(current_username(), 0, 1, 'UTF-8'), 'UTF-8')) ?></span>
                <span class="d-inline-block text-truncate" style="max-width: 120px;"><?= e(current_username()) ?></span>
              </button>
              <ul class="dropdown-menu dropdown-menu-end gl-dropdown" aria-labelledby="userMenuBtn">
                <li>
                  <a class="dropdown-item" href="<?= e(base_url('pages/profile.php')) ?>">
                    <i class="bi bi-person me-2"></i>Profil Saya
                  </a>
                </li>
                <li>
                  <a class="dropdown-item" href="<?= e(base_url('pages/my_reviews.php')) ?>">
                    <i class="bi bi-chat-square-text me-2"></i>Riwayat Ulasan
                  </a>
                </li>
                <li>
                  <a class="dropdown-item" href="<?= e(base_url('pages/edit_profile.php')) ?>">
                    <i class="bi bi-gear me-2"></i>Pengaturan Akun
                  </a>
                </li>
                <?php if (is_admin()): ?>
                  <li><hr class="dropdown-divider"></li>
                  <li>
                    <a class="dropdown-item" href="<?= e(base_url('admin/dashboard.php')) ?>">
                      <i class="bi bi-grid-1x2 me-2"></i>Dashboard Admin
                    </a>
                  </li>
                <?php endif; ?>
                <li><hr class="dropdown-divider"></li>
                <li>
                  <form action="<?= e(base_url('auth/logout.php')) ?>" method="post" class="m-0">
                    <?= csrf_field() ?>
                    <button type="submit" class="dropdown-item text-danger">
                      <i class="bi bi-box-arrow-right me-2"></i>Keluar
                    </button>
                  </form>
                </li>
              </ul>
            </div>
          <?php else: ?>
            <a class="btn gl-btn-ghost btn-sm" href="<?= e(base_url('auth/login.php')) ?>">Masuk</a>
            <a class="btn gl-btn-accent btn-sm" href="<?= e(base_url('auth/register.php')) ?>">Daftar</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </nav>
</header>
