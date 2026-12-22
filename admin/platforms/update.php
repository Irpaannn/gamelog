<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/admin_check.php';

$id = (int) ($_POST['id_platform'] ?? 0);
$backUrl = $id > 0 ? "admin/platforms/edit.php?id={$id}" : 'admin/platforms/index.php';

require_post_csrf($backUrl);

$nama = trim((string) ($_POST['nama_platform'] ?? ''));

if ($nama === '' || mb_strlen($nama, 'UTF-8') > 80) {
    set_old_input($_POST);
    set_flash('danger', 'Nama platform wajib diisi (maksimal 80 karakter).');
    redirect($backUrl);
}

$chk = $pdo->prepare('SELECT id_platform FROM platforms WHERE nama_platform = :nama AND id_platform != :id LIMIT 1');
$chk->execute([':nama' => $nama, ':id' => $id]);
if ($chk->fetch()) {
    set_old_input($_POST);
    set_flash('danger', "Platform '{$nama}' sudah digunakan.");
    redirect($backUrl);
}

$upd = $pdo->prepare('UPDATE platforms SET nama_platform = :nama WHERE id_platform = :id');
$upd->execute([':nama' => $nama, ':id' => $id]);

clear_old_input();
set_flash('success', "Platform '{$nama}' berhasil diperbarui.");
redirect('admin/platforms/index.php');
