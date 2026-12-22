<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/admin_check.php';

$id = (int) ($_POST['id_genre'] ?? 0);
$backUrl = $id > 0 ? "admin/genres/edit.php?id={$id}" : 'admin/genres/index.php';

require_post_csrf($backUrl);

$nama = trim((string) ($_POST['nama_genre'] ?? ''));
$desc = trim((string) ($_POST['deskripsi'] ?? ''));

if ($nama === '' || mb_strlen($nama, 'UTF-8') > 60) {
    set_old_input($_POST);
    set_flash('danger', 'Nama genre wajib diisi (maksimal 60 karakter).');
    redirect($backUrl);
}

$chk = $pdo->prepare('SELECT id_genre FROM genres WHERE nama_genre = :nama AND id_genre != :id LIMIT 1');
$chk->execute([':nama' => $nama, ':id' => $id]);
if ($chk->fetch()) {
    set_old_input($_POST);
    set_flash('danger', "Genre '{$nama}' sudah digunakan.");
    redirect($backUrl);
}

$upd = $pdo->prepare('UPDATE genres SET nama_genre = :nama, deskripsi = :desc WHERE id_genre = :id');
$upd->execute([':nama' => $nama, ':desc' => $desc !== '' ? $desc : null, ':id' => $id]);

clear_old_input();
set_flash('success', "Genre '{$nama}' berhasil diperbarui.");
redirect('admin/genres/index.php');
