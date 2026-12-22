# GameLog

**GameLog: Aplikasi Pengelolaan Informasi, Rating, dan Ulasan Video Game Berbasis Web**

Proyek akhir Pengembangan Aplikasi Web berbasis **PHP Native**, **PDO**, **MySQL/MariaDB**, dan **Bootstrap 5**. Pengunjung dapat menjelajahi katalog, mencari serta menyaring game, dan membaca ulasan. Pengguna terdaftar dapat memberikan rating (1–5) dan menulis/mengedit/menghapus ulasan miliknya. Admin mengelola katalog game, genre, platform, pengguna, serta moderasi ulasan melalui dashboard khusus.

---

## Teknologi & Versi yang Diuji

| Lapisan | Teknologi |
|---|---|
| Struktur | HTML5 Semantik |
| Tampilan | CSS3 kustom (tema gelap modern + aksen amber) |
| Komponen UI | Bootstrap 5.3.3 & Bootstrap Icons 1.11.3 *(disertakan lokal di `assets/vendor/` agar tetap jalan offline)* |
| Grafik Statistik | Chart.js 4.4.4 *(disertakan lokal di `assets/vendor/`)* |
| Interaksi Klien | JavaScript (vanilla) |
| Backend | PHP Native **8.3.6** (diuji di CLI & built-in server) |
| Database | MariaDB **10.11.14** / kompatibel MySQL 8.x (XAMPP) |
| Akses Database | PDO dengan prepared statements |

---

## Fitur Utama

### Publik (Tanpa Login)
- **Homepage** (`index.php`): ringkasan angka langsung dari database, game populer, rilis terbaru, dan genre pilihan.
- **Katalog Game** (`pages/games.php`): pencarian judul, filter genre & platform, sorting allowlist (rating tertinggi, tahun terbaru, judul A–Z / Z–A, ulasan terbanyak), dan pagination SQL.
- **Detail Game** (`pages/detail.php?id=...`): cover, developer, tahun rilis, genre, daftar platform, deskripsi, rata-rata rating (`published` saja), distribusi bintang, serta daftar ulasan terbit. Game tanpa ulasan menampilkan **"Belum ada rating"**.

### Pengguna Terdaftar
- **Autentikasi** (`auth/register.php`, `auth/login.php`, `auth/logout.php`): `password_hash()`, `password_verify()`, `session_regenerate_id(true)`, proteksi CSRF, dan registrasi publik selalu diberi role `user`.
- **Rating & Review** (`actions/review_*.php`): skala 1–5, panjang 10–2.000 karakter, **1 review per pengguna per game** (ditegakkan di backend & constraint `UNIQUE (id_user, id_game)`), serta pemeriksaan kepemilikan server-side untuk edit dan hapus.
- **Profil & Riwayat Ulasan** (`pages/profile.php`, `pages/edit_profile.php`, `pages/my_reviews.php`): ubah username/email dengan cek keunikan, ubah password dengan verifikasi password lama, dan riwayat seluruh ulasan.

### Admin (`role = 'admin'`)
- **Dashboard** (`admin/dashboard.php`): statistik KPI real-time, grafik batang jumlah game per genre (Chart.js), daftar game rating tertinggi *(aturan minimal 2 ulasan terbit)*, dan aktivitas ulasan terbaru.
- **CRUD Game** (`admin/games/`): tambah/edit/hapus game, relasi multi-platform (`game_platforms`), upload cover aman (validasi MIME server-side JPG/PNG/WebP, maks 2 MB, nama file acak, `.htaccess` anti-eksekusi PHP), serta penghapusan cover lama.
- **CRUD Genre & Platform** (`admin/genres/`, `admin/platforms/`): menolak penghapusan jika masih digunakan oleh data game.
- **Moderasi Review** (`admin/reviews/`): pencarian, filter status (`published`/`hidden`), sembunyikan/terbitkan kembali review, atau hapus review.
- **Daftar Pengguna** (`admin/users/index.php`): melihat seluruh akun terdaftar, role, jumlah ulasan, dan tanggal bergabung.

---

## Struktur Folder

```text
gamelog/
├── index.php
├── .htaccess
├── README.md
├── config/
│   ├── database.php
│   ├── rawg.php
│   └── rawg.local.example.php
├── includes/
│   ├── header.php
│   ├── navbar.php
│   ├── footer.php
│   ├── admin_sidebar.php
│   ├── game_card.php
│   ├── auth_check.php
│   ├── admin_check.php
│   └── functions.php
├── assets/
│   ├── css/
│   │   ├── style.css
│   │   └── admin.css
│   ├── js/
│   │   └── script.js
│   ├── images/
│   │   ├── placeholder-cover.png
│   │   └── hero-banner.png
│   └── vendor/
├── auth/
│   ├── login.php
│   ├── register.php
│   └── logout.php
├── pages/
│   ├── games.php
│   ├── detail.php
│   ├── profile.php
│   ├── edit_profile.php
│   └── my_reviews.php
├── actions/
│   ├── review_add.php
│   ├── review_update.php
│   ├── review_delete.php
│   └── profile_update.php
├── admin/
│   ├── dashboard.php
│   ├── games/      (index, create, store, edit, update, delete, rawg, rawg_import)
│   ├── genres/     (index, create, store, edit, update, delete)
│   ├── platforms/  (index, create, store, edit, update, delete)
│   ├── reviews/    (index, update_status, delete)
│   └── users/      (index)
├── uploads/
│   └── covers/
└── database/
    └── gamelog_db.sql
```

---

## Integrasi RAWG API (Opsional)

