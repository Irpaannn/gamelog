
<?php
// Koneksi database
$host = 'localhost';
$dbname = 'gamelog_db';
$username = 'root';
$password = ''; // Sesuaikan jika MySQL kamu memakai password

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die("Koneksi database gagal: " . htmlspecialchars($e->getMessage()));
}

$hasil = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();

        // Ambil semua game
        $games = $pdo->query("
            SELECT g.id_game, g.nama_game, gr.nama_genre
            FROM games g
            JOIN genres gr ON g.id_genre = gr.id_genre
        ")->fetchAll();

        // Ambil akun pengguna biasa, bukan admin
        $users = $pdo->query("
            SELECT id_user
            FROM users
            WHERE role = 'user'
        ")->fetchAll();

        if (empty($games) || empty($users)) {
            throw new Exception("Game atau akun pengguna belum tersedia.");
        }

        // Kumpulan komentar dummy
        $templates = [
            "Gameplay %s terasa seru dan cukup menyenangkan untuk dimainkan.",
            "Saya suka konsep %s. Pengalaman bermainnya cukup menarik.",
            "Visual dan desain %s cukup bagus. Detail permainannya juga menarik.",
            "Menurut saya %s punya mekanik permainan yang menyenangkan.",
            "Pengalaman bermain %s cukup memuaskan dan tidak cepat membosankan.",
            "Kontrol permainan %s terasa nyaman dan mudah dipahami.",
            "Salah satu hal menarik dari %s adalah desain dunianya.",
            "Musik dan suasana dalam %s berhasil membuat pengalaman bermain lebih menarik.",
            "Secara keseluruhan %s merupakan game yang layak dicoba.",
            "Saya menikmati fitur dan variasi gameplay yang ditawarkan %s.",
            "%s memiliki konsep yang menarik, meskipun masih ada beberapa bagian yang bisa ditingkatkan.",
            "Untuk genre %s, game ini memberikan pengalaman yang cukup bagus."
        ];

        foreach ($games as $game) {

            // Hitung ulasan published yang sudah ada
            $stmt = $pdo->prepare("
                SELECT COUNT(*)
                FROM reviews
                WHERE id_game = ?
                AND status = 'published'
            ");
            $stmt->execute([$game['id_game']]);
            $jumlahSekarang = (int) $stmt->fetchColumn();

            // Target total ulasan published: 2 sampai 4
            $target = random_int(2, 4);

            if ($jumlahSekarang >= $target) {
                $hasil[] = [
                    'game' => $game['nama_game'],
                    'jumlah' => 0,
                    'status' => 'Sudah mencukupi'
                ];
                continue;
            }

            // Cari pengguna yang belum pernah mengulas game ini
            $stmt = $pdo->prepare("
                SELECT u.id_user
                FROM users u
                WHERE u.role = 'user'
                AND NOT EXISTS (
                    SELECT 1
                    FROM reviews r
                    WHERE r.id_user = u.id_user
                    AND r.id_game = ?
                )
            ");
            $stmt->execute([$game['id_game']]);
            $availableUsers = $stmt->fetchAll();

            shuffle($availableUsers);

            $kebutuhan = $target - $jumlahSekarang;
            $jumlahDibuat = 0;

            foreach ($availableUsers as $user) {
                if ($jumlahDibuat >= $kebutuhan) {
                    break;
                }

                $template = $templates[array_rand($templates)];

                $komentar = sprintf(
                    $template,
                    $game['nama_game']
                );

                $rating = random_int(3, 5);

                $insert = $pdo->prepare("
                    INSERT INTO reviews
                    (id_user, id_game, rating, komentar, status)
                    VALUES (?, ?, ?, ?, 'published')
                ");

                $insert->execute([
                    $user['id_user'],
                    $game['id_game'],
                    $rating,
                    $komentar
                ]);

                $jumlahDibuat++;
            }

            $hasil[] = [
                'game' => $game['nama_game'],
                'jumlah' => $jumlahDibuat,
                'status' => $jumlahDibuat > 0
                    ? 'Berhasil'
                    : 'Tidak ada akun yang tersedia'
            ];
        }

        $pdo->commit();

    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        die("Terjadi kesalahan: " . htmlspecialchars($e->getMessage()));
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Generate Ulasan GameLog</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
            background: #f5f5f5;
        }

        .container {
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        button {
            padding: 12px 20px;
            background: #2563eb;
            color: white;
            border: 0;
            border-radius: 6px;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
    </style>
</head>
<body>
<div class="container">

    <h2>Generate Ulasan Dummy GameLog</h2>

    <p>
        Script ini akan membuat ulasan simulasi untuk game
        yang jumlah ulasan published-nya belum mencapai target.
    </p>

    <form method="POST"
          onsubmit="return confirm('Buat ulasan dummy sekarang?')">
        <button type="submit">Generate Ulasan</button>
    </form>

    <?php if (!empty($hasil)): ?>

        <h3>Hasil Generate</h3>

        <table>
            <tr>
                <th>Nama Game</th>
                <th>Ulasan Baru</th>
                <th>Status</th>
            </tr>

            <?php foreach ($hasil as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['game']) ?></td>
                    <td><?= $item['jumlah'] ?></td>
                    <td><?= htmlspecialchars($item['status']) ?></td>
                </tr>
            <?php endforeach; ?>

        </table>

    <?php endif; ?>

</div>
</body>
</html>
