<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/admin_check.php';

require_post_csrf('admin/genres/index.php');

$id = (int) ($_POST['id_genre'] ?? 0);
$stmt = $pdo->prepare('SELECT id_genre, nama_genre FROM genres WHERE id_genre = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$genre = $stmt->fetch();

if (!$genre) {
    set_flash('danger', 'Genre tidak ditemukan.');
    redirect('admin/genres/index.php');
}

// Blokir penghapusan jika masih digunakan oleh game
$useStmt = $pdo->prepare('SELECT COUNT(*) FROM games WHERE id_genre = :id');
$useStmt->execute([':id' => $id]);
$inUse = (int) $useStmt->fetchColumn();

if ($inUse > 0) {
    set_flash('danger', "Genre '{$genre['nama_genre']}' tidak dapat dihapus karena masih digunakan oleh {$inUse} game.");
    redirect('admin/genres/index.php');
}

$del = $pdo->prepare('DELETE FROM genres WHERE id_genre = :id');
$del->execute([':id' => $id]);

set_flash('success', "Genre '{$genre['nama_genre']}' berhasil dihapus.");
redirect('admin/genres/index.php');
