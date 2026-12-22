<?php
declare(strict_types=1);

/**
 * Kumpulan fungsi helper global untuk keamanan, URL, session, CSRF,
 * flash message, format tampilan, dan upload gambar cover GameLog.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/**
 * Menentukan BASE_URL secara dinamis agar aplikasi tetap berjalan baik di
 * http://localhost/gamelog/ (XAMPP) maupun di root built-in PHP server (http://localhost:8000/).
 */
if (!defined('BASE_URL')) {
    $projectRoot = str_replace('\\', '/', realpath(__DIR__ . '/..') ?: '');
    $docRoot     = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '');
    $base        = '';

    if ($docRoot !== '' && str_starts_with($projectRoot, $docRoot)) {
        $base = rtrim(substr($projectRoot, strlen($docRoot)), '/');
    }

    define('BASE_URL', $base);
}

if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', realpath(__DIR__ . '/..') ?: dirname(__DIR__));
}

/**
 * Membuat URL relatif terhadap root aplikasi GameLog.
 */
function base_url(string $path = ''): string
{
    $clean = ltrim($path, '/');
    if ($clean === '') {
        return BASE_URL !== '' ? BASE_URL . '/' : '/';
    }
    return (BASE_URL !== '' ? BASE_URL : '') . '/' . $clean;
}

/**
 * Escape output HTML untuk mencegah XSS.
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect aman ke path internal aplikasi dan hentikan eksekusi.
 */
function redirect(string $path): never
{
    $target = str_starts_with($path, 'http://') || str_starts_with($path, 'https://')
        ? $path
        : base_url($path);
    header('Location: ' . $target);
    exit;
}

/**
 * Menyimpan pesan flash sementara di session.
 */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'][] = [
        'type'    => $type, // success | danger | warning | info
        'message' => $message,
    ];
}

/**
 * Mengambil dan menghapus semua flash message dari session.
 */
function get_flashes(): array
{
    $flashes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return is_array($flashes) ? $flashes : [];
}

/**
 * Menampilkan seluruh alert flash message yang tersimpan.
 */
function render_flashes(): string
{
    $flashes = get_flashes();
    if ($flashes === []) {
        return '';
    }

    $iconMap = [
        'success' => 'bi-check-circle-fill',
        'danger'  => 'bi-exclamation-triangle-fill',
        'warning' => 'bi-exclamation-circle-fill',
        'info'    => 'bi-info-circle-fill',
    ];

    $html = '<div class="gl-flash-stack">';
    foreach ($flashes as $flash) {
        $type = in_array($flash['type'], ['success', 'danger', 'warning', 'info'], true)
            ? $flash['type']
            : 'info';
        $icon = $iconMap[$type];
        $msg  = e($flash['message'] ?? '');
        $html .= '<div class="alert alert-' . $type . ' alert-dismissible fade show gl-alert d-flex align-items-center gap-2" role="alert">';
        $html .= '<i class="bi ' . $icon . '"></i>';
        $html .= '<div class="flex-grow-1">' . $msg . '</div>';
        $html .= '<button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Tutup"></button>';
        $html .= '</div>';
    }
    $html .= '</div>';

    return $html;
}

/**
 * Mengambil atau membuat token CSRF di session.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Mencetak input hidden CSRF untuk form POST.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/**
 * Memverifikasi token CSRF pada request POST.
 */
function verify_csrf(): bool
{
    $sent  = $_POST['csrf_token'] ?? '';
    $saved = $_SESSION['csrf_token'] ?? '';
    return is_string($sent) && $sent !== '' && $saved !== '' && hash_equals($saved, $sent);
}

/**
 * Memastikan request menggunakan metode POST dan token CSRF valid.
 */
function require_post_csrf(string $fallbackUrl = 'index.php'): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        set_flash('warning', 'Metode permintaan tidak valid.');
        redirect($fallbackUrl);
    }
    if (!verify_csrf()) {
        set_flash('danger', 'Sesi formulir tidak valid atau telah kedaluwarsa. Silakan coba lagi.');
        redirect($fallbackUrl);
    }
}

