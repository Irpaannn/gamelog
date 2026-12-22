<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/admin_check.php';

require_post_csrf('admin/platforms/create.php');

$nama = trim((string) ($_POST['nama_platform'] ?? ''));

if ($nama === '' || mb_strlen($nama, 'UTF-8') > 80) {
    set_old_input($_POST);
    set_flash('danger', 'Nama platform wajib diisi (maksimal 80 karakter).');
    redirect('admin/platforms/create.php');
}

$chk = $pdo->prepare('SELECT id_platform FROM platforms WHERE nama_platform = :nama LIMIT 1');
$chk->execute([':nama' => $nama]);
if ($chk->fetch()) {
    set_old_input($_POST);
    set_flash('danger', "Platform '{$nama}' sudah terdaftar.");
    redirect('admin/platforms/create.php');
}

$ins = $pdo->prepare('INSERT INTO platforms (nama_platform) VALUES (:nama)');
$ins->execute([':nama' => $nama]);

clear_old_input();
set_flash('success', "Platform '{$nama}' berhasil ditambahkan.");
redirect('admin/platforms/index.php');
