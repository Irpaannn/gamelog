<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    set_flash('warning', 'Game tidak ditemukan.');
    redirect('pages/games.php');
}

// Ambil detail game + agregat rating hanya dari review berstatus published
$stmt = $pdo->prepare(
    "SELECT
        g.id_game, g.nama_game, g.developer, g.tahun_rilis, g.deskripsi, g.cover, g.created_at,
        gr.id_genre, gr.nama_genre,
        AVG(r.rating) AS average_rating,
        COUNT(r.id_review) AS total_reviews
     FROM games g
     JOIN genres gr ON gr.id_genre = g.id_genre
     LEFT JOIN reviews r ON r.id_game = g.id_game AND r.status = 'published'
     WHERE g.id_game = :id
     GROUP BY g.id_game, g.nama_game, g.developer, g.tahun_rilis, g.deskripsi, g.cover, g.created_at, gr.id_genre, gr.nama_genre"
);
$stmt->execute([':id' => $id]);
$game = $stmt->fetch();

if (!$game) {
    http_response_code(404);
    set_flash('danger', 'Data game tidak ditemukan.');
    redirect('pages/games.php');
}

// Ambil daftar platform game
$platStmt = $pdo->prepare(
    "SELECT p.id_platform, p.nama_platform
     FROM game_platforms gp
     JOIN platforms p ON p.id_platform = gp.id_platform
     WHERE gp.id_game = :id
     ORDER BY p.nama_platform ASC"
);
$platStmt->execute([':id' => $id]);
$platforms = $platStmt->fetchAll();

// Distribusi bintang (1-5) untuk review published
$distStmt = $pdo->prepare(
    "SELECT rating, COUNT(*) AS total
     FROM reviews
     WHERE id_game = :id AND status = 'published'
     GROUP BY rating"
);
$distStmt->execute([':id' => $id]);
$ratingCounts = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
foreach ($distStmt->fetchAll() as $row) {
    $star = (int) $row['rating'];
    if (isset($ratingCounts[$star])) {
        $ratingCounts[$star] = (int) $row['total'];
    }
}

// Ambil semua review berstatus published
$revStmt = $pdo->prepare(
    "SELECT r.id_review, r.id_user, r.rating, r.komentar, r.created_at, r.updated_at, u.username
     FROM reviews r
     JOIN users u ON u.id_user = r.id_user
     WHERE r.id_game = :id AND r.status = 'published'
     ORDER BY r.created_at DESC"
);
$revStmt->execute([':id' => $id]);
$reviews = $revStmt->fetchAll();

// Cek apakah user yang login sudah memiliki review (baik published maupun hidden)
$myReview = null;
if (is_logged_in()) {
    $myStmt = $pdo->prepare(
        "SELECT id_review, rating, komentar, status, created_at, updated_at
         FROM reviews
         WHERE id_game = :id_game AND id_user = :id_user
         LIMIT 1"
    );
    $myStmt->execute([
        ':id_game' => $id,
        ':id_user' => current_user_id(),
    ]);
    $myReview = $myStmt->fetch() ?: null;
}

$totalReviews = (int) $game['total_reviews'];
$avgRating    = $game['average_rating'] !== null ? (float) $game['average_rating'] : null;

$oldRating   = (int) old('rating', $myReview ? (string) $myReview['rating'] : '0');
$oldKomentar = old('komentar', $myReview ? (string) $myReview['komentar'] : '');
clear_old_input();