/**
 * Status autentikasi pengguna saat ini.
 */
function is_logged_in(): bool
{
    return isset($_SESSION['id_user'], $_SESSION['username'], $_SESSION['role']);
}

function is_admin(): bool
{
    return is_logged_in() && ($_SESSION['role'] === 'admin');
}

function current_user_id(): ?int
{
    return is_logged_in() ? (int) $_SESSION['id_user'] : null;
}

function current_username(): string
{
    return is_logged_in() ? (string) $_SESSION['username'] : '';
}

/**
 * Mengembalikan URL gambar cover game atau placeholder jika tidak tersedia.
 */
function cover_url(?string $coverPath): string
{
    if ($coverPath !== null && trim($coverPath) !== '') {
        $safeRelative = ltrim(str_replace('\\', '/', $coverPath), '/');
        if (!str_contains($safeRelative, '..') && str_starts_with($safeRelative, 'uploads/covers/')) {
            $full = ROOT_PATH . '/' . $safeRelative;
            if (is_file($full)) {
                return base_url($safeRelative);
            }
        }
    }
    return base_url('assets/images/placeholder-cover.png');
}

/**
 * Format angka rating menjadi 1 desimal atau teks "Belum ada rating".
 */
function format_rating($avgRating, int $count = 0): string
{
    if ($avgRating === null || $count === 0) {
        return 'Belum ada rating';
    }
    return number_format((float) $avgRating, 1, '.', '');
}

/**
 * Merender deretan ikon bintang rating (1–5) berbasis Bootstrap Icons.
 */
function render_stars(float $rating, bool $showEmpty = true): string
{
    $html = '<span class="gl-stars" aria-label="Rating ' . e(number_format($rating, 1)) . ' dari 5">';
    for ($i = 1; $i <= 5; $i++) {
        if ($rating >= $i) {
            $html .= '<i class="bi bi-star-fill"></i>';
        } elseif ($rating >= ($i - 0.5)) {
            $html .= '<i class="bi bi-star-half"></i>';
        } elseif ($showEmpty) {
            $html .= '<i class="bi bi-star gl-star-empty"></i>';
        }
    }
    $html .= '</span>';
    return $html;
}

/**
 * Format tanggal menjadi format Indonesia yang ringkas dan mudah dibaca.
 */
function format_date(?string $datetime): string
{
    if ($datetime === null || $datetime === '') {
        return '-';
    }
    $timestamp = strtotime($datetime);
    if ($timestamp === false) {
        return e($datetime);
    }
    $bulan = [
        1  => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
        5  => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
        9  => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];
    $m = (int) date('n', $timestamp);
    return date('d', $timestamp) . ' ' . ($bulan[$m] ?? date('M', $timestamp)) . ' ' . date('Y', $timestamp);
}

/**
 * Memotong teks panjang dengan rapi tanpa memutus multibyte UTF-8.
 */
function excerpt(string $text, int $limit = 110): string
{
    $clean = trim(preg_replace('/\s+/', ' ', $text) ?? '');
    if (mb_strlen($clean, 'UTF-8') <= $limit) {
        return $clean;
    }
    return rtrim(mb_substr($clean, 0, $limit, 'UTF-8')) . '...';
}

/**
 * Validasi dan unggah file gambar cover ke uploads/covers/.
 * Mengembalikan array ['ok' => bool, 'path' => ?string, 'error' => ?string].
 */
