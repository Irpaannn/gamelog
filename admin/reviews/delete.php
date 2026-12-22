<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/admin_check.php';

require_post_csrf('admin/reviews/index.php');

$idReview = (int) ($_POST['id_review'] ?? 0);

$del = $pdo->prepare('DELETE FROM reviews WHERE id_review = :id');
$del->execute([':id' => $idReview]);

if ($del->rowCount() > 0) {
    set_flash('success', 'Ulasan berhasil dihapus.');
} else {
    set_flash('warning', 'Ulasan tidak ditemukan.');
}

redirect('admin/reviews/index.php');