$pageTitle       = $game['nama_game'] . ' — GameLog';
$pageDescription = excerpt((string) ($game['deskripsi'] ?? ''), 155) ?: 'Detail informasi, rating, dan ulasan untuk ' . $game['nama_game'];
$activeNav       = 'games';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<main class="container py-4">
  <?= render_flashes() ?>

  <!-- Breadcrumb -->
  <nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb small mb-0">
      <li class="breadcrumb-item"><a href="<?= e(base_url('index.php')) ?>" class="text-secondary">Beranda</a></li>
      <li class="breadcrumb-item"><a href="<?= e(base_url('pages/games.php')) ?>" class="text-secondary">Katalog</a></li>
      <li class="breadcrumb-item active text-light" aria-current="page"><?= e($game['nama_game']) ?></li>
    </ol>
  </nav>

  <!-- Info Utama Game -->
  <section class="row g-4 g-lg-5 align-items-start mb-5">
    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
      <img src="<?= e(cover_url($game['cover'] ?? null)) ?>"
           alt="Cover <?= e($game['nama_game']) ?>"
           class="gl-detail-cover">
    </div>

    <div class="col-12 col-md-8 col-lg-9">
      <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
        <a href="<?= e(base_url('pages/games.php?genre=' . (int) $game['id_genre'])) ?>" class="gl-chip gl-chip-accent">
          <?= e($game['nama_genre']) ?>
        </a>
        <?php if (!empty($game['tahun_rilis'])): ?>
          <span class="gl-chip tabular-nums"><?= e((string) $game['tahun_rilis']) ?></span>
        <?php endif; ?>
      </div>

      <h1 class="display-6 fw-bold mb-2"><?= e($game['nama_game']) ?></h1>
      <p class="text-secondary mb-4">
        Dikembangkan oleh <span class="text-light fw-semibold"><?= e($game['developer']) ?></span>
      </p>

      <!-- Rating Rata-rata -->
      <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
        <div class="gl-rating-summary-box">
          <?php if ($totalReviews > 0 && $avgRating !== null): ?>
            <div class="gl-rating-score"><?= e(number_format($avgRating, 1)) ?></div>
            <div>
              <?= render_stars($avgRating) ?>
              <div class="small text-secondary mt-1">
                dari <strong>5.0</strong> &middot; <span class="tabular-nums"><?= $totalReviews ?></span> ulasan
              </div>
            </div>
          <?php else: ?>
            <div class="gl-rating-score text-subtle">&mdash;</div>
            <div>
              <div class="fw-semibold text-light">Belum ada rating</div>
              <div class="small text-secondary">Jadilah yang pertama memberikan ulasan.</div>
            </div>
          <?php endif; ?>
        </div>

        <?php if (is_admin()): ?>
          <a href="<?= e(base_url('admin/games/edit.php?id=' . (int) $game['id_game'])) ?>" class="btn gl-btn-ghost btn-sm">
            <i class="bi bi-pencil-square me-1"></i>Edit Game (Admin)
          </a>
        <?php endif; ?>
      </div>

      <div class="mb-4">
        <div class="gl-section-label mb-2">Platform</div>
        <?php if ($platforms === []): ?>
          <span class="text-secondary small">Belum ada platform ditentukan.</span>
        <?php else: ?>
          <div class="d-flex flex-wrap gap-2">
            <?php foreach ($platforms as $p): ?>
              <a href="<?= e(base_url('pages/games.php?platform=' . (int) $p['id_platform'])) ?>" class="gl-chip">
                <?= e($p['nama_platform']) ?>
              </a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <div>
        <h2 class="gl-section-label mb-2">Tentang Game</h2>
        <p class="text-body-copy mb-0" style="max-width: 72ch;">
          <?= nl2br(e($game['deskripsi'] ?: 'Deskripsi untuk game ini belum tersedia.')) ?>
        </p>
      </div>
    </div>
  </section>

  <!-- Ulasan & Distribusi Rating -->
  <section class="row g-4" id="ulasan">
    <!-- Kolom Distribusi Rating + Form Ulasan -->
    <div class="col-12 col-lg-5 order-lg-2">
      <!-- Distribusi Rating -->
      <?php if ($totalReviews > 0): ?>
        <div class="gl-panel mb-4">
          <h2 class="h6 fw-bold mb-3">Distribusi Rating</h2>
          <div class="d-flex flex-column gap-2">
            <?php for ($s = 5; $s >= 1; $s--): ?>
              <?php
                $cnt = $ratingCounts[$s];
                $pct = $totalReviews > 0 ? round(($cnt / $totalReviews) * 100) : 0;
              ?>
              <div class="d-flex align-items-center gap-2 small">
                <span class="tabular-nums text-secondary" style="width: 32px;"><?= $s ?> <i class="bi bi-star-fill text-warning"></i></span>
                <div class="gl-rating-bar-track">
                  <div class="gl-rating-bar-fill" style="width: <?= $pct ?>%;"></div>
                </div>
                <span class="tabular-nums text-secondary text-end" style="width: 28px;"><?= $cnt ?></span>
              </div>
            <?php endfor; ?>
          </div>
        </div>
      <?php endif; ?>

      <!-- Form Tulis / Edit Review -->
      <div class="gl-panel">
        <?php if (!is_logged_in()): ?>
          <h2 class="h5 fw-bold mb-2">Tulis Ulasan</h2>
          <p class="text-secondary small mb-3">
            Masuk dengan akun GameLog untuk memberikan rating 1–5 dan membagikan pengalaman bermain Anda.
          </p>
          <div class="d-flex gap-2">
            <a href="<?= e(base_url('auth/login.php')) ?>" class="btn gl-btn-accent btn-sm">Masuk</a>
            <a href="<?= e(base_url('auth/register.php')) ?>" class="btn gl-btn-ghost btn-sm">Daftar Akun</a>
          </div>
        <?php elseif ($myReview !== null): ?>
          <div class="d-flex align-items-center justify-content-between mb-2">
            <h2 class="h5 fw-bold mb-0">Edit Ulasan Anda</h2>
            <?php if ($myReview['status'] === 'hidden'): ?>
              <span class="badge text-bg-secondary">Disembunyikan Admin</span>
            <?php else: ?>
              <span class="badge bg-success-subtle text-success border border-success-subtle">Terbit</span>
            <?php endif; ?>
          </div>
          <p class="text-secondary small mb-3">
            Setiap pengguna hanya dapat menulis satu ulasan per game. Perbarui penilaian Anda di bawah ini.
          </p>

          <form action="<?= e(base_url('actions/review_update.php')) ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="id_review" value="<?= (int) $myReview['id_review'] ?>">
            <input type="hidden" name="id_game" value="<?= (int) $game['id_game'] ?>">

            <div class="mb-3">
              <label class="form-label d-block">Rating</label>
              <div class="gl-star-picker" role="radiogroup" aria-label="Pilih rating">
                <?php for ($s = 5; $s >= 1; $s--): ?>
                  <input type="radio" id="edit-star-<?= $s ?>" name="rating" value="<?= $s ?>"
                         <?= $oldRating === $s ? 'checked' : '' ?> required>
                  <label for="edit-star-<?= $s ?>" title="<?= $s ?> bintang"><i class="bi bi-star-fill"></i></label>
                <?php endfor; ?>
              </div>
              <div class="small text-warning mt-1" data-rating-label></div>
            </div>

            <div class="mb-3">
              <label for="edit-komentar" class="form-label">Ulasan</label>
              <textarea id="edit-komentar" name="komentar" rows="4" class="form-control gl-control"
                        minlength="10" maxlength="2000" required
                        data-char-count="edit-char-counter"
                        placeholder="Bagikan pengalaman bermain Anda (minimal 10 karakter)..."><?= e($oldKomentar) ?></textarea>
              <div class="d-flex justify-content-between small text-subtle mt-1">
                <span>Minimal 10 karakter</span>
                <span id="edit-char-counter" class="tabular-nums">0 / 2000 karakter</span>
              </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
              <button type="submit" class="btn gl-btn-accent btn-sm">
                <i class="bi bi-check2 me-1"></i>Simpan Perubahan
              </button>
            </div>
          </form>

          <hr class="border-secondary opacity-25 my-3">
          <form action="<?= e(base_url('actions/review_delete.php')) ?>" method="post" class="m-0">
            <?= csrf_field() ?>
            <input type="hidden" name="id_review" value="<?= (int) $myReview['id_review'] ?>">
            <input type="hidden" name="id_game" value="<?= (int) $game['id_game'] ?>">
            <button type="submit" class="btn btn-outline-danger btn-sm"
                    data-confirm-delete
                    data-confirm-message="Hapus ulasan Anda untuk game <?= e($game['nama_game']) ?>?">
              <i class="bi bi-trash3 me-1"></i>Hapus Ulasan Saya
            </button>
          </form>
        <?php else: ?>
          <h2 class="h5 fw-bold mb-2">Berikan Rating &amp; Ulasan</h2>
          <p class="text-secondary small mb-3">
            Ulasan Anda akan langsung tampil di halaman ini dan dihitung dalam rata-rata rating game.
          </p>

          <form action="<?= e(base_url('actions/review_add.php')) ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="id_game" value="<?= (int) $game['id_game'] ?>">

            <div class="mb-3">
              <label class="form-label d-block">Rating</label>
              <div class="gl-star-picker" role="radiogroup" aria-label="Pilih rating">
                <?php for ($s = 5; $s >= 1; $s--): ?>
                  <input type="radio" id="add-star-<?= $s ?>" name="rating" value="<?= $s ?>"
                         <?= $oldRating === $s ? 'checked' : '' ?> required>
                  <label for="add-star-<?= $s ?>" title="<?= $s ?> bintang"><i class="bi bi-star-fill"></i></label>
                <?php endfor; ?>
              </div>
              <div class="small text-warning mt-1" data-rating-label>Pilih bintang 1 sampai 5</div>
            </div>

            <div class="mb-3">
              <label for="add-komentar" class="form-label">Ulasan</label>
              <textarea id="add-komentar" name="komentar" rows="4" class="form-control gl-control"
                        minlength="10" maxlength="2000" required
                        data-char-count="add-char-counter"
                        placeholder="Ceritakan kelebihan, kekurangan, dan kesan Anda..."><?= e($oldKomentar) ?></textarea>
              <div class="d-flex justify-content-between small text-subtle mt-1">
                <span>Minimal 10 karakter</span>
                <span id="add-char-counter" class="tabular-nums">0 / 2000 karakter</span>
              </div>
            </div>

            <button type="submit" class="btn gl-btn-accent btn-sm w-100">
              <i class="bi bi-send me-1"></i>Kirim Ulasan
            </button>
          </form>
        <?php endif; ?>
      </div>
    </div>

    <!-- Kolom Daftar Review Publik -->
    <div class="col-12 col-lg-7 order-lg-1">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <h2 class="h4 fw-bold mb-0">Ulasan Pengguna <span class="text-secondary fs-6 tabular-nums">(<?= count($reviews) ?>)</span></h2>
      </div>

      <?php if ($reviews === []): ?>
        <div class="gl-empty">
          <div class="gl-empty-icon"><i class="bi bi-chat-square-text"></i></div>
          <h3 class="h6 fw-bold mb-1">Belum ada ulasan</h3>
          <p class="text-secondary small mb-0">Belum ada ulasan yang dipublikasikan untuk game ini.</p>
        </div>
      <?php else: ?>
        <div class="d-flex flex-column gap-3">
          <?php foreach ($reviews as $rev): ?>
            <?php $isMine = is_logged_in() && (int) $rev['id_user'] === current_user_id(); ?>
            <article class="gl-review-item">
              <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                <div class="d-flex align-items-center gap-2">
                  <span class="gl-avatar-sm" aria-hidden="true">
                    <?= e(mb_strtoupper(mb_substr($rev['username'], 0, 1, 'UTF-8'), 'UTF-8')) ?>
                  </span>
                  <div>
                    <div class="fw-semibold text-light d-flex align-items-center gap-2">
                      <?= e($rev['username']) ?>
                      <?php if ($isMine): ?>
                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle" style="font-size: 0.68rem;">Anda</span>
                      <?php endif; ?>
                    </div>
                    <div class="small text-subtle">
                      <?= e(format_date($rev['created_at'])) ?>
                      <?php if (!empty($rev['updated_at'])): ?>
                        &middot; disunting
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                  <?= render_stars((float) $rev['rating']) ?>
                  <span class="small fw-bold tabular-nums text-light"><?= (int) $rev['rating'] ?>/5</span>
                </div>
              </div>
              <p class="gl-review-text"><?= e($rev['komentar']) ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
