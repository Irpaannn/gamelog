# 🎮 GameLog: Katalog dan Ulasan Game

GameLog adalah aplikasi web untuk menjelajahi katalog game, melihat informasi permainan, serta memberikan rating dan ulasan berdasarkan pengalaman pengguna. Proyek ini dikembangkan sebagai proyek akhir mata kuliah **Pemrograman Berbasis Web**, menggunakan PHP Native dan MySQL, serta dijalankan secara lokal melalui XAMPP.

Mencari informasi game dari berbagai sumber terkadang membutuhkan waktu dan membuat pengguna kesulitan menemukan informasi dalam satu tempat. GameLog hadir sebagai platform yang menggabungkan katalog game, informasi genre dan platform, serta ulasan pengguna dalam satu aplikasi.

Melalui GameLog, pengguna dapat **menjelajahi** berbagai game, **mencari** game berdasarkan nama, **melihat** detail permainan, dan **berbagi** pengalaman melalui rating dan ulasan. Admin juga dapat mengelola data game serta memoderasi ulasan melalui halaman dashboard admin.

## Fitur

### Pengguna

- **Registrasi dan Login**: membuat akun dan masuk ke aplikasi.
- **Katalog Game**: melihat daftar game yang tersedia.
- **Pencarian Game**: mencari game berdasarkan nama.
- **Filter Genre**: menjelajahi game berdasarkan genre.
- **Informasi Game**: melihat detail game, deskripsi, genre, platform, dan informasi lainnya.
- **Rating dan Ulasan**: memberikan penilaian serta komentar terhadap game.
- **Daftar Ulasan**: melihat ulasan yang telah dipublikasikan.

### Admin

- **Dashboard**: menampilkan ringkasan informasi dan statistik GameLog.
- **Kelola Game**: menambahkan, melihat, mengubah, dan menghapus data game.
- **Kelola Genre**: mengelola kategori genre game.
- **Kelola Platform**: mengelola platform permainan.
- **Moderasi Ulasan**: melihat, mencari, memfilter, dan mengelola ulasan pengguna.

## Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | PHP Native |
| Database | MySQL |
| Database Connection | PDO |
| Web Server | Apache (XAMPP) |
| Tampilan | HTML, CSS, Bootstrap |
| Interaksi | JavaScript |
| Sumber Data Game | RAWG API |
| Editor | Visual Studio Code |

## Cara Menjalankan (XAMPP)

1. **Persiapan**: pastikan XAMPP dan Visual Studio Code sudah terpasang.
2. **Salin Proyek**: letakkan folder proyek ke dalam direktori `htdocs` XAMPP, misalnya `htdocs/gamelograwg`.
3. **Nyalakan Server**: aktifkan Apache dan MySQL melalui XAMPP Control Panel.
4. **Buat Database**: buka phpMyAdmin melalui `http://localhost/phpmyadmin`.
5. **Impor Database**: buat database bernama `gamelog_db`, lalu pilih menu Import dan masukkan file `database/gamelog_db.sql`.
6. **Konfigurasi Database**: sesuaikan pengaturan koneksi database pada file konfigurasi di folder `config/` dengan pengaturan MySQL lokal.
7. **Konfigurasi RAWG API**: Buat file `config/rawg.local.php` untuk menyimpan API Key RAWG milik sendiri. API Key tidak disertakan dalam repository GitHub demi keamanan.
8. **Jalankan Website**: buka browser dan akses:

   ```text
   http://localhost/gamelograwg/
   ```

   Sesuaikan alamat dengan nama folder proyek yang digunakan.

## Akun Demo

| Username | Email | Password | Role |
|---|---|---|---|
| admin | `admin@gamelog.local` | `Admin123!` | Admin |
| andi | `andi@gamelog.local` | `User123!` | User |
| budi | `budi@gamelog.local` | `User123!` | User |
| citra | `citra@gamelog.local` | `User123!` | User |
| dina | `dina@gamelog.local` | `User123!` | User |

> Akun demo digunakan untuk keperluan pengujian aplikasi secara lokal. Pastikan password sesuai dengan data akun yang tersimpan di database.

## Data Game

GameLog menyediakan katalog game yang dikelompokkan berdasarkan beberapa genre, antara lain:

- Action
- Adventure
- Horror
- Racing
- RPG
- Shooter
- Simulation
- Strategy

Informasi game dapat dikelola melalui dashboard admin. Integrasi RAWG API digunakan untuk membantu memperoleh informasi game secara lebih praktis.

## Database

GameLog menggunakan MySQL sebagai sistem pengelolaan basis data.

Tabel utama yang digunakan:

