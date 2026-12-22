<?php
declare(strict_types=1);

/**
 * Konfigurasi koneksi database GameLog menggunakan PDO.
 * Nilai default disesuaikan untuk XAMPP lokal (Apache + MySQL/MariaDB).
 * Variabel lingkungan (opsional) dapat menimpa nilai default bila diperlukan.
 */
$dbHost = getenv('GAMELOG_DB_HOST') ?: 'localhost';
$dbName = getenv('GAMELOG_DB_NAME') ?: 'gamelog_db';
$dbUser = getenv('GAMELOG_DB_USER') ?: 'root';
$dbPass = getenv('GAMELOG_DB_PASS') !== false ? getenv('GAMELOG_DB_PASS') : '';

try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    error_log('[GameLog DB Error] ' . $e->getMessage());
    http_response_code(500);
    exit('Koneksi database gagal. Silakan periksa konfigurasi aplikasi atau pastikan layanan MySQL berjalan.');
}
