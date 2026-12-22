<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/admin_check.php';

require_post_csrf('admin/platforms/index.php');

$id = (int) ($_POST['id_platform'] ?? 0);
$stmt = $pdo->prepare('SELECT id_platform, nama_platform FROM platforms WHERE id_platform = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$platform = $stmt->fetch();

if (!$platform) {
    set_flash('danger', 'Platform tidak ditemukan.');
    redirect('admin/platforms/index.php');
}

$useStmt = $pdo->prepare('SELECT COUNT(*) FROM game_platforms WHERE id_platform = :id');
$useStmt->execute([':id' => $id]);
$inUse = (int) $useStmt->fetchColumn();

if ($inUse > 0) {
    set_flash('danger', "Platform '{$platform['nama_platform']}' tidak dapat dihapus karena masih digunakan oleh {$inUse} game.");
    redirect('admin/platforms/index.php');
}

$del = $pdo->prepare('DELETE FROM platforms WHERE id_platform = :id');
$del->execute([':id' => $id]);

set_flash('success', "Platform '{$platform['nama_platform']}' berhasil dihapus.");
redirect('admin/platforms/index.php');