1. Dapatkan API key dari https://rawg.io/apidocs.
2. Salin `config/rawg.local.example.php` menjadi `config/rawg.local.php`.
3. Isi `api_key` dengan API key milik Anda (file ini diabaikan oleh `.gitignore`).
4. Pastikan ekstensi `cURL` aktif di PHP XAMPP.
5. Login sebagai admin, buka **Kelola Game**, lalu klik **Cari dari RAWG**.
6. Cari judul game, pilih genre dan platform, lalu klik **Impor ke GameLog**.

Impor dilakukan satu per satu dan mengecek duplikasi judul. Cover akan diunduh ke `uploads/covers/` jika tersedia dan valid; jika gagal, Anda dapat mengunggahnya manual lewat menu edit game. Patuhi ketentuan atribusi dan batas penggunaan RAWG API saat menampilkan data dari RAWG.

## Cara Menjalankan di XAMPP Lokal

1. Salin seluruh folder `gamelog/` ke dalam direktori `htdocs/` XAMPP (misalnya `C:\xampp\htdocs\gamelog`).
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buka **phpMyAdmin** di `http://localhost/phpmyadmin`.
4. Import file `database/gamelog_db.sql` (skrip otomatis membuat database `gamelog_db`, 6 tabel ternormalisasi 3NF, foreign key, index, constraint, serta data demo).
5. Jika konfigurasi MySQL Anda berbeda dari default (`localhost`, user `root`, password kosong), sesuaikan nilai di `config/database.php` atau set environment variable `GAMELOG_DB_HOST`, `GAMELOG_DB_NAME`, `GAMELOG_DB_USER`, `GAMELOG_DB_PASS`.
6. Buka aplikasi melalui browser di:
   ```
   http://localhost/gamelog/
   ```

Aplikasi mendeteksi `BASE_URL` secara otomatis sehingga bekerja baik di subfolder `http://localhost/gamelog/` (XAMPP) maupun di root built-in server (`php -S 127.0.0.1:8080 -t gamelog`).

---

## Akun Demo Lokal

> **Catatan:** Seluruh akun, data game, cover ilustrasi, dan ulasan awal pada `database/gamelog_db.sql` merupakan **data demo** untuk keperluan pengujian dan presentasi lokal, bukan ulasan nyata dari pengguna sungguhan.

| Role | Email | Password |
|---|---|---|
| Admin | `admin@gamelog.local` | `Admin123!` |
| User | `andi@gamelog.local` | `User123!` |
| User | `budi@gamelog.local` | `User123!` |
| User | `citra@gamelog.local` | `User123!` |
| User | `dina@gamelog.local` | `User123!` |

*(Ganti seluruh password akun demo apabila aplikasi dipasang pada server publik.)*

---

## Ringkasan Pengujian Black-Box

Pengujian otomatis telah dijalankan terhadap server PHP 8.3.6 dan database MariaDB 10.11.14 (`gamelog_db`) untuk 24 skenario pada spesifikasi:

| No. | Fitur | Skenario | Status |
|---:|---|---|---|
| 1 | Registrasi | Data valid | Berhasil |
| 2 | Registrasi | Email sudah terdaftar | Berhasil (ditolak) |
| 3 | Registrasi | Password tidak cocok | Berhasil (ditolak) |
| 4 | Login | Email dan password benar | Berhasil |
| 5 | Login | Password salah | Berhasil (ditolak) |
| 6 | Hak akses | Pengguna biasa membuka URL admin | Berhasil (ditolak & dialihkan) |
| 7 | Katalog | Membuka katalog | Berhasil |
| 8 | Pencarian | Mencari judul `"Hollow"` | Berhasil |
| 9 | Filter | Memilih genre `Racing` | Berhasil (`Neon Drift 2099`) |
| 10 | Filter | Memilih platform `Nintendo Switch` | Berhasil |
| 11 | Detail | Membuka detail game | Berhasil |
| 12 | Review | Mengirim rating & review valid | Berhasil |
| 13 | Review | Rating di luar 1–5 (`6`) | Berhasil (ditolak) |
| 14 | Review | Review kedua untuk game sama | Berhasil (ditolak) |
| 15 | Review | Mengedit review sendiri | Berhasil |
| 16 | Review | Mengedit review milik orang lain | Berhasil (ditolak HTTP 403/redirect) |
| 17 | CRUD game | Admin menambah game | Berhasil |
| 18 | CRUD game | Admin mengubah game | Berhasil |
| 19 | CRUD game | Admin menghapus game | Berhasil |
| 20 | Genre/platform | Tambah, hapus, & blokir hapus saat terpakai | Berhasil |
| 21 | Statistik | Dashboard menampilkan agregat DB | Berhasil |
| 22 | Rating | Game tanpa review | Berhasil (`Belum ada rating`) |
| 23 | Moderasi | Admin menyembunyikan review | Berhasil (hilang dari publik) |
| 24 | Upload | Mengunggah file `.php` non-gambar | Berhasil (ditolak) |

---

## Catatan Keamanan
- Semua query menggunakan **PDO prepared statements** dengan `ATTR_EMULATE_PREPARES => false` dan allowlist pada `ORDER BY`.
- Semua output HTML di-escape menggunakan `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.
- Seluruh operasi tulis (POST) dilindungi **token CSRF** dan mengikuti pola **Post/Redirect/Get**.
- File PHP di dalam `uploads/covers/` diblokir oleh `.htaccess`; akses langsung ke `config/`, `database/`, dan `includes/` juga diblokir pada konfigurasi Apache.
- Error SQL tidak ditampilkan kepada pengguna (dicatat ke `error_log`).
