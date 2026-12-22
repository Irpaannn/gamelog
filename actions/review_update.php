<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth_check.php';

$idReview = (int) ($_POST['id_review'] ?? 0);
$idGame   = (int) ($_POST['id_game'] ?? 0);
$backUrl  = $idGame > 0 ? "pages/detail.php?id={$idGame}#ulasan" : 'pages/my_reviews.php';

require_post_csrf($backUrl);

$rating   = filter_var($_POST['rating'] ?? null, FILTER_VALIDATE_INT);
$komentar = trim((string) ($_POST['komentar'] ?? ''));
$userId   = current_user_id();

// Verifikasi review ada dan benar milik pengguna yang login
$check = $pdo->prepare('SELECT id_review, id_user, id_game FROM reviews WHERE id_review = :id LIMIT 1');
$check->execute([':id' => $idReview]);
$review = $check->fetch();

if (!$review) {
    set_flash('danger', 'Ulasan tidak ditemukan.');
    redirect('pages/my_reviews.php');
}

if ((int) $review['id_user'] !== $userId) {
    http_response_code(403);
    set_flash('danger', 'Akses ditolak. Anda hanya dapat mengubah ulasan milik Anda sendiri.');
    redirect('pages/detail.php?id=' . (int) $review['id_game']);
}

$backUrl = 'pages/detail.php?id=' . (int) $review['id_game'] . '#ulasan';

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

$upd = $pdo->prepare(
    'UPDATE reviews SET rating = :rating, komentar = :komentar WHERE id_review = :id_review AND id_user = :id_user'
);
$upd->execute([
    ':rating'    => $rating,
    ':komentar'  => $komentar,
    ':id_review' => $idReview,
    ':id_user'   => $userId,
]);

clear_old_input();
set_flash('success', 'Ulasan Anda berhasil diperbarui.');
redirect($backUrl);
