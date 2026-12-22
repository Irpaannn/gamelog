<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/admin_check.php';
require_once __DIR__ . '/../../config/rawg.php';

require_post_csrf('admin/games/rawg.php');

$rawgId      = filter_var($_POST['rawg_id'] ?? null, FILTER_VALIDATE_INT);
$idGenre     = filter_var($_POST['id_genre'] ?? null, FILTER_VALIDATE_INT);
$rawPlatforms = array_map('intval', (array) ($_POST['platforms'] ?? []));
$platformIds = array_values(array_unique(array_filter($rawPlatforms, static fn (int $id): bool => $id > 0)));

if (!$rawgId || !$idGenre || $platformIds === []) {
    set_flash('warning', 'Pilih genre dan minimal satu platform.');
    redirect('admin/games/rawg.php');
}

$genreCheck = $pdo->prepare('SELECT id_genre FROM genres WHERE id_genre = :id LIMIT 1');
$genreCheck->execute([':id' => $idGenre]);
if (!$genreCheck->fetchColumn()) {
    set_flash('danger', 'Genre yang dipilih tidak valid.');
    redirect('admin/games/rawg.php');
}

$placeholders  = implode(',', array_fill(0, count($platformIds), '?'));
$platformCheck = $pdo->prepare("SELECT id_platform FROM platforms WHERE id_platform IN ({$placeholders})");
$platformCheck->execute($platformIds);
$validPlatformIds = array_map('intval', $platformCheck->fetchAll(PDO::FETCH_COLUMN));

if (count($validPlatformIds) !== count($platformIds)) {
    set_flash('danger', 'Platform yang dipilih tidak valid.');
    redirect('admin/games/rawg.php');
}

function download_rawg_cover(string $imageUrl): ?string
{
    $parts = $imageUrl !== '' ? parse_url($imageUrl) : false;
    $scheme = is_array($parts) ? strtolower((string) ($parts['scheme'] ?? '')) : '';
    $host   = is_array($parts) ? strtolower((string) ($parts['host'] ?? '')) : '';

    if ($scheme !== 'https' || $host !== 'media.rawg.io' || !function_exists('curl_init')) {
        return null;
    }

    $ch = curl_init($imageUrl);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_CONNECTTIMEOUT => 8,
        CURLOPT_TIMEOUT        => 20,
    ]);

    $imageData   = curl_exec($ch);
    $imageStatus = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($imageStatus !== 200 || !is_string($imageData) || $imageData === '' || strlen($imageData) > 5 * 1024 * 1024) {
        return null;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = (string) $finfo->buffer($imageData);
    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    if (!isset($extensions[$mime]) || @getimagesizefromstring($imageData) === false) {
        return null;
    }

    $directory = ROOT_PATH . '/uploads/covers';
    if (!is_dir($directory) || !is_writable($directory)) {
        return null;
    }

    $filename = 'cover-' . bin2hex(random_bytes(12)) . '.' . $extensions[$mime];
    if (file_put_contents($directory . '/' . $filename, $imageData) === false) {
        return null;
    }

    return 'uploads/covers/' . $filename;
}

$coverPath = null;

try {
    $detail = rawg_request('games/' . (int) $rawgId);
    $name   = trim((string) ($detail['name'] ?? ''));

    if ($name === '' || mb_strlen($name, 'UTF-8') > 150) {
        throw new RuntimeException('Judul game dari RAWG kosong atau terlalu panjang.');
    }

    $dupe = $pdo->prepare('SELECT id_game FROM games WHERE LOWER(nama_game) = LOWER(:name) LIMIT 1');
    $dupe->execute([':name' => $name]);
    if ($dupe->fetchColumn()) {
        throw new RuntimeException('Game dengan judul tersebut sudah ada di katalog.');
    }

    $developers = $detail['developers'] ?? [];
    $developer  = trim((string) ($developers[0]['name'] ?? ''));
    if ($developer === '') {
        $developer = 'Unknown developer';
    }
    $developer = mb_substr($developer, 0, 150, 'UTF-8');

    $released = (string) ($detail['released'] ?? '');
    $year     = preg_match('/^(19|20|21)\d{2}/', $released) ? (int) substr($released, 0, 4) : null;
    if ($year !== null && ($year < 1970 || $year > (int) date('Y') + 5)) {
        $year = null;
    }

    $description = trim(strip_tags((string) ($detail['description_raw'] ?? $detail['description'] ?? '')));
    $description = $description !== '' ? mb_substr($description, 0, 12000, 'UTF-8') : null;

    $coverPath = download_rawg_cover((string) ($detail['background_image'] ?? ''));

    $pdo->beginTransaction();

    $insert = $pdo->prepare(
        'INSERT INTO games (id_genre, nama_game, developer, tahun_rilis, deskripsi, cover)
         VALUES (:genre, :name, :developer, :year, :description, :cover)'
    );
    $insert->execute([
        ':genre'       => $idGenre,
        ':name'        => $name,
        ':developer'   => $developer,
        ':year'        => $year,
        ':description' => $description,
        ':cover'       => $coverPath,
    ]);

    $gameId = (int) $pdo->lastInsertId();
    $link   = $pdo->prepare('INSERT INTO game_platforms (id_game, id_platform) VALUES (:game, :platform)');
    foreach ($validPlatformIds as $platformId) {
        $link->execute([
            ':game'     => $gameId,
            ':platform' => $platformId,
        ]);
    }

    $pdo->commit();

    $message = "Game '{$name}' berhasil diimpor dari RAWG.";
    if ($coverPath === null) {
        $message .= ' Cover belum terunduh, silakan unggah manual di halaman edit.';
    }
    set_flash('success', $message);
    redirect('admin/games/index.php');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    delete_cover_file($coverPath);
    error_log('[GameLog RAWG Import] ' . $e->getMessage());
    set_flash('danger', 'Impor gagal: ' . $e->getMessage());
    redirect('admin/games/rawg.php');
}
