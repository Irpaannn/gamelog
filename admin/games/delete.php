<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/admin_check.php';

require_post_csrf('admin/games/index.php');

$idGame = (int) ($_POST['id_game'] ?? 0);
$stmt = $pdo->prepare('SELECT id_game, nama_game, cover FROM games WHERE id_game = :id LIMIT 1');
$stmt->execute([':id' => $idGame]);
$game = $stmt->fetch();

if (!$game) {
    set_flash('danger', 'Game tidak ditemukan.');
    redirect('admin/games/index.php');
}

$del = $pdo->prepare('DELETE FROM games WHERE id_game = :id');
$del->execute([':id' => $idGame]);

// Hapus file cover fisik setelah record berhasil dihapus (ON DELETE CASCADE menangani relasi DB)
delete_cover_file($game['cover'] ?? null);

set_flash('success', "Game '{$game['nama_game']}' beserta ulasan dan relasi platformnya berhasil dihapus.");
redirect('admin/games/index.php');