function handle_cover_upload(array $file): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['ok' => true, 'path' => null, 'error' => null];
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'path' => null, 'error' => 'Gagal mengunggah gambar cover (kode error: ' . (int) $file['error'] . ').'];
    }

    $maxBytes = 2 * 1024 * 1024; // 2 MB
    if (($file['size'] ?? 0) <= 0 || $file['size'] > $maxBytes) {
        return ['ok' => false, 'path' => null, 'error' => 'Ukuran gambar cover maksimal 2 MB.'];
    }

    $tmpPath = $file['tmp_name'] ?? '';
    if (!is_string($tmpPath) || !is_uploaded_file($tmpPath)) {
        return ['ok' => false, 'path' => null, 'error' => 'File unggahan tidak valid.'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($tmpPath);
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    if (!isset($allowed[$mime])) {
        return ['ok' => false, 'path' => null, 'error' => 'Format cover harus berupa JPG, PNG, atau WebP.'];
    }

    $imageInfo = @getimagesize($tmpPath);
    if ($imageInfo === false) {
        return ['ok' => false, 'path' => null, 'error' => 'File yang diunggah bukan gambar yang valid.'];
    }

    $ext       = $allowed[$mime];
    $filename  = 'cover-' . bin2hex(random_bytes(12)) . '.' . $ext;
    $uploadDir = ROOT_PATH . '/uploads/covers';

    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
        return ['ok' => false, 'path' => null, 'error' => 'Folder penyimpanan cover tidak dapat dibuat.'];
    }

    $destPath = $uploadDir . '/' . $filename;
    if (!move_uploaded_file($tmpPath, $destPath)) {
        return ['ok' => false, 'path' => null, 'error' => 'Gagal menyimpan file cover ke server.'];
    }

    return [
        'ok'    => true,
        'path'  => 'uploads/covers/' . $filename,
        'error' => null,
    ];
}

/**
 * Menghapus file cover lama secara aman (hanya file di dalam uploads/covers/).
 */
function delete_cover_file(?string $coverPath): void
{
    if ($coverPath === null || trim($coverPath) === '') {
        return;
    }
    $relative = ltrim(str_replace('\\', '/', $coverPath), '/');
    if (!str_starts_with($relative, 'uploads/covers/') || str_contains($relative, '..')) {
        return;
    }
    $uploadDir = realpath(ROOT_PATH . '/uploads/covers');
    $target    = realpath(ROOT_PATH . '/' . $relative);
    if ($uploadDir !== false && $target !== false && str_starts_with($target, $uploadDir . DIRECTORY_SEPARATOR) && is_file($target)) {
        @unlink($target);
    }
}

/**
 * Menjaga parameter query string pagination tetap membawa filter aktif.
 */
function query_url(array $overrides = []): string
{
    $params = $_GET;
    foreach ($overrides as $k => $v) {
        if ($v === null || $v === '') {
            unset($params[$k]);
        } else {
            $params[$k] = $v;
        }
    }
    return $params === [] ? '?' : '?' . http_build_query($params);
}

/**
 * Menyimpan form input lama sementara di session untuk UX validasi.
 */
function set_old_input(array $data): void
{
    unset($data['password'], $data['password_confirmation'], $data['current_password'], $data['new_password'], $data['csrf_token']);
    $_SESSION['old_input'] = $data;
}

function old(string $key, string $default = ''): string
{
    $val = $_SESSION['old_input'][$key] ?? $default;
    return is_scalar($val) ? (string) $val : $default;
}

function clear_old_input(): void
{
    unset($_SESSION['old_input']);
}

/**
 * Mengambil peta platform untuk sekumpulan id_game sekaligus (menghindari N+1 query).
 */
function fetch_platforms_map(PDO $pdo, array $gameIds): array
{
    $ids = array_values(array_unique(array_filter(array_map('intval', $gameIds), fn ($id) => $id > 0)));
    if ($ids === []) {
        return [];
    }
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare(
        "SELECT gp.id_game, p.id_platform, p.nama_platform
         FROM game_platforms gp
         JOIN platforms p ON p.id_platform = gp.id_platform
         WHERE gp.id_game IN ({$placeholders})
         ORDER BY p.nama_platform ASC"
    );
    $stmt->execute($ids);

    $map = [];
    foreach ($stmt->fetchAll() as $row) {
        $map[(int) $row['id_game']][] = $row;
    }
    return $map;
}
