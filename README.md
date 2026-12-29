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
| Database | MariaDB |
| Database Connection | PDO |
| Web Server | Apache (XAMPP) |
| Tampilan | HTML, CSS, Bootstrap |
| Interaksi | JavaScript |
| Sumber Data Game | RAWG API |
| Editor | Visual Studio Code |

## Cara Menjalankan (XAMPP)

1. **Persiapan**: pastikan XAMPP dan Visual Studio Code sudah terpasang.
2. **Salin Proyek**: letakkan folder proyek ke dalam direktori `htdocs` XAMPP, misalnya `htdocs/gamelog`.
3. **Nyalakan Server**: aktifkan Apache dan MySQL melalui XAMPP Control Panel.
4. **Buat Database**: buka phpMyAdmin melalui `http://localhost/phpmyadmin`.
5. **Impor Database**: buat database bernama `gamelog_db`, lalu pilih menu Import dan masukkan file `database/gamelog_db.sql`.
6. **Konfigurasi Database**: sesuaikan pengaturan koneksi database pada file konfigurasi di folder `config/` dengan konfigurasi MariaDB lokal, meliputi host, username, password, dan nama database.
7. **Konfigurasi RAWG API**: Buat file `config/rawg.local.php` untuk menyimpan API Key RAWG milik sendiri.
8. **Jalankan Website**: buka browser dan akses:

   ```text
   http://localhost/gamelog/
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

> Akun demo digunakan untuk keperluan pengujian aplikasi secara lokal.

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

File ekspor database: [Database GameLog](database/gamelog_db.sql)

## Struktur Folder

```text
gamelog/
│
├── actions/                     # Pemroses aksi (tambah, edit, hapus, rating, review)
├── admin/                       # Halaman dan fitur panel administrator
├── assets/                      # Aset statis (CSS, JavaScript, gambar)
├── auth/                        # Proses autentikasi (login, registrasi, logout)
├── config/                      # Konfigurasi database dan helper
├── database/                    # Skrip SQL database dan data awal
├── docs/                        # Dokumentasi proyek (screenshot, laporan, tabel, dll)
├── includes/                    # Komponen template bersama (header, navbar, footer)
├── pages/                       # Halaman pengguna (katalog, detail game, profil)
├── uploads/                     # File gambar hasil unggahan
│
├── .gitignore                   # Konfigurasi file yang diabaikan Git
├── index.php                    # Halaman utama aplikasi
└── README.md                    # Panduan dan dokumentasi proyek
```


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

**Dokumen dan hasil pengujian lengkap:** [Laporan Dokumentasi](docs/laporan/laporan_dokumentasi.pdf)

## Dokumentasi

Bagian ini berisi dokumentasi proses perancangan, pengembangan, dan pengujian aplikasi GameLog.

### 1. Tampilan Aplikasi

| No. | Fitur yang Diuji | Hasil |
|---|---|---|
| 1 | Registrasi | [Registrasi Aplikasi](docs/tampilan_aplikasi/registrasi_aplikasi.png) |
| 2 | Login | [Login](docs/tampilan_aplikasi/login_aplikasi.png) |
| 3 | Halaman Utama | [Halaman Utama](docs/tampilan_aplikasi/halaman_utama.png) |
| 4 | Katalog dan Pencarian Game | [Katalog Game](docs/tampilan_aplikasi/katalog_game.png) |
| 5 | Detail Game dan Ulasan | [Halaman Game](docs/tampilan_aplikasi/halaman_game.png) , [Ulasan](docs/tampilan_aplikasi/ulasan_game.png) |
| 6 | Profil dan Pengaturan Akun | [Profil](docs/tampilan_aplikasi/profil_pengguna.png) , [Pengaturan](docs/tampilan_aplikasi/pengaturan_akun.png) |
| 7 | Riwayat Ulasan | [Riwayat.png](docs/tampilan_aplikasi/riwayat_ulasan.png) |
| 8 | Dashboard Admin | [Dashboard Admin](docs/tampilan_aplikasi/dashboard_admin.png) |
| 9 | Kelola Game | [Kelola Game](docs/tampilan_aplikasi/kelola_game.png) |
| 10 | Kelola Genre | [Kelola Genre](docs/tampilan_aplikasi/kelola_genre.png) |
| 11 | Kelola Platform | [Kelola Platform.png](docs/tampilan_aplikasi/kelola_platform.png) |
| 12 | Data Pengguna | [Data Pengguna](docs/tampilan_aplikasi/data_pengguna.png) |
| 13 | Moderasi Ulasan | [Moderasi Ulasan](docs/tampilan_aplikasi/moderasi_review.png) |
| 14 | Integrasi RAWG API | [RAWG API](docs/tampilan_aplikasi/RAWG_API.png) |

### 2. Perancangan Database

- **Entity Relationship Diagram (ERD):**


  ERD menggambarkan hubungan antarentitas dalam database GameLog, meliputi:

  - users

  - games

  - genres

  - platforms

  - game_platforms
 
  - Reviews
 

- **Struktur Tabel Database:**

  Database GameLog terdiri dari enam tabel utama:

  | No. | Nama Tabel | Fungsi |
  |---|---|---|
  | 1 | `users` | Menyimpan data akun pengguna dan admin. |
  | 2 | `genres` | Menyimpan data genre game. |
  | 3 | `platforms` | Menyimpan data platform game. |
  | 4 | `games` | Menyimpan informasi utama game. |
  | 5 | `game_platforms` | Menghubungkan data game dengan platform. |
  | 6 | `reviews` | Menyimpan rating dan ulasan pengguna terhadap game. |


- **Relasi Antar-Tabel:**

  - genres dengan games: One-to-Many (1:N).

  - games dengan game_platforms: One-to-Many (1:N).

  - platforms dengan game_platforms: One-to-Many (1:N).

  - users dengan reviews: One-to-Many (1:N).

  - games dengan reviews: One-to-Many (1:N).

  - games dengan platforms: Many-to-Many (M:N) melalui tabel perantara game_platforms.
 
- **Normalisasi Database:**

  Struktur database GameLog menerapkan normalisasi hingga Third Normal Form (3NF) untuk mengurangi redundansi data dan menjaga konsistensi database.

  - First Normal Form (1NF): Setiap atribut memiliki nilai atomik dan tidak terdapat kelompok data berulang.

  - Second Normal Form (2NF): Setiap atribut non-key bergantung sepenuhnya pada primary key.

  - Third Normal Form (3NF): Tidak terdapat ketergantungan transitif antaratribut non-key.

### 3. Pengujian Aplikasi

Dokumentasi pengujian aplikasi menggunakan metode Black-Box Testing untuk memastikan setiap fitur berjalan sesuai dengan fungsinya.

| No. | Fitur yang Diuji | Skenario Pengujian | Hasil yang Diharapkan | Status |
|---|---|---|---|---|
| 1 | Registrasi | Pengguna mengisi formulir registrasi dengan data yang valid. | Akun pengguna berhasil dibuat dan data tersimpan ke database. | Berhasil |
| 2 | Login dan Logout | Pengguna memasukkan email dan password yang valid, kemudian melakukan logout. | Pengguna berhasil masuk ke sistem dan dapat keluar dari akun. | Berhasil |
| 3 | Pencarian Game | Pengguna memasukkan nama game pada kolom pencarian. | Sistem menampilkan game yang sesuai dengan kata kunci pencarian. | Berhasil |
| 4 | Filter Genre | Pengguna memilih genre tertentu pada fitur filter. | Sistem menampilkan game berdasarkan genre yang dipilih. | Berhasil |
| 5 | Rating dan Ulasan | Pengguna memberikan rating dan menulis ulasan pada game. | Rating dan ulasan berhasil disimpan dan ditampilkan pada halaman game. | Berhasil |
| 6 | CRUD Game | Admin menambahkan, melihat, mengubah, dan menghapus data game. | Sistem berhasil menjalankan proses pengelolaan data game sesuai tindakan admin. | Berhasil |
| 7 | CRUD Genre dan Platform | Admin menambahkan, melihat, mengubah, dan menghapus data genre serta platform. | Sistem berhasil menjalankan proses pengelolaan data genre dan platform. | Berhasil |
| 8 | Moderasi Ulasan | Admin mengubah status ulasan menjadi ditampilkan atau disembunyikan. | Sistem berhasil memperbarui status ulasan sesuai tindakan admin. | Berhasil |

### 4. Dokumentasi Tambahan

- **Diagram Yang Digunakan:**

  | No. | Jenis Diagram | Dokumentasi |
  |---|---|---|
  | 1 | Entity Relationship Diagram (ERD) | [Diagram ERD](docs/diagram/diagram_erd.png) |
  | 2 | Unified Modeling Language (UML) | [Kelola Game](docs/diagram/Diagram_uml_kelolagame.png) , [Login](docs/diagram/diagram_uml_login.png) , [Rating](docs/diagram/diagram_uml_rating.png) |
  | 3 | Use Case | [Diagram Use Case](docs/diagram/diagram_usecase.png) |
  
- **Dokumentasi Implementasi SDLC:**

  Pengembangan GameLog menerapkan pendekatan **Iterative Incremental Model**, yaitu pengembangan sistem secara bertahap melalui penambahan fitur dan evaluasi berulang.

   Tahapan pengembangan meliputi:

   - Analisis kebutuhan sistem.

   - Perancangan sistem dan database.

   - Implementasi fitur secara bertahap.

   - Pengujian setiap fitur yang telah dikembangkan.

   - Evaluasi dan perbaikan berdasarkan hasil pengujian.

## Pengembang

**Irfan** ([@irpaannn](https://github.com/Irpaannn/))

Asisten AI dipakai sebagai alat bantu dalam menulis kode, dokumentasi, dan skrip uji. Ide, keputusan desain, dan pemeriksaan hasil dilakukan oleh pembuat.

---

**GameLog — Explore Games, Share Reviews!** 🎮
