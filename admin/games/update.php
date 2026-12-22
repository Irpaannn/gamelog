<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/admin_check.php';

$idGame  = (int) ($_POST['id_game'] ?? 0);
$backUrl = $idGame > 0 ? "admin/games/edit.php?id={$idGame}" : 'admin/games/index.php';

require_post_csrf($backUrl);

$curStmt = $pdo->prepare('SELECT * FROM games WHERE id_game = :id LIMIT 1');
$curStmt->execute([':id' => $idGame]);
$currentGame = $curStmt->fetch();
if (!$currentGame) {
    set_flash('danger', 'Game tidak ditemukan.');
    redirect('admin/games/index.php');
}

$namaGame    = trim((string) ($_POST['nama_game'] ?? ''));
$idGenre     = (int) ($_POST['id_genre'] ?? 0);
$developer   = trim((string) ($_POST['developer'] ?? ''));
$tahunRaw    = trim((string) ($_POST['tahun_rilis'] ?? ''));
$deskripsi   = trim((string) ($_POST['deskripsi'] ?? ''));
$removeCover = ($_POST['remove_cover'] ?? '') === '1';
$platformIds = array_values(array_unique(array_filter(array_map('intval', (array) ($_POST['platforms'] ?? [])), fn ($v) => $v > 0)));

$errors = [];

if ($namaGame === '' || mb_strlen($namaGame, 'UTF-8') > 150) {
    $errors[] = 'Judul game wajib diisi (maksimal 150 karakter).';
}
if ($developer === '' || mb_strlen($developer, 'UTF-8') > 150) {
    $errors[] = 'Nama developer wajib diisi (maksimal 150 karakter).';
}

$genreCheck = $pdo->prepare('SELECT id_genre FROM genres WHERE id_genre = :id LIMIT 1');
$genreCheck->execute([':id' => $idGenre]);
if (!$genreCheck->fetch()) {
    $errors[] = 'Genre yang dipilih tidak valid.';
}

$tahunRilis = null;
if ($tahunRaw !== '') {
    $tahunVal = filter_var($tahunRaw, FILTER_VALIDATE_INT);
    $maxYear  = (int) date('Y') + 5;
    if ($tahunVal === false || $tahunVal < 1970 || $tahunVal > $maxYear) {
        $errors[] = "Tahun rilis harus berupa angka antara 1970 dan {$maxYear}.";
    } else {
        $tahunRilis = $tahunVal;
    }
}

if ($platformIds === []) {
    $errors[] = 'Pilih minimal satu platform untuk game ini.';
} else {
    $ph = implode(',', array_fill(0, count($platformIds), '?'));
    $platCheck = $pdo->prepare("SELECT id_platform FROM platforms WHERE id_platform IN ({$ph})");
    $platCheck->execute($platformIds);
    $validPlatIds = array_map('intval', $platCheck->fetchAll(PDO::FETCH_COLUMN));
    if (count($validPlatIds) !== count($platformIds)) {
        $errors[] = 'Sebagian platform yang dipilih tidak valid.';
    }
}

if ($errors !== []) {
    set_old_input($_POST);
    set_flash('danger', implode(' ', $errors));
    redirect($backUrl);
}

$upload = handle_cover_upload($_FILES['cover'] ?? []);
if (!$upload['ok']) {
    set_old_input($_POST);
    set_flash('danger', (string) $upload['error']);
    redirect($backUrl);
}

$oldCoverPath = $currentGame['cover'] ?? null;
$newCoverPath = $oldCoverPath;

if ($upload['path'] !== null) {
    $newCoverPath = $upload['path'];
} elseif ($removeCover) {
    $newCoverPath = null;
}

try {
    $pdo->beginTransaction();

    $upd = $pdo->prepare(
        'UPDATE games
         SET id_genre = :id_genre, nama_game = :nama_game, developer = :developer,
             tahun_rilis = :tahun_rilis, deskripsi = :deskripsi, cover = :cover
         WHERE id_game = :id_game'
    );
    $upd->execute([
        ':id_genre'    => $idGenre,
        ':nama_game'   => $namaGame,
        ':developer'   => $developer,
        ':tahun_rilis' => $tahunRilis,
        ':deskripsi'   => $deskripsi !== '' ? $deskripsi : null,
        ':cover'       => $newCoverPath,
        ':id_game'     => $idGame,
    ]);

    $pdo->prepare('DELETE FROM game_platforms WHERE id_game = :gid')->execute([':gid' => $idGame]);
    $gpIns = $pdo->prepare('INSERT INTO game_platforms (id_game, id_platform) VALUES (:gid, :pid)');
    foreach ($platformIds as $pid) {
        $gpIns->execute([':gid' => $idGame, ':pid' => $pid]);
    }

    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    if ($upload['path'] !== null) {
        delete_cover_file($upload['path']);
    }
    error_log('[GameLog Update Game Error] ' . $e->getMessage());
    set_old_input($_POST);
    set_flash('danger', 'Terjadi kesalahan saat memperbarui data game.');
    redirect($backUrl);
}

// Hapus file cover lama jika sudah diganti atau diminta dihapus
if ($oldCoverPath !== $newCoverPath && $oldCoverPath !== null) {
    delete_cover_file($oldCoverPath);
}

clear_old_input();
set_flash('success', "Game '{$namaGame}' berhasil diperbarui.");
redirect('admin/games/index.php');
