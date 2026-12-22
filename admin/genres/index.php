<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/admin_check.php';

$genres = $pdo->query(
    "SELECT gr.id_genre, gr.nama_genre, gr.deskripsi, COUNT(g.id_game) AS total_games
     FROM genres gr
     LEFT JOIN games g ON g.id_genre = gr.id_genre
     GROUP BY gr.id_genre, gr.nama_genre, gr.deskripsi
     ORDER BY gr.nama_genre ASC"
)->fetchAll();

$pageTitle     = 'Kelola Genre — Admin GameLog';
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
        <button type="button" class="btn gl-btn-ghost btn-sm d-lg-none" id="adminSidebarToggle" aria-label="Buka menu admin">
          <i class="bi bi-list fs-5"></i>
        </button>
        <div>
          <h1 class="h5 fw-bold mb-0">Kelola Genre</h1>
          <div class="small text-secondary"><span class="tabular-nums"><?= count($genres) ?></span> kategori genre terdaftar.</div>
        </div>
      </div>
      <a href="<?= e(base_url('admin/genres/create.php')) ?>" class="btn gl-btn-accent btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Tambah Genre
      </a>
    </header>

    <main class="gl-admin-content">
      <?= render_flashes() ?>

      <div class="gl-panel p-0 overflow-hidden">
        <div class="table-responsive">
          <table class="table gl-table table-hover align-middle">
            <thead>
              <tr>
                <th>Nama Genre</th>
                <th>Deskripsi</th>
                <th class="text-center">Jumlah Game</th>
                <th class="text-end">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($genres as $g): ?>
                <?php $gid = (int) $g['id_genre']; $cnt = (int) $g['total_games']; ?>
                <tr>
                  <td class="fw-semibold text-light"><?= e($g['nama_genre']) ?></td>
                  <td class="text-secondary small" style="max-width: 420px;"><?= e($g['deskripsi'] ?: '-') ?></td>
                  <td class="text-center tabular-nums">
                    <span class="gl-chip"><?= $cnt ?> game</span>
                  </td>
                  <td class="text-end text-nowrap">
                    <a href="<?= e(base_url('admin/genres/edit.php?id=' . $gid)) ?>" class="btn gl-btn-ghost btn-sm" title="Edit genre">
                      <i class="bi bi-pencil-square"></i>
                    </a>
                    <form action="<?= e(base_url('admin/genres/delete.php')) ?>" method="post" class="d-inline">
                      <?= csrf_field() ?>
                      <input type="hidden" name="id_genre" value="<?= $gid ?>">
                      <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus genre"
                              data-confirm-delete
                              data-confirm-message="Hapus genre '<?= e($g['nama_genre']) ?>'?"
                              <?= $cnt > 0 ? 'disabled title="Tidak dapat dihapus karena masih digunakan oleh ' . $cnt . ' game"' : '' ?>>
                        <i class="bi bi-trash3"></i>
                      </button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
      <p class="small text-subtle mt-3 mb-0">
        <i class="bi bi-info-circle me-1"></i>Genre yang masih digunakan oleh game tidak dapat dihapus demi menjaga integritas data.
      </p>
    </main>
  </div>
</div>

<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content gl-modal">
      <div class="modal-header border-0 pb-0">
        <h5 class="modal-title">Konfirmasi Penghapusan</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body"><p class="mb-0 text-secondary" id="confirmDeleteMessage"></p></div>
      <div class="modal-footer border-0 pt-0">
        <button type="button" class="btn gl-btn-ghost btn-sm" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-danger btn-sm" id="confirmDeleteBtn">Ya, Hapus</button>
      </div>
    </div>
  </div>
</div>

<script src="<?= e(base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js')) ?>"></script>
<script src="<?= e(base_url('assets/js/script.js')) ?>"></script>
</body>
</html>
