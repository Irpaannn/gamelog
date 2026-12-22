<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

// Ambil opsi filter dari database
$genres = $pdo->query('SELECT id_genre, nama_genre FROM genres ORDER BY nama_genre ASC')->fetchAll();
$platforms = $pdo->query('SELECT id_platform, nama_platform FROM platforms ORDER BY nama_platform ASC')->fetchAll();

// Validasi parameter pencarian, filter, sorting, dan pagination
$q          = trim((string) ($_GET['q'] ?? ''));
$genreId    = (int) ($_GET['genre'] ?? 0);
$platformId = (int) ($_GET['platform'] ?? 0);
$sortKey    = (string) ($_GET['sort'] ?? 'rating_desc');
$page       = max(1, (int) ($_GET['page'] ?? 1));
$perPage    = 8;

// Allowlist sorting untuk mencegah SQL Injection pada ORDER BY
$sortOptions = [
    'rating_desc' => ['label' => 'Rating Tertinggi', 'sql' => 'COALESCE(AVG(r.rating), -1) DESC, COUNT(r.id_review) DESC, g.nama_game ASC'],
    'year_desc'   => ['label' => 'Tahun Terbaru',    'sql' => 'COALESCE(g.tahun_rilis, 0) DESC, g.created_at DESC, g.nama_game ASC'],
    'title_asc'   => ['label' => 'Judul A–Z',        'sql' => 'g.nama_game ASC'],
    'title_desc'  => ['label' => 'Judul Z–A',        'sql' => 'g.nama_game DESC'],
    'reviews_desc'=> ['label' => 'Ulasan Terbanyak', 'sql' => 'COUNT(r.id_review) DESC, COALESCE(AVG(r.rating), -1) DESC, g.nama_game ASC'],
];
if (!array_key_exists($sortKey, $sortOptions)) {
    $sortKey = 'rating_desc';
}
$orderSql = $sortOptions[$sortKey]['sql'];

// Bangun kondisi WHERE dengan prepared statements
$where  = [];
$params = [];

if ($q !== '') {
    $where[]      = 'g.nama_game LIKE :q';
    $params[':q'] = '%' . $q . '%';
}

if ($genreId > 0) {
    $where[]          = 'g.id_genre = :genre';
    $params[':genre'] = $genreId;
}

if ($platformId > 0) {
    $where[]             = 'EXISTS (SELECT 1 FROM game_platforms gp WHERE gp.id_game = g.id_game AND gp.id_platform = :platform)';
    $params[':platform'] = $platformId;
}

$whereSql = $where !== [] ? 'WHERE ' . implode(' AND ', $where) : '';

// Hitung total hasil untuk pagination
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM games g {$whereSql}");
$countStmt->execute($params);
$totalGames = (int) $countStmt->fetchColumn();

$totalPages = max(1, (int) ceil($totalGames / $perPage));
if ($page > $totalPages) {
    $page = $totalPages;
}
$offset = ($page - 1) * $perPage;

// Ambil data halaman saat ini
$dataSql = "SELECT
                g.id_game, g.nama_game, g.developer, g.tahun_rilis, g.cover,
                gr.nama_genre,
                AVG(r.rating) AS average_rating,
                COUNT(r.id_review) AS total_reviews
            FROM games g
            JOIN genres gr ON gr.id_genre = g.id_genre
            LEFT JOIN reviews r ON r.id_game = g.id_game AND r.status = 'published'
            {$whereSql}
            GROUP BY g.id_game, g.nama_game, g.developer, g.tahun_rilis, g.cover, g.created_at, gr.nama_genre
            ORDER BY {$orderSql}
            LIMIT :limit OFFSET :offset";

$dataStmt = $pdo->prepare($dataSql);
foreach ($params as $key => $val) {
    $dataStmt->bindValue($key, $val);
}
$dataStmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$dataStmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$dataStmt->execute();
$games = $dataStmt->fetchAll();

$hasActiveFilter = ($q !== '' || $genreId > 0 || $platformId > 0 || $sortKey !== 'rating_desc');

