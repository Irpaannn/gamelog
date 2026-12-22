<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';

if (!is_logged_in()) {
    set_flash('warning', 'Silakan login sebagai admin untuk mengakses dashboard.');
    redirect('auth/login.php');
}

if (!is_admin()) {
    http_response_code(403);
    set_flash('danger', 'Akses ditolak. Halaman ini hanya dapat diakses oleh admin.');
    redirect('index.php');
}
