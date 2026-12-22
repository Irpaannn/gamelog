<?php
declare(strict_types=1);

$activeAdmin = $activeAdmin ?? 'dashboard';
$adminMenu = [
    ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'bi-grid-1x2', 'url' => 'admin/dashboard.php'],
    ['key' => 'games',     'label' => 'Kelola Game', 'icon' => 'bi-controller', 'url' => 'admin/games/index.php'],
    ['key' => 'genres',    'label' => 'Genre', 'icon' => 'bi-tags', 'url' => 'admin/genres/index.php'],
    ['key' => 'platforms', 'label' => 'Platform', 'icon' => 'bi-display', 'url' => 'admin/platforms/index.php'],
    ['key' => 'reviews',   'label' => 'Moderasi Review', 'icon' => 'bi-chat-left-text', 'url' => 'admin/reviews/index.php'],
    ['key' => 'users',     'label' => 'Pengguna', 'icon' => 'bi-people', 'url' => 'admin/users/index.php'],
];
?>
<aside class="gl-admin-sidebar" id="adminSidebar" aria-label="Navigasi Admin">
  <div class="gl-admin-brand-wrap">
    <a class="gl-brand" href="<?= e(base_url('admin/dashboard.php')) ?>">
      <span class="gl-brand-mark" aria-hidden="true"><i class="bi bi-controller"></i></span>
      <span class="gl-brand-text">Game<span>Log</span></span>
    </a>
    <span class="gl-admin-tag">Admin</span>
  </div>

  <nav class="gl-admin-nav">
    <?php foreach ($adminMenu as $item): ?>
      <a class="gl-admin-link <?= $activeAdmin === $item['key'] ? 'active' : '' ?>"
         href="<?= e(base_url($item['url'])) ?>">
        <i class="bi <?= e($item['icon']) ?>" aria-hidden="true"></i>
        <span><?= e($item['label']) ?></span>
      </a>
    <?php endforeach; ?>
  </nav>

  <div class="gl-admin-sidebar-footer">
    <a class="gl-admin-link" href="<?= e(base_url('index.php')) ?>">
      <i class="bi bi-arrow-left-circle" aria-hidden="true"></i>
      <span>Lihat Situs Publik</span>
    </a>
    <form action="<?= e(base_url('auth/logout.php')) ?>" method="post" class="m-0">
      <?= csrf_field() ?>
      <button type="submit" class="gl-admin-link w-100 text-start border-0 bg-transparent text-danger">
        <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
        <span>Keluar</span>
      </button>
    </form>
  </div>
</aside>
<div class="gl-sidebar-backdrop" id="adminBackdrop"></div>
