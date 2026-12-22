<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/admin_check.php';
require_once __DIR__ . '/../../config/rawg.php';

$q         = trim((string) ($_GET['q'] ?? ''));
$results   = [];
$error     = '';
$genres    = $pdo->query('SELECT id_genre, nama_genre FROM genres ORDER BY nama_genre')->fetchAll();
$platforms = $pdo->query('SELECT id_platform, nama_platform FROM platforms ORDER BY nama_platform')->fetchAll();
$existingTitles = [];

if ($q !== '') {
    try {
        $response = rawg_request('games', [
            'search'    => $q,
            'page_size' => 12,
        ]);
        $results = is_array($response['results'] ?? null) ? $response['results'] : [];

        $names = [];
        foreach ($results as $item) {
            $title = mb_strtolower(trim((string) ($item['name'] ?? '')), 'UTF-8');
            if ($title !== '') {
                $names[] = $title;
            }
        }
        $names = array_values(array_unique($names));

        if ($names !== []) {
            $placeholders = implode(',', array_fill(0, count($names), '?'));
            $dupeStmt = $pdo->prepare("SELECT LOWER(nama_game) FROM games WHERE LOWER(nama_game) IN ({$placeholders})");
            $dupeStmt->execute($names);
            foreach ($dupeStmt->fetchAll(PDO::FETCH_COLUMN) as $existingName) {
                $existingTitles[mb_strtolower((string) $existingName, 'UTF-8')] = true;
            }
        }
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

$pageTitle     = 'Cari Game dari RAWG — Admin GameLog';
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
          <h1 class="h5 fw-bold mb-0">Cari Game dari RAWG</h1>
          <div class="small text-secondary">Cari judul di RAWG lalu impor langsung ke katalog.</div>
        </div>
      </div>
      <a href="<?= e(base_url('admin/games/index.php')) ?>" class="btn gl-btn-ghost btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Kembali
      </a>
    </header>

    <main class="gl-admin-content">
      <?= render_flashes() ?>

      <?php if ($error !== ''): ?>
        <div class="alert alert-danger gl-alert mb-4" role="alert"><?= e($error) ?></div>
      <?php endif; ?>

      <form method="get" class="gl-panel mb-4">
        <label for="rawg-q" class="form-label">Judul game</label>
        <div class="d-flex flex-column flex-sm-row gap-2">
          <input id="rawg-q" type="search" name="q" value="<?= e($q) ?>"
                 class="form-control gl-control" placeholder="Contoh: Elden Ring" required>
          <button class="btn gl-btn-accent text-nowrap" type="submit">
            <i class="bi bi-search me-1"></i>Cari
          </button>
        </div>
        <div class="form-text text-subtle mt-2">
          Pastikan judul dan tahun rilis sesuai sebelum mengimpor.
        </div>
      </form>

      <?php if ($q !== '' && $results === [] && $error === ''): ?>
        <div class="gl-empty">
          <div class="gl-empty-icon"><i class="bi bi-search"></i></div>
          <p class="mb-0 text-secondary">Tidak ada hasil untuk pencarian tersebut.</p>
        </div>
      <?php endif; ?>

      <?php foreach ($results as $game): ?>
        <?php
          $rawgId        = (int) ($game['id'] ?? 0);
          $name          = (string) ($game['name'] ?? '');
          $released      = (string) ($game['released'] ?? '');
          $image         = (string) ($game['background_image'] ?? '');
          $platformNames = array_filter(array_map(
              static fn ($item): string => (string) ($item['platform']['name'] ?? ''),
              $game['platforms'] ?? []
          ));
          $genreNames    = array_filter(array_map(
              static fn ($item): string => (string) ($item['name'] ?? ''),
              $game['genres'] ?? []
          ));
          $alreadyExists = isset($existingTitles[mb_strtolower(trim($name), 'UTF-8')]);
        ?>
        <div class="gl-panel mb-3">
          <div class="row g-3">
            <div class="col-4 col-md-2">
              <?php if ($image !== ''): ?>
                <img src="<?= e($image) ?>" alt="Cover <?= e($name) ?>" class="gl-rawg-cover" loading="lazy">
              <?php else: ?>
                <div class="gl-rawg-cover-empty">Tanpa cover</div>
              <?php endif; ?>
            </div>

            <div class="col-8 col-md-10">
              <h2 class="h6 fw-bold mb-1"><?= e($name) ?></h2>
              <div class="small text-secondary mb-2">
                Rilis: <?= e($released !== '' ? $released : 'Tidak diketahui') ?>
                &middot; ID RAWG: <span class="tabular-nums"><?= $rawgId ?></span>
              </div>
              <div class="small mb-1">
                <span class="text-secondary">Genre:</span>
                <?= e($genreNames !== [] ? implode(', ', $genreNames) : '-') ?>
              </div>
              <div class="small mb-3">
                <span class="text-secondary">Platform:</span>
                <?= e($platformNames !== [] ? implode(', ', $platformNames) : '-') ?>
              </div>

              <?php if ($alreadyExists): ?>
                <span class="gl-chip">Sudah ada di katalog</span>
              <?php elseif ($rawgId > 0): ?>
                <form method="post" action="<?= e(base_url('admin/games/rawg_import.php')) ?>"
                      class="border-top border-secondary border-opacity-25 pt-3">
                  <?= csrf_field() ?>
                  <input type="hidden" name="rawg_id" value="<?= $rawgId ?>">

                  <div class="row g-3">
                    <div class="col-12 col-md-4">
                      <label class="form-label small" for="genre-<?= $rawgId ?>">Genre utama</label>
                      <select id="genre-<?= $rawgId ?>" name="id_genre"
                              class="form-select form-select-sm gl-control" required>
                        <option value="">Pilih genre</option>
                        <?php foreach ($genres as $genre): ?>
                          <option value="<?= (int) $genre['id_genre'] ?>"><?= e($genre['nama_genre']) ?></option>
                        <?php endforeach; ?>
                      </select>
                    </div>

                    <div class="col-12 col-md-8">
                      <div class="form-label small">Platform (minimal satu)</div>
                      <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($platforms as $platform): ?>
                          <label class="form-check form-check-inline small m-0">
                            <input class="form-check-input" type="checkbox" name="platforms[]"
                                   value="<?= (int) $platform['id_platform'] ?>">
                            <span class="form-check-label"><?= e($platform['nama_platform']) ?></span>
                          </label>
                        <?php endforeach; ?>
                      </div>
                    </div>
                  </div>

                  <button type="submit" class="btn gl-btn-accent btn-sm mt-3">
                    <i class="bi bi-cloud-download me-1"></i>Impor ke GameLog
                  </button>
                </form>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>

      <p class="small text-subtle mt-4 mb-0">
        Data pencarian dan gambar berasal dari RAWG.
      </p>
    </main>
  </div>
</div>

<script src="<?= e(base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js')) ?>"></script>
<script src="<?= e(base_url('assets/js/script.js')) ?>"></script>
</body>
</html>
