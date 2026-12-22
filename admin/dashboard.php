<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/admin_check.php';

// Ringkasan KPI dari database
$kpi = $pdo->query(
    "SELECT
        (SELECT COUNT(*) FROM games) AS total_games,
        (SELECT COUNT(*) FROM users) AS total_users,
        (SELECT COUNT(*) FROM reviews) AS total_reviews,
        (SELECT COUNT(*) FROM reviews WHERE status = 'hidden') AS hidden_reviews,
        (SELECT COUNT(*) FROM genres) AS total_genres,
        (SELECT COUNT(*) FROM platforms) AS total_platforms,
        (SELECT AVG(rating) FROM reviews WHERE status = 'published') AS avg_rating_all"
)->fetch();

// Jumlah game per genre untuk grafik dan tabel
$genreStats = $pdo->query(
    "SELECT gr.nama_genre, COUNT(g.id_game) AS total_games
     FROM genres gr
     LEFT JOIN games g ON g.id_genre = gr.id_genre
     GROUP BY gr.id_genre, gr.nama_genre
     ORDER BY total_games DESC, gr.nama_genre ASC"
)->fetchAll();

// Top Rated games (minimal 2 ulasan published agar lebih representatif)
$minReviews = 2;
$topStmt = $pdo->prepare(
    "SELECT g.id_game, g.nama_game, g.cover, gr.nama_genre,
            AVG(r.rating) AS average_rating,
            COUNT(r.id_review) AS total_reviews
     FROM games g
     JOIN genres gr ON gr.id_genre = g.id_genre
     JOIN reviews r ON r.id_game = g.id_game AND r.status = 'published'
     GROUP BY g.id_game, g.nama_game, g.cover, gr.nama_genre
     HAVING COUNT(r.id_review) >= :min_reviews
     ORDER BY average_rating DESC, total_reviews DESC, g.nama_game ASC
     LIMIT 5"
);
$topStmt->bindValue(':min_reviews', $minReviews, PDO::PARAM_INT);
$topStmt->execute();
$topGames = $topStmt->fetchAll();

// Aktivitas review terbaru
$recentReviews = $pdo->query(
    "SELECT r.id_review, r.rating, r.komentar, r.status, r.created_at,
            u.username, g.id_game, g.nama_game
     FROM reviews r
     JOIN users u ON u.id_user = r.id_user
     JOIN games g ON g.id_game = r.id_game
     ORDER BY r.created_at DESC
     LIMIT 6"
)->fetchAll();

$chartLabels = array_column($genreStats, 'nama_genre');
$chartValues = array_map('intval', array_column($genreStats, 'total_games'));

$pageTitle     = 'Dashboard Admin — GameLog';
$bodyClass     = 'gl-admin-body';
$isAdminLayout = true;
$activeAdmin   = 'dashboard';

