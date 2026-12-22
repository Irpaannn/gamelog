<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

// Ringkasan angka katalog dari database
$summary = $pdo->query(
    "SELECT
        (SELECT COUNT(*) FROM games) AS total_games,
        (SELECT COUNT(*) FROM genres) AS total_genres,
        (SELECT COUNT(*) FROM reviews WHERE status = 'published') AS total_reviews,
        (SELECT COUNT(*) FROM users) AS total_users"
)->fetch();

// Game populer berdasarkan rata-rata rating published & jumlah review
$popularGames = $pdo->query(
    "SELECT
        g.id_game, g.nama_game, g.tahun_rilis, g.cover,
        gr.nama_genre,
        AVG(r.rating) AS average_rating,
        COUNT(r.id_review) AS total_reviews
     FROM games g
     JOIN genres gr ON gr.id_genre = g.id_genre
     LEFT JOIN reviews r ON r.id_game = g.id_game AND r.status = 'published'
     GROUP BY g.id_game, g.nama_game, g.tahun_rilis, g.cover, gr.nama_genre
     HAVING COUNT(r.id_review) > 0
     ORDER BY average_rating DESC, total_reviews DESC, g.nama_game ASC
     LIMIT 4"
)->fetchAll();

// Game terbaru berdasarkan tahun rilis dan tanggal ditambahkan
$latestGames = $pdo->query(
    "SELECT
        g.id_game, g.nama_game, g.tahun_rilis, g.cover,
        gr.nama_genre,
        AVG(r.rating) AS average_rating,
        COUNT(r.id_review) AS total_reviews
     FROM games g
     JOIN genres gr ON gr.id_genre = g.id_genre
     LEFT JOIN reviews r ON r.id_game = g.id_game AND r.status = 'published'
     GROUP BY g.id_game, g.nama_game, g.tahun_rilis, g.cover, g.created_at, gr.nama_genre
     ORDER BY g.tahun_rilis DESC, g.created_at DESC
     LIMIT 4"
)->fetchAll();

// Genre pilihan dengan jumlah game
$genreStats = $pdo->query(
    "SELECT gr.id_genre, gr.nama_genre, COUNT(g.id_game) AS total_games
     FROM genres gr
     LEFT JOIN games g ON g.id_genre = gr.id_genre
     GROUP BY gr.id_genre, gr.nama_genre
     ORDER BY total_games DESC, gr.nama_genre ASC
     LIMIT 8"
)->fetchAll();

$pageTitle       = 'GameLog — Informasi, Rating, dan Ulasan Video Game';
$pageDescription = 'Temukan informasi lengkap video game, rata-rata rating komunitas, dan ulasan terkurasi di GameLog.';
$activeNav       = 'home';

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<main class="container py-4">
  <?= render_flashes() ?>

  <section class="gl-hero" style="background-image: url('<?= e(base_url('assets/images/hero-banner.png')) ?>');">
    <div class="gl-hero-content">
      <h1 class="gl-hero-title">Catat, nilai, dan temukan game pilihanmu.</h1>
      <p class="gl-hero-desc">
        Lihat informasi ringkas tiap game, baca ulasan pemain lain, dan bagikan rating dari pengalaman bermainmu sendiri.
      </p>
      <div class="d-flex flex-wrap gap-2">
        <a href="<?= e(base_url('pages/games.php')) ?>" class="btn gl-btn-accent px-4">
          Jelajahi Katalog
        </a>
        <?php if (!is_logged_in()): ?>
          <a href="<?= e(base_url('auth/register.php')) ?>" class="btn gl-btn-ghost px-4">
            Buat Akun
          </a>
        <?php else: ?>
          <a href="<?= e(base_url('pages/my_reviews.php')) ?>" class="btn gl-btn-ghost px-4">
            Ulasan Saya
          </a>
        <?php endif; ?>
      </div>
      <p class="gl-hero-note mb-0 tabular-nums">
        <?= (int) ($summary['total_games'] ?? 0) ?> game &middot;
        <?= (int) ($summary['total_genres'] ?? 0) ?> genre &middot;
        <?= (int) ($summary['total_reviews'] ?? 0) ?> ulasan terbit
      </p>
    </div>
  </section>

  <section class="gl-section" aria-labelledby="popular-heading">
    <div class="gl-section-head">
      <div>
        <h2 class="gl-section-title" id="popular-heading">Rating Tertinggi</h2>
        <p class="gl-section-sub">Game dengan rata-rata ulasan paling tinggi saat ini.</p>
      </div>
      <a href="<?= e(base_url('pages/games.php?sort=rating_desc')) ?>" class="gl-more-link">
        Lihat semua <i class="bi bi-arrow-right"></i>
      </a>
    </div>

    <?php if ($popularGames === []): ?>
      <div class="gl-empty">
        <div class="gl-empty-icon"><i class="bi bi-star"></i></div>
        <p class="mb-0 text-muted">Belum ada game yang memiliki ulasan dipublikasikan.</p>
      </div>
    <?php else: ?>
      <div class="row row-cols-2 row-cols-md-4 g-3 g-lg-4">
        <?php foreach ($popularGames as $game): ?>
          <div class="col">
            <?php require __DIR__ . '/includes/game_card.php'; ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>

  <section class="gl-section" aria-labelledby="latest-heading">
    <div class="gl-section-head">
      <div>
        <h2 class="gl-section-title" id="latest-heading">Rilis Terbaru</h2>
        <p class="gl-section-sub">Game terbaru di katalog GameLog.</p>
      </div>
      <a href="<?= e(base_url('pages/games.php?sort=year_desc')) ?>" class="gl-more-link">
        Lihat lainnya <i class="bi bi-arrow-right"></i>
      </a>
    </div>

    <?php if ($latestGames === []): ?>
      <div class="gl-empty">
        <div class="gl-empty-icon"><i class="bi bi-controller"></i></div>
        <p class="mb-0 text-muted">Belum ada data game di katalog.</p>
      </div>
    <?php else: ?>
      <div class="row row-cols-2 row-cols-md-4 g-3 g-lg-4">
        <?php foreach ($latestGames as $game): ?>
          <div class="col">
            <?php require __DIR__ . '/includes/game_card.php'; ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>

  <section class="gl-section" aria-labelledby="genre-heading">
    <div class="gl-section-head">
      <div>
        <h2 class="gl-section-title" id="genre-heading">Genre</h2>
        <p class="gl-section-sub">Telusuri koleksi berdasarkan kategori permainan.</p>
      </div>
    </div>

    <div class="row row-cols-2 row-cols-md-4 g-3">
      <?php foreach ($genreStats as $genre): ?>
        <div class="col">
          <a href="<?= e(base_url('pages/games.php?genre=' . (int) $genre['id_genre'])) ?>" class="gl-genre-card">
            <span class="gl-genre-card-name"><?= e($genre['nama_genre']) ?></span>
            <span class="gl-genre-card-count"><?= (int) $genre['total_games'] ?> game</span>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