| Tabel | Fungsi |
|---|---|
| `users` | Menyimpan data akun pengguna dan admin |
| `games` | Menyimpan informasi game |
| `genres` | Menyimpan data genre |
| `platforms` | Menyimpan data platform |
| `game_platforms` | Menghubungkan game dengan platform |
| `reviews` | Menyimpan rating dan ulasan pengguna |

Database menggunakan Primary Key dan Foreign Key untuk menghubungkan data antar-tabel.

File ekspor database:

-[Database GameLog](https://github.com/Irpaannn/gamelog/blob/main/database/gamelog_db.sql)

## Struktur Folder

```text
gamelograwg/
├── admin/              Halaman administrasi
│   ├── games/
│   ├── genres/
│   ├── platforms/
│   └── reviews/
│
├── assets/             File CSS, JavaScript, dan gambar
├── config/             Konfigurasi database dan API
├── includes/           Komponen dan fungsi pendukung
├── pages/              Halaman pengguna
├── database/           File ekspor database
├── docs/               Dokumentasi proyek
│   └── images/         Screenshot aplikasi
├── index.php           Halaman utama
├── login.php           Halaman login
├── register.php        Halaman registrasi
└── README.md           Dokumentasi repository
```

*Struktur folder di atas merupakan gambaran umum. Penyesuaian akan dilakukan mengikuti struktur akhir repository.*

## Keamanan Dasar

- Menggunakan PDO dan prepared statements untuk menjalankan kueri database.
- Memisahkan konfigurasi koneksi database dari halaman aplikasi.
- Menggunakan sistem login untuk membedakan akses pengguna dan admin.
- Menerapkan validasi input pada data yang dikirimkan melalui formulir.
- Mengatur hak akses berdasarkan role pengguna.
- API Key RAWG tidak disertakan dalam repository publik.

## Pengujian

Pengujian dilakukan untuk memastikan fitur-fitur aplikasi berjalan sesuai kebutuhan.

Aspek pengujian meliputi:

- Registrasi dan login.
- Pencarian dan filter game.
- Tampilan detail game.
- Penambahan dan pengelolaan ulasan.
- CRUD data game, genre, dan platform.
- Moderasi ulasan oleh admin.

**Dokumen dan hasil pengujian lengkap:** (Akan dilengkapi).

## Dokumentasi

Bagian ini berisi dokumentasi proses perancangan, pengembangan, dan pengujian aplikasi GameLog.

### 1. Tampilan Aplikasi

Screenshot halaman aplikasi akan ditambahkan di bagian ini.

| Halaman | Dokumentasi |
|---|---|
| Halaman Utama | (Akan dilengkapi) |
| Halaman Katalog Game | (Akan dilengkapi) |
| Halaman Detail Game | (Akan dilengkapi) |
| Halaman Login dan Registrasi | (Akan dilengkapi) |
| Halaman Dashboard Admin | (Akan dilengkapi) |
| Halaman Kelola Game | (Akan dilengkapi) |
| Halaman Moderasi Ulasan | (Akan dilengkapi) |

### 2. Perancangan Database

- **Entity Relationship Diagram (ERD):** (Akan dilengkapi)
- **Struktur Tabel Database:** (Akan dilengkapi)
- **Relasi Antar-Tabel:** (Akan dilengkapi)
- **Normalisasi Database:** (Akan dilengkapi)

### 3. Pengujian Aplikasi

Dokumentasi pengujian menggunakan metode Black-Box Testing.

| No. | Fitur yang Diuji | Hasil |
|---|---|---|
| 1 | Registrasi | (Akan dilengkapi) |
| 2 | Login dan Logout | (Akan dilengkapi) |
| 3 | Pencarian Game | (Akan dilengkapi) |
| 4 | Filter Genre | (Akan dilengkapi) |
| 5 | Rating dan Ulasan | (Akan dilengkapi) |
| 6 | CRUD Game | (Akan dilengkapi) |
| 7 | CRUD Genre dan Platform | (Akan dilengkapi) |
| 8 | Moderasi Ulasan | (Akan dilengkapi) |

### 4. Dokumentasi Tambahan

- **Use Case Diagram:** (Akan dilengkapi)
- **Mockup / Rancangan UI:** (Akan dilengkapi)
- **Struktur Kode Program:** (Akan dilengkapi)
- **Dokumentasi Implementasi SDLC:** (Akan dilengkapi)

## Pengembang

**Irfan** ([@irpaannn](https://github.com/Irpaannn/))

Asisten AI dipakai sebagai alat bantu dalam menulis kode, dokumentasi, dan skrip uji. Ide, keputusan desain, dan pemeriksaan hasil dilakukan oleh pembuat.

---

**GameLog — Explore Games, Share Reviews!** 🎮