require_once __DIR__ . '/../includes/header.php';
?>
<div class="gl-admin-shell">
  <?php require_once __DIR__ . '/../includes/admin_sidebar.php'; ?>

  <div class="gl-admin-main">
    <header class="gl-admin-topbar">
      <div class="d-flex align-items-center gap-3">
        <button type="button" class="btn gl-btn-ghost btn-sm d-lg-none" id="adminSidebarToggle" aria-label="Buka menu admin">
          <i class="bi bi-list fs-5"></i>
        </button>
        <div>
          <h1 class="h5 fw-bold mb-0">Dashboard Admin</h1>
          <div class="small text-secondary">Ringkasan data dan statistik katalog GameLog.</div>
        </div>
      </div>
      <div class="d-flex align-items-center gap-2">
        <a href="<?= e(base_url('admin/games/create.php')) ?>" class="btn gl-btn-accent btn-sm">
          <i class="bi bi-plus-lg me-1"></i>Tambah Game
        </a>
      </div>
    </header>

    <main class="gl-admin-content">
      <?= render_flashes() ?>

      <div class="row row-cols-2 row-cols-md-3 row-cols-xl-5 g-3 mb-4">
        <div class="col">
          <div class="gl-stat-card h-100">
            <div class="gl-stat-label">Total Game</div>
            <div class="gl-stat-value"><?= (int) $kpi['total_games'] ?></div>
          </div>
        </div>
        <div class="col">
          <div class="gl-stat-card h-100">
            <div class="gl-stat-label">Pengguna</div>
            <div class="gl-stat-value"><?= (int) $kpi['total_users'] ?></div>
          </div>
        </div>
        <div class="col">
          <div class="gl-stat-card h-100">
            <div class="gl-stat-label">Total Review</div>
            <div class="gl-stat-value"><?= (int) $kpi['total_reviews'] ?></div>
            <?php if ((int) $kpi['hidden_reviews'] > 0): ?>
              <div class="small text-warning mt-1"><?= (int) $kpi['hidden_reviews'] ?> disembunyikan</div>
            <?php endif; ?>
          </div>
        </div>
        <div class="col">
          <div class="gl-stat-card h-100">
            <div class="gl-stat-label">Genre / Platform</div>
            <div class="gl-stat-value"><?= (int) $kpi['total_genres'] ?> <span class="text-subtle fs-6">/ <?= (int) $kpi['total_platforms'] ?></span></div>
          </div>
        </div>
        <div class="col col-12">
          <div class="gl-stat-card h-100">
            <div class="gl-stat-label">Rata-rata Rating</div>
            <div class="gl-stat-value">
              <?= $kpi['avg_rating_all'] !== null ? e(number_format((float) $kpi['avg_rating_all'], 1)) : '-' ?>
            </div>
            <div class="small text-subtle mt-1">Ulasan terbit</div>
          </div>
        </div>
      </div>

      <!-- Grafik Genre & Game Rating Tertinggi -->
      <div class="row g-4 mb-4">
        <div class="col-12 col-xl-6">
          <div class="gl-panel h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h2 class="h6 fw-bold mb-0">Jumlah Game per Genre</h2>
              <a href="<?= e(base_url('admin/genres/index.php')) ?>" class="small text-warning">Kelola Genre</a>
            </div>
            <div style="position: relative; height: 260px;">
              <canvas id="genreBarChart" aria-label="Grafik jumlah game per genre"></canvas>
            </div>
          </div>
        </div>

        <div class="col-12 col-xl-6">
          <div class="gl-panel h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <div>
                <h2 class="h6 fw-bold mb-0">Game Rating Tertinggi</h2>
                <div class="small text-subtle">Syarat minimal <?= $minReviews ?> ulasan terbit.</div>
              </div>
              <a href="<?= e(base_url('admin/games/index.php')) ?>" class="small text-warning">Semua Game</a>
            </div>

            <?php if ($topGames === []): ?>
              <p class="text-secondary small mb-0">Belum ada game yang memenuhi syarat minimal <?= $minReviews ?> ulasan.</p>
            <?php else: ?>
              <div class="table-responsive">
                <table class="table gl-table table-hover align-middle">
                  <thead>
                    <tr>
                      <th>Game</th>
                      <th>Genre</th>
                      <th class="text-end">Rating</th>
                      <th class="text-end">Ulasan</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($topGames as $tg): ?>
                      <tr>
                        <td>
                          <div class="d-flex align-items-center gap-2">
                            <img src="<?= e(cover_url($tg['cover'] ?? null)) ?>" alt="" class="gl-thumb-cover" style="width: 34px; height: 46px;">
                            <a href="<?= e(base_url('pages/detail.php?id=' . (int) $tg['id_game'])) ?>" class="fw-semibold text-light">
                              <?= e($tg['nama_game']) ?>
                            </a>
                          </div>
                        </td>
                        <td class="text-secondary small"><?= e($tg['nama_genre']) ?></td>
                        <td class="text-end fw-bold text-warning tabular-nums">
                          <i class="bi bi-star-fill me-1 small"></i><?= e(number_format((float) $tg['average_rating'], 1)) ?>
                        </td>
                        <td class="text-end tabular-nums text-secondary"><?= (int) $tg['total_reviews'] ?></td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <!-- Aktivitas Review Terbaru -->
      <div class="gl-panel">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h2 class="h6 fw-bold mb-0">Aktivitas Ulasan Terbaru</h2>
          <a href="<?= e(base_url('admin/reviews/index.php')) ?>" class="small text-warning">Moderasi Review</a>
        </div>

        <?php if ($recentReviews === []): ?>
          <p class="text-secondary small mb-0">Belum ada ulasan masuk.</p>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table gl-table table-hover align-middle">
              <thead>
                <tr>
                  <th>Pengguna</th>
                  <th>Game</th>
                  <th>Rating</th>
                  <th>Kutipan</th>
                  <th>Status</th>
                  <th class="text-end">Tanggal</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($recentReviews as $rev): ?>
                  <tr>
                    <td class="fw-medium text-light"><?= e($rev['username']) ?></td>
                    <td>
                      <a href="<?= e(base_url('pages/detail.php?id=' . (int) $rev['id_game'])) ?>" class="text-secondary">
                        <?= e($rev['nama_game']) ?>
                      </a>
                    </td>
                    <td class="text-warning fw-semibold tabular-nums">
                      <i class="bi bi-star-fill me-1 small"></i><?= (int) $rev['rating'] ?>/5
                    </td>
                    <td class="text-secondary small" style="max-width: 280px;">
                      <?= e(excerpt($rev['komentar'], 70)) ?>
                    </td>
                    <td>
                      <?php if ($rev['status'] === 'published'): ?>
                        <span class="badge bg-success-subtle text-success border border-success-subtle">Terbit</span>
                      <?php else: ?>
                        <span class="badge text-bg-secondary">Disembunyikan</span>
                      <?php endif; ?>
                    </td>
                    <td class="text-end small text-subtle text-nowrap"><?= e(format_date($rev['created_at'])) ?></td>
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

<script src="<?= e(base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js')) ?>"></script>
<script src="<?= e(base_url('assets/vendor/chartjs/chart.umd.min.js')) ?>"></script>
<script src="<?= e(base_url('assets/js/script.js')) ?>"></script>
<script>
  const genreCanvas = document.getElementById('genreBarChart');
  if (genreCanvas && typeof Chart !== 'undefined') {
    new Chart(genreCanvas, {
      type: 'bar',
      data: {
        labels: <?= json_encode($chartLabels, JSON_UNESCAPED_UNICODE) ?>,
        datasets: [{
          label: 'Jumlah Game',
          data: <?= json_encode($chartValues) ?>,
          backgroundColor: 'rgba(229, 169, 60, 0.82)',
          hoverBackgroundColor: '#f0ba55',
          borderRadius: 6,
          borderSkipped: false,
          maxBarThickness: 36,
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: {
            backgroundColor: '#1b1b19',
            titleColor: '#f0eee9',
            bodyColor: '#e5a93c',
            borderColor: 'rgba(255,255,255,0.12)',
            borderWidth: 1,
            padding: 10,
          }
        },
        scales: {
          x: {
            grid: { display: false },
            ticks: { color: '#a3a098', font: { size: 12 } }
          },
          y: {
            beginAtZero: true,
            grid: { color: 'rgba(255,255,255,0.06)' },
            ticks: { color: '#a3a098', precision: 0, stepSize: 1 }
          }
        }
      }
    });
  }
</script>
</body>
</html>
