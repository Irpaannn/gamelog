<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/admin_check.php';

$q      = trim((string) ($_GET['q'] ?? ''));
$status = (string) ($_GET['status'] ?? '');

$where  = [];
$params = [];

if ($q !== '') {
    $where[] = '(g.nama_game LIKE :q_game
                 OR u.username LIKE :q_user
                 OR r.komentar LIKE :q_comment)';

    $searchTerm = '%' . $q . '%';

    $params[':q_game'] = $searchTerm;
    $params[':q_user'] = $searchTerm;
    $params[':q_comment'] = $searchTerm;
}
if (in_array($status, ['published', 'hidden'], true)) {
    $where[]           = 'r.status = :status';
    $params[':status'] = $status;
} else {
    $status = '';
}

$whereSql = $where !== [] ? 'WHERE ' . implode(' AND ', $where) : '';

$stmt = $pdo->prepare(
    "SELECT r.id_review, r.rating, r.komentar, r.status, r.created_at,
            u.username, g.id_game, g.nama_game
     FROM reviews r
     JOIN users u ON u.id_user = r.id_user
     JOIN games g ON g.id_game = r.id_game
     {$whereSql}
     ORDER BY r.created_at DESC"
);
$stmt->execute($params);
$reviews = $stmt->fetchAll();

$pageTitle     = 'Moderasi Review — Admin GameLog';
$bodyClass     = 'gl-admin-body';
$isAdminLayout = true;
$activeAdmin   = 'reviews';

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
          <h1 class="h5 fw-bold mb-0">Moderasi Review</h1>
          <div class="small text-secondary"><span class="tabular-nums"><?= count($reviews) ?></span> ulasan ditampilkan.</div>
        </div>
      </div>
    </header>

    <main class="gl-admin-content">
      <?= render_flashes() ?>

      <form method="get" class="gl-panel gl-panel-compact mb-4">
        <div class="row g-2 align-items-center">
          <div class="col-12 col-md-5 col-lg-4">
            <input type="search" name="q" value="<?= e($q) ?>" class="form-control form-control-sm gl-control"
                   placeholder="Cari game, pengguna, atau isi ulasan...">
          </div>
          <div class="col-7 col-md-3 col-lg-2">
            <select name="status" class="form-select form-select-sm gl-control">
              <option value="">Semua Status</option>
              <option value="published" <?= $status === 'published' ? 'selected' : '' ?>>Terbit</option>
              <option value="hidden" <?= $status === 'hidden' ? 'selected' : '' ?>>Disembunyikan</option>
            </select>
          </div>
          <div class="col-auto">
            <button type="submit" class="btn gl-btn-accent btn-sm">Filter</button>
          </div>
          <?php if ($q !== '' || $status !== ''): ?>
            <div class="col-auto">
              <a href="<?= e(base_url('admin/reviews/index.php')) ?>" class="btn gl-btn-ghost btn-sm">Reset</a>
            </div>
          <?php endif; ?>
        </div>
      </form>

      <div class="gl-panel p-0 overflow-hidden">
        <?php if ($reviews === []): ?>
          <div class="p-5 text-center text-secondary">Tidak ada review sesuai filter.</div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table gl-table table-hover align-middle">
              <thead>
                <tr>
                  <th>Pengguna</th>
                  <th>Game</th>
                  <th>Rating</th>
                  <th>Isi Ulasan</th>
                  <th>Status</th>
                  <th>Tanggal</th>
                  <th class="text-end">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($reviews as $rev): ?>
                  <?php
                    $rid = (int) $rev['id_review'];
                    $nextStatus = $rev['status'] === 'published' ? 'hidden' : 'published';
                  ?>
                  <tr>
                    <td class="fw-medium text-light text-nowrap"><?= e($rev['username']) ?></td>
                    <td class="text-nowrap">
                      <a href="<?= e(base_url('pages/detail.php?id=' . (int) $rev['id_game'])) ?>" class="text-secondary">
                        <?= e($rev['nama_game']) ?>
                      </a>
                    </td>
                    <td class="text-warning fw-semibold tabular-nums text-nowrap">
                      <i class="bi bi-star-fill small me-1"></i><?= (int) $rev['rating'] ?>/5
                    </td>
                    <td class="small text-secondary" style="min-width: 240px; max-width: 360px;">
                      <?= e($rev['komentar']) ?>
                    </td>
                    <td>
                      <?php if ($rev['status'] === 'published'): ?>
                        <span class="badge bg-success-subtle text-success border border-success-subtle">Terbit</span>
                      <?php else: ?>
                        <span class="badge text-bg-secondary">Disembunyikan</span>
                      <?php endif; ?>
                    </td>
                    <td class="small text-subtle text-nowrap"><?= e(format_date($rev['created_at'])) ?></td>
                    <td class="text-end text-nowrap">
                      <form action="<?= e(base_url('admin/reviews/update_status.php')) ?>" method="post" class="d-inline">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id_review" value="<?= $rid ?>">
                        <input type="hidden" name="status" value="<?= e($nextStatus) ?>">
                        <button type="submit" class="btn gl-btn-ghost btn-sm"
                                title="<?= $nextStatus === 'hidden' ? 'Sembunyikan dari publik' : 'Tampilkan kembali' ?>">
                          <?php if ($nextStatus === 'hidden'): ?>
                            <i class="bi bi-eye-slash me-1"></i>Sembunyikan
                          <?php else: ?>
                            <i class="bi bi-eye me-1"></i>Terbitkan
                          <?php endif; ?>
                        </button>
                      </form>
                      <form action="<?= e(base_url('admin/reviews/delete.php')) ?>" method="post" class="d-inline">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id_review" value="<?= $rid ?>">
                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus review"
                                data-confirm-delete
                                data-confirm-message="Hapus permanen ulasan dari '<?= e($rev['username']) ?>' untuk game '<?= e($rev['nama_game']) ?>'?">
                          <i class="bi bi-trash3"></i>
                        </button>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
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
