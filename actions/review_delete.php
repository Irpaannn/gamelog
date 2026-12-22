<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth_check.php';

$idReview = (int) ($_POST['id_review'] ?? 0);
$returnTo = (string) ($_POST['return_to'] ?? 'detail');

require_post_csrf('pages/my_reviews.php');

$userId = current_user_id();

$check = $pdo->prepare('SELECT id_review, id_user, id_game FROM reviews WHERE id_review = :id LIMIT 1');
$check->execute([':id' => $idReview]);
$review = $check->fetch();

if (!$review) {
    set_flash('danger', 'Ulasan tidak ditemukan.');
    redirect('pages/my_reviews.php');
}

if ((int) $review['id_user'] !== $userId) {
    http_response_code(403);
    set_flash('danger', 'Akses ditolak. Anda hanya dapat menghapus ulasan milik Anda sendiri.');
    redirect('pages/my_reviews.php');
}

$del = $pdo->prepare('DELETE FROM reviews WHERE id_review = :id AND id_user = :uid');
$del->execute([':id' => $idReview, ':uid' => $userId]);

set_flash('success', 'Ulasan berhasil dihapus.');
if ($returnTo === 'my_reviews') {
    redirect('pages/my_reviews.php');
}
redirect('pages/detail.php?id=' . (int) $review['id_game'] . '#ulasan');
