<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/admin_check.php';

require_post_csrf('admin/reviews/index.php');

$idReview = (int) ($_POST['id_review'] ?? 0);
$status   = (string) ($_POST['status'] ?? '');

if (!in_array($status, ['published', 'hidden'], true)) {
    set_flash('danger', 'Status moderasi tidak valid.');
    redirect('admin/reviews/index.php');
}

$upd = $pdo->prepare('UPDATE reviews SET status = :status WHERE id_review = :id');
$upd->execute([':status' => $status, ':id' => $idReview]);

if ($upd->rowCount() > 0) {
    $msg = $status === 'hidden'
        ? 'Ulasan berhasil disembunyikan dari halaman publik.'
        : 'Ulasan berhasil diterbitkan kembali.';
    set_flash('success', $msg);
} else {
    set_flash('info', 'Tidak ada perubahan status review.');
}

redirect('admin/reviews/index.php');
