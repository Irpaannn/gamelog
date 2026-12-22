<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/admin_check.php';

$users = $pdo->query(
    "SELECT u.id_user, u.username, u.email, u.role, u.created_at,
            COUNT(r.id_review) AS total_reviews
     FROM users u
     LEFT JOIN reviews r ON r.id_user = u.id_user
     GROUP BY u.id_user, u.username, u.email, u.role, u.created_at
     ORDER BY u.created_at DESC"
)->fetchAll();

$pageTitle     = 'Daftar Pengguna — Admin GameLog';
$bodyClass     = 'gl-admin-body';
$isAdminLayout = true;
$activeAdmin   = 'users';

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
          <h1 class="h5 fw-bold mb-0">Data Pengguna</h1>
          <div class="small text-secondary"><span class="tabular-nums"><?= count($users) ?></span> akun terdaftar.</div>
        </div>
      </div>
    </header>

    <main class="gl-admin-content">
      <?= render_flashes() ?>

      <div class="gl-panel p-0 overflow-hidden">
        <div class="table-responsive">
          <table class="table gl-table table-hover align-middle">
            <thead>
              <tr>
                <th>Pengguna</th>
                <th>Email</th>
                <th>Role</th>
                <th class="text-center">Total Ulasan</th>
                <th class="text-end">Bergabung</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($users as $u): ?>
                <tr>
                  <td>
                    <div class="d-flex align-items-center gap-2">
                      <span class="gl-avatar-sm" aria-hidden="true">
                        <?= e(mb_strtoupper(mb_substr($u['username'], 0, 1, 'UTF-8'), 'UTF-8')) ?>
                      </span>
                      <span class="fw-semibold text-light"><?= e($u['username']) ?></span>
                    </div>
                  </td>
                  <td class="text-secondary small"><?= e($u['email']) ?></td>
                  <td>
                    <?php if ($u['role'] === 'admin'): ?>
                      <span class="gl-chip gl-chip-accent"><i class="bi bi-shield-check"></i>Admin</span>
                    <?php else: ?>
                      <span class="gl-chip">User</span>
                    <?php endif; ?>
                  </td>
                  <td class="text-center tabular-nums text-secondary"><?= (int) $u['total_reviews'] ?></td>
                  <td class="text-end small text-subtle text-nowrap"><?= e(format_date($u['created_at'])) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </main>
  </div>
</div>

<script src="<?= e(base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js')) ?>"></script>
<script src="<?= e(base_url('assets/js/script.js')) ?>"></script>
</body>
</html>
