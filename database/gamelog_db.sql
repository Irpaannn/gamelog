-- GameLog Database Schema & Demo Seed Data
-- Database: gamelog_db
-- Compatible with MySQL 8.x / MariaDB 10.4+ (XAMPP)

CREATE DATABASE IF NOT EXISTS `gamelog_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `gamelog_db`;

-- Drop tables in reverse dependency order for clean re-import
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `reviews`;
DROP TABLE IF EXISTS `game_platforms`;
DROP TABLE IF EXISTS `games`;
DROP TABLE IF EXISTS `platforms`;
DROP TABLE IF EXISTS `genres`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------------------------------------
-- 1. Tabel users
-- ---------------------------------------------------------------------------
CREATE TABLE `users` (
  `id_user` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'user') NOT NULL DEFAULT 'user',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `uq_users_username` (`username`),
  UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- 2. Tabel genres
-- ---------------------------------------------------------------------------
CREATE TABLE `genres` (
  `id_genre` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_genre` VARCHAR(60) NOT NULL,
  `deskripsi` TEXT NULL,
  PRIMARY KEY (`id_genre`),
  UNIQUE KEY `uq_genres_nama` (`nama_genre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- 3. Tabel platforms
-- ---------------------------------------------------------------------------
CREATE TABLE `platforms` (
  `id_platform` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_platform` VARCHAR(80) NOT NULL,
  PRIMARY KEY (`id_platform`),
  UNIQUE KEY `uq_platforms_nama` (`nama_platform`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- 4. Tabel games
-- ---------------------------------------------------------------------------
CREATE TABLE `games` (
  `id_game` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_genre` INT UNSIGNED NOT NULL,
  `nama_game` VARCHAR(150) NOT NULL,
  `developer` VARCHAR(150) NOT NULL,
  `tahun_rilis` SMALLINT UNSIGNED NULL,
  `deskripsi` TEXT NULL,
  `cover` VARCHAR(255) NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_game`),
  KEY `idx_games_genre` (`id_genre`),
  KEY `idx_games_tahun` (`tahun_rilis`),
  KEY `idx_games_nama` (`nama_game`),
  CONSTRAINT `fk_games_genre`
    FOREIGN KEY (`id_genre`) REFERENCES `genres` (`id_genre`)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- 5. Tabel penghubung game_platforms (Many-to-Many)
-- ---------------------------------------------------------------------------
CREATE TABLE `game_platforms` (
  `id_game` INT UNSIGNED NOT NULL,
  `id_platform` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`id_game`, `id_platform`),
  KEY `idx_gp_platform` (`id_platform`),
  CONSTRAINT `fk_gp_game`
    FOREIGN KEY (`id_game`) REFERENCES `games` (`id_game`)
    ON UPDATE CASCADE
    ON DELETE CASCADE,
  CONSTRAINT `fk_gp_platform`
    FOREIGN KEY (`id_platform`) REFERENCES `platforms` (`id_platform`)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- 6. Tabel reviews
-- ---------------------------------------------------------------------------
CREATE TABLE `reviews` (
  `id_review` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` INT UNSIGNED NOT NULL,
  `id_game` INT UNSIGNED NOT NULL,
  `rating` TINYINT UNSIGNED NOT NULL,
  `komentar` TEXT NOT NULL,
  `status` ENUM('published', 'hidden') NOT NULL DEFAULT 'published',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_review`),
  UNIQUE KEY `uq_reviews_user_game` (`id_user`, `id_game`),
  KEY `idx_reviews_game` (`id_game`),
  KEY `idx_reviews_user` (`id_user`),
  KEY `idx_reviews_status` (`status`),
  CONSTRAINT `fk_reviews_user`
    FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`)
    ON UPDATE CASCADE
    ON DELETE CASCADE,
  CONSTRAINT `fk_reviews_game`
    FOREIGN KEY (`id_game`) REFERENCES `games` (`id_game`)
    ON UPDATE CASCADE
    ON DELETE CASCADE,
  CONSTRAINT `chk_reviews_rating` CHECK (`rating` BETWEEN 1 AND 5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===========================================================================
-- DATA DEMO (Digunakan untuk pengujian dan presentasi lokal)
-- Catatan akun demo:
--   Admin : admin@gamelog.local  / Admin123!
--   User  : andi@gamelog.local   / User123!
--   User  : budi@gamelog.local   / User123!
--   User  : citra@gamelog.local  / User123!
--   User  : dina@gamelog.local   / User123!
-- ===========================================================================

INSERT INTO `users` (`id_user`, `username`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'admin', 'admin@gamelog.local', '$2y$10$XWflx6UGTCnI1Yve4e/N.e4AfpQhI/psidtX39R2fI/yHQkciIpeW', 'admin', '2026-10-01 08:00:00'),
(2, 'andi_pratama', 'andi@gamelog.local', '$2y$10$bGoBZdgHrWbDZbOLs2xAIedQS1vt3HuLqV0oGg5cc6wSw2TkJTsQC', 'user', '2026-10-05 10:15:00'),
(3, 'budi_santoso', 'budi@gamelog.local', '$2y$10$RMGereQ22GURu8VGua4b4uVYNrRRnX5zmykMhqkxr9sAbb6gyZo.m', 'user', '2026-10-12 14:30:00'),
(4, 'citra_lestari', 'citra@gamelog.local', '$2y$10$NUpvoDW88zwBaxXpfo1dl.VJATIPr3cuyr1CiuQrG0/Gc6JvGWUj2', 'user', '2026-10-20 09:45:00'),
(5, 'dina_kusuma', 'dina@gamelog.local', '$2y$10$Wl80FNujHh/r5beueeld..7XNNgRAMRT1fHADynBg7pPxleBg4FiS', 'user', '2026-11-02 18:20:00');

INSERT INTO `genres` (`id_genre`, `nama_genre`, `deskripsi`) VALUES
(1, 'RPG', 'Permainan peran dengan progresi karakter, alur cerita mendalam, dan eksplorasi dunia.'),
(2, 'Action', 'Permainan cepat yang menekankan refleks, pertarungan taktis, dan ketepatan kontrol.'),
(3, 'Adventure', 'Permainan petualangan yang berfokus pada narasi, penjelajahan, dan pemecahan teka-teki.'),
(4, 'Racing', 'Simulasi dan arkade balapan kendaraan di berbagai lintasan menantang.'),
(5, 'Simulation', 'Permainan yang mensimulasikan aktivitas kehidupan, pembangunan, atau pengelolaan sistem.'),
(6, 'Strategy', 'Permainan taktik dan manajemen sumber daya yang menuntut perencanaan matang.'),
(7, 'Shooter', 'Permainan aksi menembak dari sudut pandang orang pertama maupun orang ketiga.'),
(8, 'Horror', 'Permainan bernuansa menegangkan dengan atmosfer gelap dan elemen bertahan hidup.');

INSERT INTO `platforms` (`id_platform`, `nama_platform`) VALUES
(1, 'PC'),
(2, 'PlayStation 5'),
(3, 'Xbox Series X|S'),
(4, 'Nintendo Switch'),
(5, 'Mobile (iOS/Android)'),
(6, 'Steam Deck');

INSERT INTO `games` (`id_game`, `id_genre`, `nama_game`, `developer`, `tahun_rilis`, `deskripsi`, `cover`, `created_at`) VALUES
(1, 1, 'Aetheris: Crown of Ash', 'Studio Emberfall', 2025,
 'RPG fantasi gelap yang membawa pemain menjelajahi reruntuhan kerajaan kuno di bawah gerhana abadi. Sistem pertarungan presisi dipadukan dengan pilihan narasi bercabang yang memengaruhi nasib setiap wilayah.',
 'uploads/covers/aetheris-crown-of-ash.png', '2026-10-02 09:00:00'),

(2, 2, 'Chronicles of Tala', 'Nusantara Digital', 2026,
 'Game aksi petualangan terinspirasi mitologi kepulauan. Pemain berperan sebagai penjaga pusaka yang menyusuri candi kuno, hutan berkabut, dan kota pelabuhan dengan mekanik pertarungan senjata tradisional yang lincah.',
 'uploads/covers/chronicles-of-tala.png', '2026-11-18 11:20:00'),

(3, 4, 'Neon Drift 2099', 'Velocity Works', 2024,
 'Balapan malam di jalan raya pesisir futuristik dengan cuaca dinamis dan fisika drift responsif. Kustomisasi kendaraan klasik-futuristik Anda dan taklukkan sirkuit bawah tanah di tujuh distrik metropolitan.',
 'uploads/covers/neon-drift-2099.png', '2026-10-08 13:10:00'),

(4, 3, 'Hollow Harbor', 'Saltwind Interactive', 2023,
 'Petualangan misteri bernuansa atmosferik di desa mercusuar pesisir utara. Pecahkan teka-teki mekanik tua, kumpulkan catatan para pelaut, dan ungkap rahasia di balik kabut yang tidak pernah surut.',
 'uploads/covers/hollow-harbor.png', '2026-10-10 15:40:00'),

(5, 7, 'Ironfront Protocol', 'Redline Forge', 2025,
 'Tactical shooter fiksi ilmiah dengan mode kampanye kooperatif dan arena kompetitif 5v5. Setiap operasi menuntut koordinasi tim, manajemen perlengkapan, dan penguasaan struktur arena industri.',
 'uploads/covers/ironfront-protocol.png', '2026-10-15 16:00:00'),

(6, 5, 'Verdant Valley', 'Greenhouse Studio', 2024,
 'Simulasi pertanian dan tata desa pegunungan yang menenangkan. Bangun kincir air, kembangkan ekosistem kebun bertingkat, berdagang di pasar mingguan, dan jalin persahabatan bersama penduduk lembah.',
 'uploads/covers/verdant-valley.png', '2026-10-18 09:30:00'),

(7, 6, 'Starfall Architect', 'Orbital Nine', 2023,
 'Strategi pembangunan koloni orbit di atas planet gurun. Rancang modul energi surya, atur jalur logistik pesawat kargo, dan pertahankan stasiun dari badai radiasi matahari.',
 'uploads/covers/starfall-architect.png', '2026-10-22 10:00:00'),

(8, 8, 'Midnight Bell', 'Pale Lantern', 2022,
 'Horor atmosferik berlatar distrik menara jam era Victoria. Tanpa senjata berat, pemain mengandalkan lentera minyak, pendengaran tajam, dan kecerdikan untuk bertahan hingga lonceng fajar berbunyi.',
 'uploads/covers/midnight-bell.png', '2026-10-25 20:00:00'),

(9, 1, 'Clockwork Bastion', 'Brass & Cog', 2021,
 'RPG steampunk di kota bawah tanah yang digerakkan roda gigi raksasa. Rekrut kru mekanik, modifikasi senjata uap, dan selidiki konspirasi para penguasa menara pusat.',
 'uploads/covers/clockwork-bastion.png', '2026-10-29 11:00:00'),

(10, 2, 'Sunburst Volley', 'Coastline Games', 2025,
 'Permainan olahraga aksi cepat bernuansa turnamen pantai saat matahari terbenam. Menampilkan kontrol responsif, turnamen lintas pulau, dan mode multipemain lokal hingga empat pemain.',
 'uploads/covers/sunburst-volley.png', '2026-11-04 14:15:00'),

(11, 3, 'Echoes of Glass', 'Atelier Utara', 2026,
 'Petualangan naratif sunyi tentang seorang pengrajin kaca yang memulihkan kenangan sebuah kota terapung. Belum banyak diulas karena baru dirilis sebagai pratinjau terbatas.',
 NULL, '2026-12-01 10:00:00'),

(12, 6, 'Harborline Express', 'Railcraft Works', 2026,
 'Simulasi strategi jaringan kereta kargo antarpelabuhan dengan fokus efisiensi rute dan penjadwalan dinamis.',
 NULL, '2026-12-05 16:45:00');

INSERT INTO `game_platforms` (`id_game`, `id_platform`) VALUES
-- Aetheris
(1, 1), (1, 2), (1, 3),
-- Chronicles of Tala
(2, 1), (2, 2), (2, 6),
-- Neon Drift 2099
(3, 1), (3, 2), (3, 3), (3, 6),
-- Hollow Harbor
(4, 1), (4, 4), (4, 6),
-- Ironfront Protocol
(5, 1), (5, 2), (5, 3),
-- Verdant Valley
(6, 1), (6, 4), (6, 5), (6, 6),
-- Starfall Architect
(7, 1), (7, 6),
-- Midnight Bell
(8, 1), (8, 2), (8, 4),
-- Clockwork Bastion
(9, 1), (9, 2), (9, 3), (9, 4),
-- Sunburst Volley
(10, 1), (10, 2), (10, 4), (10, 5),
-- Echoes of Glass
(11, 1), (11, 4),
-- Harborline Express
(12, 1), (12, 6);

-- Demo Reviews (18 published + 1 hidden untuk demo moderasi)
-- Game 11 dan 12 sengaja belum memiliki review untuk menguji tampilan "Belum ada rating"
INSERT INTO `reviews` (`id_user`, `id_game`, `rating`, `komentar`, `status`, `created_at`) VALUES
(2, 1, 5, 'Atmosfer fantasi gelapnya luar biasa. Pertarungan bos terasa adil namun menantang, dan desain dunianya membuat saya betah eksplorasi selama puluhan jam.', 'published', '2026-10-06 19:20:00'),
(3, 1, 5, 'Cerita bercabangnya benar-benar terasa berdampak. Musik orkestra dan pencahayaan di area reruntuhan gerhana sangat berkesan.', 'published', '2026-10-14 21:05:00'),
(4, 1, 4, 'Dunia dan sistem kombatnya solid, meski beberapa misi sampingan terasa sedikit berulang di paruh akhir permainan.', 'published', '2026-10-21 15:40:00'),

(2, 2, 5, 'Bangga melihat game bernuansa Nusantara digarap dengan detail arsitektur candi dan koreografi pertarungan sehalus ini.', 'published', '2026-11-20 18:10:00'),
(4, 2, 5, 'Transisi antara eksplorasi teka-teki dan pertarungan sangat mengalir. Performa di Steam Deck juga stabil di 60 fps.', 'published', '2026-11-22 12:30:00'),
(5, 2, 4, 'Visual dan audio tradisionalnya memikat. Semoga ada pembaruan konten untuk menambah variasi bos di mode lanjutan.', 'published', '2026-11-25 20:45:00'),

(3, 3, 4, 'Sensasi drift di aspal basah sangat memuaskan dan soundtrack elektroniknya cocok sekali dimainkan malam hari.', 'published', '2026-10-15 22:15:00'),
(5, 3, 4, 'Kustomisasi mobil cukup dalam, namun pilihan lintasan di awal permainan masih terasa terbatas sebelum membuka distrik akhir.', 'published', '2026-11-04 16:50:00'),
(2, 3, 3, 'Grafis dan refleksi cahayanya bagus, tetapi tingkat kesulitan AI pada balapan hujan terasa kurang seimbang.', 'published', '2026-11-06 09:15:00'),

(4, 4, 5, 'Mystery game terbaik yang saya mainkan tahun ini. Suara ombak dan kabut pesisir menciptakan suasana tenang sekaligus misterius.', 'published', '2026-10-23 19:55:00'),
(5, 4, 4, 'Teka-teki mekaniknya cerdas dan logis tanpa harus menebak-nebak. Durasi tamatnya pas sekitar 8 jam.', 'published', '2026-11-08 14:10:00'),

(3, 5, 4, 'Gunplay terasa tajam dan peta industri memberi banyak ruang untuk strategi rotasi tim.', 'published', '2026-10-19 20:30:00'),
(2, 5, 3, 'Kampanye ko-op menyenangkan bersama teman, tetapi server matchmaking kadang membutuhkan waktu agak lama.', 'published', '2026-10-28 21:00:00'),

(4, 6, 5, 'Sangat cocok untuk bersantai sepulang kuliah. Membangun kincir air dan melihat desa berkembang terasa menghangatkan.', 'published', '2026-10-26 17:20:00'),
(5, 6, 5, 'Detail musim dan interaksi warga lembah sangat hidup. Kontrol di Nintendo Switch maupun PC sama-sama nyaman.', 'published', '2026-11-10 11:05:00'),
(3, 6, 4, 'Alur progresi awal terasa cepat dan ramah pemula. Tantangan ekonomi di tahun kedua bisa sedikit lebih kompleks.', 'published', '2026-11-12 16:40:00'),

(2, 7, 4, 'Manajemen rantai pasok stasiun orbit sangat adiktif bagi penggemar strategi berat. Antarmuka bersih dan informatif.', 'published', '2026-10-30 23:10:00'),
(3, 8, 4, 'Pencahayaan lentera dan desain suara membuat suasana benar-benar menegangkan tanpa mengandalkan jumpscare murah.', 'published', '2026-11-01 23:45:00'),
(5, 9, 4, 'Konsep kota uap bawah tanahnya unik dan karakter kru memiliki dialog yang menghibur.', 'published', '2026-11-14 13:25:00'),
(4, 10, 4, 'Mode multipemain lokal sangat seru saat kumpul bersama teman. Mekanik smash mudah dipelajari tetapi menantang dikuasai.', 'published', '2026-11-16 15:10:00'),

-- Contoh review tersembunyi (hidden) untuk demonstrasi fitur moderasi admin
(5, 5, 1, 'Ini contoh ulasan demo yang disembunyikan oleh admin karena tidak berisi pembahasan mengenai permainan.', 'hidden', '2026-11-17 08:00:00');
