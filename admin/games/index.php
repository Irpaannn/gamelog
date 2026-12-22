<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/admin_check.php';

$q = trim((string) ($_GET['q'] ?? ''));
$params = [];
$whereSql = '';

if ($q !== '') {
    $whereSql = 'WHERE g.nama_game LIKE :q_nama OR g.developer LIKE :q_developer';
    $params[':q_nama'] = '%' . $q . '%';
    $params[':q_developer'] = '%' . $q . '%';
}

$stmt = $pdo->prepare(
    "SELECT g.id_game, g.nama_game, g.developer, g.tahun_rilis, g.cover,
            gr.nama_genre,
            AVG(r.rating) AS average_rating,
            COUNT(r.id_review) AS total_reviews
     FROM games g
     JOIN genres gr ON gr.id_genre = g.id_genre
     LEFT JOIN reviews r ON r.id_game = g.id_game AND r.status = 'published'
     {$whereSql}
     GROUP BY g.id_game, g.nama_game, g.developer, g.tahun_rilis, g.cover, g.created_at, gr.nama_genre
     ORDER BY g.created_at DESC, g.id_game DESC"
);
$stmt->execute($params);
$games = $stmt->fetchAll();

$platformsMap = fetch_platforms_map($pdo, array_column($games, 'id_game'));

$pageTitle     = 'Kelola Game — Admin GameLog';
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
          <h1 class="h5 fw-bold mb-0">Kelola Data Game</h1>
          <div class="small text-secondary"><span class="tabular-nums"><?= count($games) ?></span> game terdaftar di katalog.</div>
        </div>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <a href="<?= e(base_url('admin/games/rawg.php')) ?>" class="btn gl-btn-ghost btn-sm">
          <i class="bi bi-cloud-download me-1"></i>Cari dari RAWG
        </a>
        <a href="<?= e(base_url('admin/games/create.php')) ?>" class="btn gl-btn-accent btn-sm">
          <i class="bi bi-plus-lg me-1"></i>Tambah Game
        </a>
      </div>
    </header>

    <main class="gl-admin-content">
      <?= render_flashes() ?>

      <form method="get" class="gl-panel gl-panel-compact mb-4">
        <div class="row g-2 align-items-center">
          <div class="col-12 col-md-8 col-lg-5">
            <input type="search" name="q" value="<?= e($q) ?>" class="form-control form-control-sm gl-control"
                   placeholder="Cari judul game atau developer...">
          </div>
          <div class="col-auto">
            <button type="submit" class="btn gl-btn-accent btn-sm">Cari</button>
          </div>
          <?php if ($q !== ''): ?>
            <div class="col-auto">
              <a href="<?= e(base_url('admin/games/index.php')) ?>" class="btn gl-btn-ghost btn-sm">Reset</a>
            </div>
          <?php endif; ?>
        </div>
      </form>

      <div class="gl-panel p-0 overflow-hidden">
        <?php if ($games === []): ?>
          <div class="p-5 text-center text-secondary">
            Tidak ada data game ditemukan.
          </div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table gl-table table-hover align-middle">
              <thead>
                <tr>
                  <th>Game</th>
                  <th>Genre</th>
                  <th>Platform</th>
                  <th class="text-center">Tahun</th>
                  <th class="text-end">Rating</th>
                  <th class="text-end">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($games as $game): ?>
                  <?php
                    $gid = (int) $game['id_game'];
                    $plats = $platformsMap[$gid] ?? [];
                  ?>
                  <tr>
                    <td>
                      <div class="d-flex align-items-center gap-3">
                        <img src="<?= e(cover_url($game['cover'] ?? null)) ?>" alt="" class="gl-thumb-cover">
                        <div>
                          <div class="fw-semibold text-light"><?= e($game['nama_game']) ?></div>
                          <div class="small text-subtle"><?= e($game['developer']) ?></div>
                        </div>
                      </div>
                    </td>
                    <td><span class="gl-chip"><?= e($game['nama_genre']) ?></span></td>
                    <td>
                      <div class="small text-secondary" style="max-width: 190px;">
                        <?= $plats !== [] ? e(implode(', ', array_column($plats, 'nama_platform'))) : '-' ?>
                      </div>
                    </td>
                    <td class="text-center tabular-nums text-secondary"><?= e((string) ($game['tahun_rilis'] ?? '-')) ?></td>
                    <td class="text-end">
                      <?php if ((int) $game['total_reviews'] > 0): ?>
                        <span class="text-warning fw-semibold tabular-nums">
                          <i class="bi bi-star-fill small me-1"></i><?= e(number_format((float) $game['average_rating'], 1)) ?>
                        </span>
                        <div class="small text-subtle tabular-nums"><?= (int) $game['total_reviews'] ?> ulasan</div>
                      <?php else: ?>
                        <span class="small text-subtle">Belum ada</span>
                      <?php endif; ?>
                    </td>
                    <td class="text-end text-nowrap">
                      <a href="<?= e(base_url('pages/detail.php?id=' . $gid)) ?>" class="btn gl-btn-ghost btn-sm" title="Lihat di situs">
                        <i class="bi bi-eye"></i>
                      </a>
                      <a href="<?= e(base_url('admin/games/edit.php?id=' . $gid)) ?>" class="btn gl-btn-ghost btn-sm" title="Edit game">
                        <i class="bi bi-pencil-square"></i>
                      </a>
                      <form action="<?= e(base_url('admin/games/delete.php')) ?>" method="post" class="d-inline">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id_game" value="<?= $gid ?>">
                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus game"
                                data-confirm-delete
                                data-confirm-message="Hapus game '<?= e($game['nama_game']) ?>'? Semua relasi platform dan ulasan terkait juga akan dihapus.">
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
      <div class="modal-body">
        <p class="mb-0 text-secondary" id="confirmDeleteMessage"></p>
      </div>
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
