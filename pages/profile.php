<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth_check.php';

$userId = current_user_id();

$stmt = $pdo->prepare(
    'SELECT id_user, username, email, role, created_at FROM users WHERE id_user = :id LIMIT 1'
);
$stmt->execute([':id' => $userId]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    redirect('auth/login.php');
}

// Statistik ulasan milik pengguna
$statStmt = $pdo->prepare(
    "SELECT
        COUNT(*) AS total_reviews,
        SUM(CASE WHEN status = 'published' THEN 1 ELSE 0 END) AS published_count,
        AVG(rating) AS avg_given
     FROM reviews
     WHERE id_user = :id"
);
$statStmt->execute([':id' => $userId]);
$stats = $statStmt->fetch();

// 5 ulasan terakhir pengguna
$recentStmt = $pdo->prepare(
    "SELECT r.id_review, r.id_game, r.rating, r.komentar, r.status, r.created_at,
            g.nama_game, g.cover, gr.nama_genre
     FROM reviews r
     JOIN games g ON g.id_game = r.id_game
     JOIN genres gr ON gr.id_genre = g.id_genre
     WHERE r.id_user = :id
     ORDER BY r.created_at DESC
     LIMIT 5"
);
$recentStmt->execute([':id' => $userId]);
$recentReviews = $recentStmt->fetchAll();

$pageTitle = 'Profil Saya — GameLog';
$activeNav = '';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<main class="container py-4">
  <?= render_flashes() ?>

  <div class="row g-4">
    <!-- Kartu Profil -->
    <div class="col-12 col-lg-4">
      <div class="gl-panel">
        <div class="d-flex align-items-center gap-3 mb-4">
          <div class="gl-avatar-lg" aria-hidden="true">
            <?= e(mb_strtoupper(mb_substr($user['username'], 0, 1, 'UTF-8'), 'UTF-8')) ?>
          </div>
          <div class="min-w-0">
            <h1 class="h4 fw-bold mb-1 text-truncate"><?= e($user['username']) ?></h1>
            <div class="small text-secondary text-truncate"><?= e($user['email']) ?></div>
            <div class="mt-2">
              <?php if ($user['role'] === 'admin'): ?>
                <span class="gl-chip gl-chip-accent"><i class="bi bi-shield-check"></i>Admin</span>
              <?php else: ?>
                <span class="gl-chip">Pengguna</span>
              <?php endif; ?>
            </div>
          </div>
        </div>

        <div class="d-flex flex-column gap-2 small border-top border-secondary border-opacity-25 pt-3 mb-4">
          <div class="d-flex justify-content-between">
            <span class="text-secondary">Bergabung sejak</span>
            <span class="text-light fw-medium"><?= e(format_date($user['created_at'])) ?></span>
          </div>
          <div class="d-flex justify-content-between">
            <span class="text-secondary">Total ulasan</span>
            <span class="text-light fw-semibold tabular-nums"><?= (int) ($stats['total_reviews'] ?? 0) ?></span>
          </div>
          <div class="d-flex justify-content-between">
            <span class="text-secondary">Ulasan terbit</span>
            <span class="text-light fw-semibold tabular-nums"><?= (int) ($stats['published_count'] ?? 0) ?></span>
          </div>
          <div class="d-flex justify-content-between">
            <span class="text-secondary">Rata-rata rating diberikan</span>
            <span class="text-warning fw-semibold tabular-nums">
              <?= $stats['avg_given'] !== null ? e(number_format((float) $stats['avg_given'], 1)) . ' / 5' : '-' ?>
            </span>
          </div>
        </div>

        <div class="d-grid gap-2">
          <a href="<?= e(base_url('pages/edit_profile.php')) ?>" class="btn gl-btn-accent btn-sm">
            <i class="bi bi-pencil-square me-1"></i>Edit Profil &amp; Password
          </a>
          <a href="<?= e(base_url('pages/my_reviews.php')) ?>" class="btn gl-btn-ghost btn-sm">
            <i class="bi bi-chat-square-text me-1"></i>Semua Riwayat Ulasan
          </a>
        </div>
      </div>
    </div>

    <!-- Ulasan Terakhir -->
    <div class="col-12 col-lg-8">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 fw-bold mb-0">Ulasan Terbaru Anda</h2>
        <a href="<?= e(base_url('pages/my_reviews.php')) ?>" class="gl-more-link">
          Lihat semua <i class="bi bi-arrow-right"></i>
        </a>
      </div>

      <?php if ($recentReviews === []): ?>
        <div class="gl-empty">
          <div class="gl-empty-icon"><i class="bi bi-pencil-square"></i></div>
          <h3 class="h6 fw-bold mb-1">Belum ada ulasan</h3>
          <p class="text-secondary small mb-3">Jelajahi katalog dan berikan penilaian pertama Anda.</p>
          <a href="<?= e(base_url('pages/games.php')) ?>" class="btn gl-btn-accent btn-sm">Jelajahi Katalog</a>
        </div>
      <?php else: ?>
        <div class="d-flex flex-column gap-3">
          <?php foreach ($recentReviews as $rev): ?>
            <article class="gl-review-item">
              <div class="d-flex gap-3">
                <a href="<?= e(base_url('pages/detail.php?id=' . (int) $rev['id_game'])) ?>" class="flex-shrink-0">
                  <img src="<?= e(cover_url($rev['cover'] ?? null)) ?>" alt="Cover <?= e($rev['nama_game']) ?>"
                       style="width: 56px; height: 74px; object-fit: cover; border-radius: 7px; border: 1px solid var(--gl-border);">
                </a>
                <div class="flex-grow-1 min-w-0">
                  <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-1">
                    <div>
                      <a href="<?= e(base_url('pages/detail.php?id=' . (int) $rev['id_game'])) ?>" class="fw-bold text-light">
                        <?= e($rev['nama_game']) ?>
                      </a>
                      <div class="small text-subtle">
                        <?= e($rev['nama_genre']) ?> &middot; <?= e(format_date($rev['created_at'])) ?>
                        <?php if ($rev['status'] === 'hidden'): ?>
                          &middot; <span class="text-warning">Disembunyikan</span>
                        <?php endif; ?>
                      </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                      <?= render_stars((float) $rev['rating']) ?>
                      <span class="small fw-bold tabular-nums"><?= (int) $rev['rating'] ?>/5</span>
                    </div>
                  </div>
                  <p class="gl-review-text small mt-2 mb-2"><?= e($rev['komentar']) ?></p>
                  <a href="<?= e(base_url('pages/detail.php?id=' . (int) $rev['id_game'] . '#ulasan')) ?>" class="small text-warning fw-semibold">
                    Edit di halaman game <i class="bi bi-arrow-right-short"></i>
                  </a>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
