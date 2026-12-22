<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth_check.php';

$idGame = (int) ($_POST['id_game'] ?? 0);
$backUrl = $idGame > 0 ? "pages/detail.php?id={$idGame}#ulasan" : 'pages/games.php';

require_post_csrf($backUrl);

$rating   = filter_var($_POST['rating'] ?? null, FILTER_VALIDATE_INT);
$komentar = trim((string) ($_POST['komentar'] ?? ''));
$userId   = current_user_id();

// Pastikan game ada di database
$gameStmt = $pdo->prepare('SELECT id_game FROM games WHERE id_game = :id LIMIT 1');
$gameStmt->execute([':id' => $idGame]);
if (!$gameStmt->fetch()) {
    set_flash('danger', 'Game tidak ditemukan.');
    redirect('pages/games.php');
}

if ($rating === false || $rating < 1 || $rating > 5) {
    set_old_input($_POST);
    set_flash('danger', 'Rating harus berupa angka bulat antara 1 sampai 5.');
    redirect($backUrl);
}

$length = mb_strlen($komentar, 'UTF-8');
if ($length < 10 || $length > 2000) {
    set_old_input($_POST);
    set_flash('danger', 'Isi ulasan wajib antara 10 hingga 2.000 karakter.');
    redirect($backUrl);
}

// Cek aturan 1 review per pengguna per game
$existsStmt = $pdo->prepare('SELECT id_review FROM reviews WHERE id_user = :uid AND id_game = :gid LIMIT 1');
$existsStmt->execute([':uid' => $userId, ':gid' => $idGame]);
if ($existsStmt->fetch()) {
    set_flash('warning', 'Anda sudah menulis ulasan untuk game ini. Silakan perbarui ulasan yang sudah ada.');
    redirect($backUrl);
}

$stmt = $pdo->prepare(
    "INSERT INTO reviews (id_user, id_game, rating, komentar, status)
     VALUES (:id_user, :id_game, :rating, :komentar, 'published')"
);
$stmt->execute([
    ':id_user'  => $userId,
    ':id_game'  => $idGame,
    ':rating'   => $rating,
    ':komentar' => $komentar,
]);

clear_old_input();
set_flash('success', 'Terima kasih! Ulasan dan rating Anda berhasil dikirim.');
redirect($backUrl);
