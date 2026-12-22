<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/admin_check.php';

require_post_csrf('admin/genres/create.php');

$nama = trim((string) ($_POST['nama_genre'] ?? ''));
$desc = trim((string) ($_POST['deskripsi'] ?? ''));

if ($nama === '' || mb_strlen($nama, 'UTF-8') > 60) {
    set_old_input($_POST);
    set_flash('danger', 'Nama genre wajib diisi (maksimal 60 karakter).');
    redirect('admin/genres/create.php');
}

$chk = $pdo->prepare('SELECT id_genre FROM genres WHERE nama_genre = :nama LIMIT 1');
$chk->execute([':nama' => $nama]);
if ($chk->fetch()) {
    set_old_input($_POST);
    set_flash('danger', "Genre '{$nama}' sudah terdaftar.");
    redirect('admin/genres/create.php');
}

$ins = $pdo->prepare('INSERT INTO genres (nama_genre, deskripsi) VALUES (:nama, :desc)');
$ins->execute([':nama' => $nama, ':desc' => $desc !== '' ? $desc : null]);

clear_old_input();
set_flash('success', "Genre '{$nama}' berhasil ditambahkan.");
redirect('admin/genres/index.php');
