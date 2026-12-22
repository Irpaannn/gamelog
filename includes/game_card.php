<?php
// Dipakai ulang di Homepage dan Katalog.
$reviewCount = (int) ($game['total_reviews'] ?? 0);
$avgRating   = $game['average_rating'] !== null ? (float) $game['average_rating'] : null;
$detailUrl   = base_url('pages/detail.php?id=' . (int) $game['id_game']);
?>
<article class="gl-game-card">
  <a href="<?= e($detailUrl) ?>" class="gl-game-cover-wrap" aria-label="Lihat detail <?= e($game['nama_game']) ?>">
    <img src="<?= e(cover_url($game['cover'] ?? null)) ?>"
         alt="Cover <?= e($game['nama_game']) ?>"
         class="gl-game-cover"
         loading="lazy">
  </a>

  <div class="gl-game-body">
    <h3 class="gl-game-title">
      <a href="<?= e($detailUrl) ?>"><?= e($game['nama_game']) ?></a>
    </h3>
    <div class="gl-game-meta">
      <span><?= e($game['nama_genre'] ?? 'Umum') ?></span>
      <?php if (!empty($game['tahun_rilis'])): ?>
        <span class="gl-dot" aria-hidden="true">&middot;</span>
        <span class="tabular-nums"><?= e((string) $game['tahun_rilis']) ?></span>
      <?php endif; ?>
    </div>
    <div class="gl-game-rating">
      <?php if ($reviewCount > 0 && $avgRating !== null): ?>
        <i class="bi bi-star-fill" aria-hidden="true"></i>
        <strong><?= e(number_format($avgRating, 1)) ?></strong>
        <span>(<?= $reviewCount ?>)</span>
      <?php else: ?>
        <span class="text-subtle">Belum ada rating</span>
      <?php endif; ?>
    </div>
  </div>
</article>
