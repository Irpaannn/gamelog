<?php
declare(strict_types=1);

function rawg_request(string $endpoint, array $params = []): array
{
    $localConfig = __DIR__ . '/rawg.local.php';
    if (!is_file($localConfig)) {
        throw new RuntimeException('File config/rawg.local.php belum dibuat.');
    }

    $config = require $localConfig;
    $apiKey = is_array($config) ? trim((string) ($config['api_key'] ?? '')) : '';
    if ($apiKey === '') {
        throw new RuntimeException('API key RAWG belum diisi di config/rawg.local.php.');
    }

    if (!function_exists('curl_init')) {
        throw new RuntimeException('Ekstensi cURL PHP belum aktif.');
    }

    $endpoint = trim($endpoint, '/');
    $query    = http_build_query($params + ['key' => $apiKey]);
    $url      = 'https://api.rawg.io/api/' . $endpoint . '?' . $query;

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT        => 25,
        CURLOPT_USERAGENT      => 'GameLog/1.0',
    ]);

    $body   = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error  = curl_error($ch);
    curl_close($ch);

    if ($body === false) {
        throw new RuntimeException('Gagal menghubungi RAWG: ' . $error);
    }

    $data = json_decode($body, true);
    if ($status !== 200 || !is_array($data)) {
        $detail = is_array($data)
            ? (string) ($data['detail'] ?? $data['error'] ?? 'Respons tidak valid.')
            : 'Respons tidak valid.';
        throw new RuntimeException('RAWG mengembalikan HTTP ' . $status . ': ' . $detail);
    }

    return $data;
}
