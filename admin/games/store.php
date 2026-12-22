<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/admin_check.php';

require_post_csrf('admin/games/create.php');

$namaGame   = trim((string) ($_POST['nama_game'] ?? ''));
$idGenre    = (int) ($_POST['id_genre'] ?? 0);
$developer  = trim((string) ($_POST['developer'] ?? ''));
$tahunRaw   = trim((string) ($_POST['tahun_rilis'] ?? ''));
$deskripsi  = trim((string) ($_POST['deskripsi'] ?? ''));
$platformIds = array_values(array_unique(array_filter(array_map('intval', (array) ($_POST['platforms'] ?? [])), fn ($v) => $v > 0)));

$errors = [];

if ($namaGame === '' || mb_strlen($namaGame, 'UTF-8') > 150) {
    $errors[] = 'Judul game wajib diisi (maksimal 150 karakter).';
}
if ($developer === '' || mb_strlen($developer, 'UTF-8') > 150) {
    $errors[] = 'Nama developer wajib diisi (maksimal 150 karakter).';
}

// Pastikan genre valid
$genreCheck = $pdo->prepare('SELECT id_genre FROM genres WHERE id_genre = :id LIMIT 1');
$genreCheck->execute([':id' => $idGenre]);
if (!$genreCheck->fetch()) {
    $errors[] = 'Genre yang dipilih tidak valid.';
}

// Validasi tahun rilis opsional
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
    redirect('admin/games/create.php');
}

// Proses upload cover jika ada
$upload = handle_cover_upload($_FILES['cover'] ?? []);
if (!$upload['ok']) {
    set_old_input($_POST);
    set_flash('danger', (string) $upload['error']);
    redirect('admin/games/create.php');
}

try {
    $pdo->beginTransaction();

    $ins = $pdo->prepare(
        'INSERT INTO games (id_genre, nama_game, developer, tahun_rilis, deskripsi, cover)
         VALUES (:id_genre, :nama_game, :developer, :tahun_rilis, :deskripsi, :cover)'
    );
    $ins->execute([
        ':id_genre'    => $idGenre,
        ':nama_game'   => $namaGame,
        ':developer'   => $developer,
        ':tahun_rilis' => $tahunRilis,
        ':deskripsi'   => $deskripsi !== '' ? $deskripsi : null,
        ':cover'       => $upload['path'],
    ]);
    $newGameId = (int) $pdo->lastInsertId();

    $gpIns = $pdo->prepare('INSERT INTO game_platforms (id_game, id_platform) VALUES (:gid, :pid)');
    foreach ($platformIds as $pid) {
        $gpIns->execute([':gid' => $newGameId, ':pid' => $pid]);
    }

    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    delete_cover_file($upload['path']);
    error_log('[GameLog Store Game Error] ' . $e->getMessage());
    set_old_input($_POST);
    set_flash('danger', 'Terjadi kesalahan saat menyimpan data game.');
    redirect('admin/games/create.php');
}

clear_old_input();
set_flash('success', "Game '{$namaGame}' berhasil ditambahkan.");
redirect('admin/games/index.php');
