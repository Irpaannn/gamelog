<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/admin_check.php';

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    set_flash('warning', 'Game tidak ditemukan.');
    redirect('admin/games/index.php');
}

$stmt = $pdo->prepare('SELECT * FROM games WHERE id_game = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$game = $stmt->fetch();
if (!$game) {
    set_flash('danger', 'Game tidak ditemukan.');
    redirect('admin/games/index.php');
}

$genres    = $pdo->query('SELECT id_genre, nama_genre FROM genres ORDER BY nama_genre ASC')->fetchAll();
$platforms = $pdo->query('SELECT id_platform, nama_platform FROM platforms ORDER BY nama_platform ASC')->fetchAll();

$selStmt = $pdo->prepare('SELECT id_platform FROM game_platforms WHERE id_game = :id');
$selStmt->execute([':id' => $id]);
$selectedPlatforms = array_map('intval', $selStmt->fetchAll(PDO::FETCH_COLUMN));

$oldName  = old('nama_game', (string) $game['nama_game']);
$oldGenre = (int) old('id_genre', (string) $game['id_genre']);
$oldDev   = old('developer', (string) $game['developer']);
$oldYear  = old('tahun_rilis', (string) ($game['tahun_rilis'] ?? ''));
$oldDesc  = old('deskripsi', (string) ($game['deskripsi'] ?? ''));
$oldPlats = $_SESSION['old_input']['platforms'] ?? $selectedPlatforms;
clear_old_input();

$pageTitle     = 'Edit Game — Admin GameLog';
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
          <h1 class="h5 fw-bold mb-0">Edit Game</h1>
          <div class="small text-secondary"><?= e($game['nama_game']) ?></div>
        </div>
      </div>
      <a href="<?= e(base_url('admin/games/index.php')) ?>" class="btn gl-btn-ghost btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Kembali
      </a>
    </header>

    <main class="gl-admin-content">
      <?= render_flashes() ?>

      <form action="<?= e(base_url('admin/games/update.php')) ?>" method="post" enctype="multipart/form-data" class="gl-panel">
        <?= csrf_field() ?>
        <input type="hidden" name="id_game" value="<?= (int) $game['id_game'] ?>">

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
            </div>

            <div class="mb-0">
              <label for="deskripsi" class="form-label">Deskripsi</label>
              <textarea id="deskripsi" name="deskripsi" rows="5" class="form-control gl-control"><?= e($oldDesc) ?></textarea>
            </div>
          </div>

          <div class="col-12 col-lg-4">
            <label for="cover" class="form-label d-block">Gambar Cover</label>
            <div class="d-flex flex-column align-items-start gap-3">
              <img src="<?= e(cover_url($game['cover'] ?? null)) ?>" alt="Cover <?= e($game['nama_game']) ?>"
                   class="gl-cover-preview" data-cover-preview>
              <input type="file" id="cover" name="cover" class="form-control form-control-sm gl-control"
                     accept="image/jpeg,image/png,image/webp" data-cover-input>
              <div class="small text-subtle">Biarkan kosong jika tidak ingin mengganti cover. Maksimal 2 MB (JPG/PNG/WebP).</div>
              <?php if (!empty($game['cover'])): ?>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" value="1" id="remove_cover" name="remove_cover">
                  <label class="form-check-label small text-secondary" for="remove_cover">Hapus cover saat ini</label>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>

        <hr class="border-secondary opacity-25 my-4">
        <div class="d-flex gap-2">
          <button type="submit" class="btn gl-btn-accent px-4">
            <i class="bi bi-check2 me-1"></i>Perbarui Game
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
