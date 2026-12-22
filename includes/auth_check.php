<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';

if (!is_logged_in()) {
    set_flash('warning', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
    $next = $_SERVER['REQUEST_URI'] ?? '';
    if ($next !== '' && str_starts_with($next, '/') && !str_starts_with($next, '//')) {
        if (BASE_URL !== '' && str_starts_with($next, BASE_URL . '/')) {
            $next = substr($next, strlen(BASE_URL));
        }
        $_SESSION['intended_url'] = ltrim($next, '/');
    }
    redirect('auth/login.php');
}
