<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';

$pageTitle       = $pageTitle ?? 'GameLog — Katalog, Rating, dan Ulasan Video Game';
$pageDescription = $pageDescription ?? 'Jelajahi katalog video game, baca ulasan komunitas, dan bagikan rating Anda di GameLog.';
$bodyClass       = $bodyClass ?? 'gl-body';
$isAdminLayout   = $isAdminLayout ?? false;
?>
<!doctype html>
<html lang="id" data-bs-theme="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= e($pageDescription) ?>">
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%23e5a93c'/%3E%3Cpath d='M9 12h14a4 4 0 0 1 3.9 3.2l.8 4.4A3.2 3.2 0 0 1 24.6 23a3 3 0 0 1-2.2-1l-1.9-2h-9l-1.9 2a3 3 0 0 1-2.2 1 3.2 3.2 0 0 1-3.1-3.4l.8-4.4A4 4 0 0 1 9 12Z' fill='none' stroke='%2317130a' stroke-width='2' stroke-linejoin='round'/%3E%3Ccircle cx='21' cy='16' r='1.3' fill='%2317130a'/%3E%3Cpath d='M11 14.5v3M9.5 16h3' stroke='%2317130a' stroke-width='1.8' stroke-linecap='round'/%3E%3C/svg%3E">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="<?= e(base_url('assets/vendor/bootstrap/css/bootstrap.min.css')) ?>">
  <link rel="stylesheet" href="<?= e(base_url('assets/vendor/bootstrap-icons/bootstrap-icons.min.css')) ?>">
  <link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
  <?php if ($isAdminLayout): ?>
    <link rel="stylesheet" href="<?= e(base_url('assets/css/admin.css')) ?>">
  <?php endif; ?>
</head>
<body class="<?= e($bodyClass) ?>">
