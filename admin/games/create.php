<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/admin_check.php';

$genres    = $pdo->query('SELECT id_genre, nama_genre FROM genres ORDER BY nama_genre ASC')->fetchAll();
$platforms = $pdo->query('SELECT id_platform, nama_platform FROM platforms ORDER BY nama_platform ASC')->fetchAll();

$oldName     = old('nama_game');
$oldGenre    = (int) old('id_genre', '0');
$oldDev      = old('developer');
$oldYear     = old('tahun_rilis', date('Y'));
$oldDesc     = old('deskripsi');
$oldPlats    = $_SESSION['old_input']['platforms'] ?? [];
clear_old_input();

$pageTitle     = 'Tambah Game — Admin GameLog';
$bodyClass     = 'gl-admin-body';
$isAdminLayout = true;
$activeAdmin   = 'games';

require_once __DIR__ . '/../../includes/header.php';
?>
<div class="gl-admin-shell">
  <?php require_once __DIR__ . '/../../includes/admin_sidebar.php'; ?>

  <div class="gl-admin-main">
    <header class="gl-admin-topbar">
      <div class="d-flex align-items-center gap-3">
        <button type="button" class="btn gl-btn-ghost btn-sm d-lg-none" id="adminSidebarToggle" aria-label="Buka menu admin">
          <i class="bi bi-list fs-5"></i>
        </button>
        <div>
          <h1 class="h5 fw-bold mb-0">Tambah Game Baru</h1>
          <div class="small text-secondary">Lengkapi informasi game dan unggah cover jika tersedia.</div>
        </div>
      </div>
      <a href="<?= e(base_url('admin/games/index.php')) ?>" class="btn gl-btn-ghost btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Kembali
      </a>
    </header>

    <main class="gl-admin-content">
      <?= render_flashes() ?>

      <form action="<?= e(base_url('admin/games/store.php')) ?>" method="post" enctype="multipart/form-data" class="gl-panel">
        <?= csrf_field() ?>

        <div class="row g-4">
          <div class="col-12 col-lg-8">
            <div class="mb-3">
              <label for="nama_game" class="form-label">Judul Game <span class="text-danger">*</span></label>
              <input type="text" id="nama_game" name="nama_game" class="form-control gl-control"
                     value="<?= e($oldName) ?>" maxlength="150" required>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-12 col-md-5">
                <label for="id_genre" class="form-label">Genre Utama <span class="text-danger">*</span></label>
                <select id="id_genre" name="id_genre" class="form-select gl-control" required>
                  <option value="">-- Pilih Genre --</option>
                  <?php foreach ($genres as $g): ?>
                    <option value="<?= (int) $g['id_genre'] ?>" <?= $oldGenre === (int) $g['id_genre'] ? 'selected' : '' ?>>
                      <?= e($g['nama_genre']) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-12 col-md-5">
                <label for="developer" class="form-label">Developer <span class="text-danger">*</span></label>
                <input type="text" id="developer" name="developer" class="form-control gl-control"
                       value="<?= e($oldDev) ?>" maxlength="150" required>
              </div>
              <div class="col-12 col-md-2">
                <label for="tahun_rilis" class="form-label">Tahun</label>
                <input type="number" id="tahun_rilis" name="tahun_rilis" class="form-control gl-control tabular-nums"
                       value="<?= e($oldYear) ?>" min="1970" max="<?= (int) date('Y') + 5 ?>">
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label d-block">Platform <span class="text-danger">*</span></label>
              <div class="d-flex flex-wrap gap-2">
                <?php foreach ($platforms as $p): ?>
                  <?php
                    $pid = (int) $p['id_platform'];
                    $checked = is_array($oldPlats) && in_array($pid, array_map('intval', $oldPlats), true);
                  ?>
                  <div class="form-check form-check-inline m-0">
                    <input class="btn-check" type="checkbox" name="platforms[]" id="plat-<?= $pid ?>"
                           value="<?= $pid ?>" <?= $checked ? 'checked' : '' ?>>
                    <label class="btn gl-btn-ghost btn-sm" for="plat-<?= $pid ?>"><?= e($p['nama_platform']) ?></label>
                  </div>
                <?php endforeach; ?>
              </div>
              <div class="form-text text-subtle">Pilih satu atau lebih platform.</div>
            </div>

            <div class="mb-0">
              <label for="deskripsi" class="form-label">Deskripsi</label>
              <textarea id="deskripsi" name="deskripsi" rows="5" class="form-control gl-control"
                        placeholder="Ringkasan alur cerita, gameplay, dan fitur utama game..."><?= e($oldDesc) ?></textarea>
            </div>
          </div>

          <div class="col-12 col-lg-4">
            <label for="cover" class="form-label d-block">Gambar Cover (Opsional)</label>
            <div class="d-flex flex-column align-items-start gap-3">
              <img src="<?= e(base_url('assets/images/placeholder-cover.png')) ?>" alt="Preview cover"
                   class="gl-cover-preview" data-cover-preview>
              <input type="file" id="cover" name="cover" class="form-control form-control-sm gl-control"
                     accept="image/jpeg,image/png,image/webp" data-cover-input>
              <div class="small text-subtle">Format JPG, PNG, atau WebP. Maksimal 2 MB. Rasio ideal 3:4.</div>
            </div>
          </div>
        </div>

        <hr class="border-secondary opacity-25 my-4">
        <div class="d-flex gap-2">
          <button type="submit" class="btn gl-btn-accent px-4">
            <i class="bi bi-check2 me-1"></i>Simpan Game
          </button>
          <a href="<?= e(base_url('admin/games/index.php')) ?>" class="btn gl-btn-ghost">Batal</a>
        </div>
      </form>
    </main>
  </div>
</div>

<script src="<?= e(base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js')) ?>"></script>
<script src="<?= e(base_url('assets/js/script.js')) ?>"></script>
<style>
  .btn-check:checked + .gl-btn-ghost {
    background: var(--gl-accent-soft);
    border-color: var(--gl-accent);
    color: var(--gl-accent);
  }
</style>
</body>
</html>
