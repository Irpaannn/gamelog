<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/admin_check.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM platforms WHERE id_platform = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$platform = $stmt->fetch();

if (!$platform) {
    set_flash('danger', 'Platform tidak ditemukan.');
    redirect('admin/platforms/index.php');
}

$oldName = old('nama_platform', (string) $platform['nama_platform']);
clear_old_input();

$pageTitle     = 'Edit Platform — Admin GameLog';
$bodyClass     = 'gl-admin-body';
$isAdminLayout = true;
$activeAdmin   = 'platforms';

require_once __DIR__ . '/../../includes/header.php';
?>
<div class="gl-admin-shell">
  <?php require_once __DIR__ . '/../../includes/admin_sidebar.php'; ?>
  <div class="gl-admin-main">
    <header class="gl-admin-topbar">
      <div class="d-flex align-items-center gap-3">
        <button type="button" class="btn gl-btn-ghost btn-sm d-lg-none" id="adminSidebarToggle"><i class="bi bi-list fs-5"></i></button>
        <h1 class="h5 fw-bold mb-0">Edit Platform</h1>
      </div>
      <a href="<?= e(base_url('admin/platforms/index.php')) ?>" class="btn gl-btn-ghost btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </header>
    <main class="gl-admin-content">
      <?= render_flashes() ?>
      <form action="<?= e(base_url('admin/platforms/update.php')) ?>" method="post" class="gl-panel" style="max-width: 520px;">
        <?= csrf_field() ?>
        <input type="hidden" name="id_platform" value="<?= (int) $platform['id_platform'] ?>">
        <div class="mb-4">
          <label for="nama_platform" class="form-label">Nama Platform <span class="text-danger">*</span></label>
          <input type="text" id="nama_platform" name="nama_platform" class="form-control gl-control" value="<?= e($oldName) ?>" maxlength="80" required>
        </div>
        <div class="d-flex gap-2">
          <button type="submit" class="btn gl-btn-accent px-4">Perbarui Platform</button>
          <a href="<?= e(base_url('admin/platforms/index.php')) ?>" class="btn gl-btn-ghost">Batal</a>
        </div>
      </form>
    </main>
  </div>
</div>
<script src="<?= e(base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js')) ?>"></script>
<script src="<?= e(base_url('assets/js/script.js')) ?>"></script>
</body>
</html>
