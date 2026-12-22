<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth_check.php';

$stmt = $pdo->prepare(
    "SELECT r.id_review, r.id_game, r.rating, r.komentar, r.status, r.created_at, r.updated_at,
            g.nama_game, g.cover, g.tahun_rilis, gr.nama_genre
     FROM reviews r
     JOIN games g ON g.id_game = r.id_game
     JOIN genres gr ON gr.id_genre = g.id_genre
     WHERE r.id_user = :id_user
     ORDER BY r.created_at DESC"
);
$stmt->execute([':id_user' => current_user_id()]);
$reviews = $stmt->fetchAll();

$pageTitle = 'Riwayat Ulasan Saya — GameLog';
$activeNav = 'my_reviews';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<main class="container py-4">
  <?= render_flashes() ?>

  <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end gap-2 mb-4">
    <div>
      <h1 class="h2 fw-bold mb-1">Riwayat Ulasan Saya</h1>
      <p class="text-secondary mb-0">
        Total <span class="text-light fw-semibold tabular-nums"><?= count($reviews) ?></span> ulasan yang pernah Anda tulis.
      </p>
    </div>
    <a href="<?= e(base_url('pages/games.php')) ?>" class="btn gl-btn-accent btn-sm align-self-start align-self-sm-auto">
      <i class="bi bi-plus-lg me-1"></i>Tulis Ulasan Baru
    </a>
  </div>

  <?php if ($reviews === []): ?>
    <div class="gl-empty">
      <div class="gl-empty-icon"><i class="bi bi-chat-square-text"></i></div>
      <h2 class="h5 fw-bold mb-1">Anda belum menulis ulasan</h2>
      <p class="text-secondary small mb-3">Pilih salah satu game dari katalog untuk memberikan rating dan ulasan.</p>
      <a href="<?= e(base_url('pages/games.php')) ?>" class="btn gl-btn-accent btn-sm">Jelajahi Katalog</a>
    </div>
  <?php else: ?>
    <div class="d-flex flex-column gap-3">
      <?php foreach ($reviews as $rev): ?>
        <article class="gl-review-item">
          <div class="d-flex flex-column flex-sm-row gap-3">
            <a href="<?= e(base_url('pages/detail.php?id=' . (int) $rev['id_game'])) ?>" class="flex-shrink-0">
              <img src="<?= e(cover_url($rev['cover'] ?? null)) ?>" alt="Cover <?= e($rev['nama_game']) ?>"
                   style="width: 72px; height: 96px; object-fit: cover; border-radius: 8px; border: 1px solid var(--gl-border);">
            </a>

            <div class="flex-grow-1 min-w-0">
              <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-1">
                <div>
                  <h2 class="h5 fw-bold mb-1">
                    <a href="<?= e(base_url('pages/detail.php?id=' . (int) $rev['id_game'])) ?>" class="text-light">
                      <?= e($rev['nama_game']) ?>
                    </a>
                  </h2>
                  <div class="small text-subtle d-flex flex-wrap align-items-center gap-2">
                    <span><?= e($rev['nama_genre']) ?></span>
                    <?php if (!empty($rev['tahun_rilis'])): ?>
                      <span>&middot; <?= e((string) $rev['tahun_rilis']) ?></span>
                    <?php endif; ?>
                    <span>&middot; <?= e(format_date($rev['created_at'])) ?></span>
                    <?php if (!empty($rev['updated_at'])): ?>
                      <span>&middot; disunting</span>
                    <?php endif; ?>
                  </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                  <?= render_stars((float) $rev['rating']) ?>
                  <span class="fw-bold tabular-nums small"><?= (int) $rev['rating'] ?>/5</span>
                  <?php if ($rev['status'] === 'hidden'): ?>
                    <span class="badge text-bg-secondary">Disembunyikan</span>
                  <?php else: ?>
                    <span class="badge bg-success-subtle text-success border border-success-subtle">Terbit</span>
                  <?php endif; ?>
                </div>
              </div>

              <p class="gl-review-text mt-2 mb-3"><?= e($rev['komentar']) ?></p>

              <div class="d-flex flex-wrap gap-2">
                <a href="<?= e(base_url('pages/detail.php?id=' . (int) $rev['id_game'] . '#ulasan')) ?>" class="btn gl-btn-ghost btn-sm">
                  <i class="bi bi-pencil-square me-1"></i>Edit Ulasan
                </a>
                <form action="<?= e(base_url('actions/review_delete.php')) ?>" method="post" class="m-0">
                  <?= csrf_field() ?>
                  <input type="hidden" name="id_review" value="<?= (int) $rev['id_review'] ?>">
                  <input type="hidden" name="return_to" value="my_reviews">
                  <button type="submit" class="btn btn-outline-danger btn-sm"
                          data-confirm-delete
                          data-confirm-message="Hapus ulasan Anda untuk game <?= e($rev['nama_game']) ?>?">
                    <i class="bi bi-trash3 me-1"></i>Hapus
                  </button>
                </form>
              </div>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
