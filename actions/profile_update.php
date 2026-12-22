<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth_check.php';

require_post_csrf('pages/edit_profile.php');

$userId  = current_user_id();
$section = (string) ($_POST['section'] ?? 'profile');

if ($section === 'password') {
    $current = (string) ($_POST['current_password'] ?? '');
    $newPass = (string) ($_POST['new_password'] ?? '');
    $confirm = (string) ($_POST['password_confirmation'] ?? '');

    if ($current === '' || $newPass === '' || $confirm === '') {
        set_flash('danger', 'Semua kolom password wajib diisi.');
        redirect('pages/edit_profile.php');
    }
    if (strlen($newPass) < 6) {
        set_flash('danger', 'Password baru minimal 6 karakter.');
        redirect('pages/edit_profile.php');
    }
    if ($newPass !== $confirm) {
        set_flash('danger', 'Password baru dan konfirmasi password tidak cocok.');
        redirect('pages/edit_profile.php');
    }

    $stmt = $pdo->prepare('SELECT password FROM users WHERE id_user = :id LIMIT 1');
    $stmt->execute([':id' => $userId]);
    $row = $stmt->fetch();

    if (!$row || !password_verify($current, (string) $row['password'])) {
        set_flash('danger', 'Password saat ini tidak sesuai.');
        redirect('pages/edit_profile.php');
    }

    $upd = $pdo->prepare('UPDATE users SET password = :password WHERE id_user = :id');
    $upd->execute([
        ':password' => password_hash($newPass, PASSWORD_DEFAULT),
        ':id'       => $userId,
    ]);

    set_flash('success', 'Password Anda berhasil diperbarui.');
    redirect('pages/profile.php');
}

// Update profil dasar (username & email)
$username = trim((string) ($_POST['username'] ?? ''));
$email    = trim((string) ($_POST['email'] ?? ''));

if ($username === '' || $email === '') {
    set_old_input($_POST);
    set_flash('danger', 'Username dan email wajib diisi.');
    redirect('pages/edit_profile.php');
}
if (!preg_match('/^[a-zA-Z0-9_.-]{3,50}$/', $username)) {
    set_old_input($_POST);
    set_flash('danger', 'Username harus 3–50 karakter (huruf, angka, titik, strip, atau garis bawah).');
    redirect('pages/edit_profile.php');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    set_old_input($_POST);
    set_flash('danger', 'Format email tidak valid.');
    redirect('pages/edit_profile.php');
}

$chk = $pdo->prepare(
    'SELECT username, email FROM users WHERE (username = :username OR email = :email) AND id_user != :id LIMIT 1'
);
$chk->execute([':username' => $username, ':email' => $email, ':id' => $userId]);
$existing = $chk->fetch();

if ($existing) {
    set_old_input($_POST);
    if (strcasecmp((string) $existing['email'], $email) === 0) {
        set_flash('danger', 'Email tersebut sudah digunakan oleh akun lain.');
    } else {
        set_flash('danger', 'Username tersebut sudah digunakan oleh akun lain.');
    }
    redirect('pages/edit_profile.php');
}

$upd = $pdo->prepare('UPDATE users SET username = :username, email = :email WHERE id_user = :id');
$upd->execute([
    ':username' => $username,
    ':email'    => $email,
    ':id'       => $userId,
]);

$_SESSION['username'] = $username;
clear_old_input();
set_flash('success', 'Profil Anda berhasil diperbarui.');
redirect('pages/profile.php');
