<?php
declare(strict_types=1);
$extraScripts = $extraScripts ?? [];
?>
<footer class="gl-footer mt-auto">
  <div class="container">
    <div class="row gy-4 align-items-start">
      <div class="col-lg-5">
        <a class="gl-brand mb-2 d-inline-flex" href="<?= e(base_url('index.php')) ?>">
          <span class="gl-brand-mark" aria-hidden="true"><i class="bi bi-controller"></i></span>
          <span class="gl-brand-text">Game<span>Log</span></span>
        </a>
        <p class="gl-footer-desc mb-0">
          Catatan, katalog, dan ulasan video game dari komunitas.
        </p>
      </div>
      <div class="col-6 col-lg-3 offset-lg-1">
        <h6 class="gl-footer-heading">Jelajahi</h6>
        <ul class="list-unstyled gl-footer-links mb-0">
          <li><a href="<?= e(base_url('index.php')) ?>">Beranda</a></li>
          <li><a href="<?= e(base_url('pages/games.php')) ?>">Katalog Game</a></li>
          <li><a href="<?= e(base_url('pages/games.php?sort=rating_desc')) ?>">Rating Tertinggi</a></li>
          <li><a href="<?= e(base_url('pages/games.php?sort=year_desc')) ?>">Rilis Terbaru</a></li>
        </ul>
      </div>
      <div class="col-6 col-lg-3">
        <h6 class="gl-footer-heading">Akun</h6>
        <ul class="list-unstyled gl-footer-links mb-0">
          <?php if (is_logged_in()): ?>
            <li><a href="<?= e(base_url('pages/profile.php')) ?>">Profil Saya</a></li>
            <li><a href="<?= e(base_url('pages/my_reviews.php')) ?>">Riwayat Ulasan</a></li>
            <?php if (is_admin()): ?>
              <li><a href="<?= e(base_url('admin/dashboard.php')) ?>">Dashboard Admin</a></li>
            <?php endif; ?>
          <?php else: ?>
            <li><a href="<?= e(base_url('auth/login.php')) ?>">Masuk</a></li>
            <li><a href="<?= e(base_url('auth/register.php')) ?>">Daftar Akun</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>

    <div class="gl-footer-bottom d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
      <span>&copy; <?= date('Y') ?> GameLog</span>
      <span>Data katalog dan ulasan awal bersifat demo lokal.</span>
    </div>
  </div>
</footer>

<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content gl-modal">
      <div class="modal-header border-0 pb-0">
        <h5 class="modal-title" id="confirmDeleteTitle">Konfirmasi Penghapusan</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <p class="mb-0 text-secondary" id="confirmDeleteMessage">Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.</p>
      </div>
      <div class="modal-footer border-0 pt-0">
        <button type="button" class="btn gl-btn-ghost btn-sm" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-danger btn-sm" id="confirmDeleteBtn">
          <i class="bi bi-trash3 me-1"></i>Ya, Hapus
        </button>
      </div>
    </div>
  </div>
</div>

<script src="<?= e(base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js')) ?>"></script>
<script src="<?= e(base_url('assets/js/script.js')) ?>"></script>
<?php foreach ($extraScripts as $script): ?>
  <script src="<?= e(base_url($script)) ?>"></script>
<?php endforeach; ?>
</body>
</html>
