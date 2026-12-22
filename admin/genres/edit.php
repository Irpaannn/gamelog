<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/admin_check.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM genres WHERE id_genre = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$genre = $stmt->fetch();

if (!$genre) {
    set_flash('danger', 'Genre tidak ditemukan.');
    redirect('admin/genres/index.php');
}

$oldName = old('nama_genre', (string) $genre['nama_genre']);
$oldDesc = old('deskripsi', (string) ($genre['deskripsi'] ?? ''));
clear_old_input();

$pageTitle     = 'Edit Genre — Admin GameLog';
$bodyClass     = 'gl-admin-body';
$isAdminLayout = true;
$activeAdmin   = 'genres';

require_once __DIR__ . '/../../includes/header.php';
?>
<div class="gl-admin-shell">
  <?php require_once __DIR__ . '/../../includes/admin_sidebar.php'; ?>
  <div class="gl-admin-main">
    <header class="gl-admin-topbar">
      <div class="d-flex align-items-center gap-3">
        <button type="button" class="btn gl-btn-ghost btn-sm d-lg-none" id="adminSidebarToggle"><i class="bi bi-list fs-5"></i></button>
        <h1 class="h5 fw-bold mb-0">Edit Genre</h1>
      </div>
      <a href="<?= e(base_url('admin/genres/index.php')) ?>" class="btn gl-btn-ghost btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </header>
    <main class="gl-admin-content">
      <?= render_flashes() ?>
      <form action="<?= e(base_url('admin/genres/update.php')) ?>" method="post" class="gl-panel" style="max-width: 600px;">
        <?= csrf_field() ?>
        <input type="hidden" name="id_genre" value="<?= (int) $genre['id_genre'] ?>">
        <div class="mb-3">
          <label for="nama_genre" class="form-label">Nama Genre <span class="text-danger">*</span></label>
          <input type="text" id="nama_genre" name="nama_genre" class="form-control gl-control" value="<?= e($oldName) ?>" maxlength="60" required>
        </div>
        <div class="mb-4">
          <label for="deskripsi" class="form-label">Deskripsi (Opsional)</label>
          <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control gl-control"><?= e($oldDesc) ?></textarea>
        </div>
        <div class="d-flex gap-2">
          <button type="submit" class="btn gl-btn-accent px-4">Perbarui Genre</button>
          <a href="<?= e(base_url('admin/genres/index.php')) ?>" class="btn gl-btn-ghost">Batal</a>
        </div>
      </form>
    </main>
  </div>
</div>
<script src="<?= e(base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js')) ?>"></script>
<script src="<?= e(base_url('assets/js/script.js')) ?>"></script>
</body>
</html>