$pageTitle       = 'Katalog Game — GameLog';
$pageDescription = 'Cari, saring, dan urutkan katalog video game berdasarkan judul, genre, platform, dan rating komunitas.';
$activeNav       = 'games';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<main class="container py-4">
  <?= render_flashes() ?>

  <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-2 mb-4">
    <div>
      <h1 class="h2 fw-bold mb-1">Katalog Game</h1>
      <p class="text-secondary mb-0">
        Menampilkan <span class="text-light fw-semibold tabular-nums"><?= $totalGames ?></span> game
        <?php if ($q !== ''): ?>
          untuk kata kunci &ldquo;<span class="text-warning"><?= e($q) ?></span>&rdquo;
        <?php endif; ?>
      </p>
    </div>
    <?php if ($hasActiveFilter): ?>
      <a href="<?= e(base_url('pages/games.php')) ?>" class="btn gl-btn-ghost btn-sm align-self-start align-self-md-auto">
        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset Filter
      </a>
    <?php endif; ?>
  </div>

  <!-- Bilah Pencarian & Filter -->
  <form method="get" action="<?= e(base_url('pages/games.php')) ?>" class="gl-panel gl-panel-compact mb-4">
    <div class="row g-3 align-items-end">
      <div class="col-12 col-lg-4">
        <label for="filter-q" class="form-label">Cari Judul</label>
        <input type="search" id="filter-q" name="q" class="form-control gl-control"
               value="<?= e($q) ?>" placeholder="Contoh: Aetheris, Hollow Harbor...">
      </div>

      <div class="col-6 col-md-4 col-lg-2">
        <label for="filter-genre" class="form-label">Genre</label>
        <select id="filter-genre" name="genre" class="form-select gl-control">
          <option value="0">Semua Genre</option>
          <?php foreach ($genres as $g): ?>
            <option value="<?= (int) $g['id_genre'] ?>" <?= $genreId === (int) $g['id_genre'] ? 'selected' : '' ?>>
              <?= e($g['nama_genre']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-6 col-md-4 col-lg-2">
        <label for="filter-platform" class="form-label">Platform</label>
        <select id="filter-platform" name="platform" class="form-select gl-control">
          <option value="0">Semua Platform</option>
          <?php foreach ($platforms as $p): ?>
            <option value="<?= (int) $p['id_platform'] ?>" <?= $platformId === (int) $p['id_platform'] ? 'selected' : '' ?>>
              <?= e($p['nama_platform']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-8 col-md-4 col-lg-2">
        <label for="filter-sort" class="form-label">Urutkan</label>
        <select id="filter-sort" name="sort" class="form-select gl-control">
          <?php foreach ($sortOptions as $key => $opt): ?>
            <option value="<?= e($key) ?>" <?= $sortKey === $key ? 'selected' : '' ?>>
              <?= e($opt['label']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-4 col-lg-2">
        <button type="submit" class="btn gl-btn-accent w-100">
          <i class="bi bi-funnel me-1"></i>Terapkan
        </button>
      </div>
    </div>
  </form>

  <!-- Grid Hasil Katalog -->
  <?php if ($games === []): ?>
    <div class="gl-empty">
      <div class="gl-empty-icon"><i class="bi bi-search"></i></div>
      <h2 class="h5 fw-bold mb-1">Tidak ada game ditemukan</h2>
      <p class="text-secondary mb-3">Coba ubah kata kunci pencarian atau hapus filter genre dan platform.</p>
      <a href="<?= e(base_url('pages/games.php')) ?>" class="btn gl-btn-accent btn-sm">Tampilkan Semua Game</a>
    </div>
  <?php else: ?>
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 g-lg-4">
      <?php foreach ($games as $game): ?>
        <div class="col">
          <?php require __DIR__ . '/../includes/game_card.php'; ?>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
      <nav class="mt-5" aria-label="Navigasi halaman katalog">
        <ul class="pagination gl-pagination justify-content-center flex-wrap">
          <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
            <a class="page-link" href="<?= e($page > 1 ? query_url(['page' => $page - 1]) : '#') ?>">
              <i class="bi bi-chevron-left"></i> Sebelumnya
            </a>
          </li>
          <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <li class="page-item <?= $i === $page ? 'active' : '' ?>">
              <a class="page-link tabular-nums" href="<?= e(query_url(['page' => $i])) ?>"><?= $i ?></a>
            </li>
          <?php endfor; ?>
          <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
            <a class="page-link" href="<?= e($page < $totalPages ? query_url(['page' => $page + 1]) : '#') ?>">
              Berikutnya <i class="bi bi-chevron-right"></i>
            </a>
          </li>
        </ul>
      </nav>
    <?php endif; ?>
  <?php endif; ?>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
