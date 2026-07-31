<div align="center">

# InstaApp

Aplikasi media sosial sederhana bergaya Instagram, dibangun dengan PHP Native MVC, Bootstrap 5, dan MySQL.

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white)
![License](https://img.shields.io/badge/license-MIT-blue)

</div>

---

## Fitur

| Fitur | Keterangan |
|-------|------------|
| Autentikasi | Register dan login dengan password ter-hash (bcrypt), notifikasi toast saat sukses daftar |
| Buat Postingan | Teks dan gambar dengan preview sebelum upload |
| Like | Tombol like/unlike per postingan |
| Komentar | Kolom komentar langsung di feed dan halaman detail |
| Hapus Postingan | Hapus post milik sendiri (tombol ikon di header post) |
| Hapus Komentar | Hapus komentar milik sendiri (ikon di samping komentar) |
| Profil | Foto profil, bio, statistik, gallery grid 3 kolom |
| Edit Profil | Ubah nama, username, bio, dan foto profil |
| Responsif | Sidebar desktop dan bottom navigation mobile |

## Teknologi

- **PHP** — native tanpa framework, arsitektur MVC sederhana
- **MySQL** — via PDO (prepared statement, anti SQL injection)
- **Bootstrap 5.3** — komponen dan grid system
- **Bootstrap Icons** — ikon
- **Google Fonts Inter** — tipografi
- **CSS/JS** — vanilla, file terpisah

## Persyaratan

- PHP 8.0+
- MySQL 5.7+ / MariaDB
- Server dengan URL rewriting (Apache + `.htaccess` atau `php -S`)

## Instalasi

### 1. Clone repository

```bash
git clone https://github.com/username/instaapp.git
cd instaapp
```

### 2. Buat database

```bash
mysql -u root -p < database.sql
```

Script akan membuat database `instaapp` beserta tabel `users`, `posts`, `likes`, dan `comments`.


### 3. Konfigurasi koneksi database

Koneksi dibaca dari variabel environment (bisa lewat server/CLI):

| Variabel | Default | Keterangan |
|----------|---------|------------|
| `DB_HOST` | `127.0.0.1` | Host MySQL |
| `DB_NAME` | `instaapp` | Nama database |
| `DB_USER` | `root` | Username MySQL |
| `DB_PASS` | *(kosong)* | Password MySQL |

### 4. Jalankan server

```bash
php -S localhost:8000 index.php
```

Buka `http://localhost:8000` di browser.

Untuk Apache/XAMPP, cukup taruh project di `htdocs`; `.htaccess` sudah disediakan.

## Route / Halaman

| Route | Method | Deskripsi |
|-------|--------|-----------|
| `/login` | GET | Halaman login |
| `/do-login` | POST | Proses login |
| `/register` | GET | Halaman register |
| `/do-register` | POST | Proses register |
| `/` | GET | Feed / beranda (harus login) |
| `/create-post` | POST | Buat postingan |
| `/post/{id}` | GET | Detail postingan dan komentar |
| `/like` | POST | Toggle like |
| `/comment` | POST | Kirim komentar |
| `/delete-post` | POST | Hapus postingan (khusus pemilik) |
| `/delete-comment` | POST | Hapus komentar (khusus pemilik) |
| `/profile/{username}` | GET | Profil pengguna |
| `/edit-profile` | GET | Form edit profil |
| `/update-profile` | POST | Simpan perubahan profil |
| `/logout` | GET | Keluar |

## Struktur Project

```
instaapp/
├── index.php              # Entry point
├── App.php                # Router
├── Controller.php         # Base controller
├── database.sql             # Skema database
├── .htaccess              # URL rewriting (Apache)
├── assets/
│   ├── css/style.css      # Custom CSS (minimal)
│   └── js/app.js          # Custom JS (preview gambar, dll)
├── controllers/
│   └── HomeController.php # Semua logic halaman dan aksi
├── models/
│   ├── Database.php       # Koneksi PDO (singleton)
│   ├── User.php
│   ├── Post.php
│   ├── Like.php
│   └── Comment.php
├── views/
│   ├── auth/              # login.php, register.php
│   ├── partials/          # header, sidebar, bottom-nav, modal, footer
│   ├── home.php
│   ├── detail_post.php
│   ├── profile.php
│   └── edit_profile.php
└── uploads/               # Tempat penyimpanan gambar
```


## Keamanan

- Semua query memakai prepared statement PDO
- Password di-hash dengan `password_hash()` (bcrypt)
- Input di-escape dengan `htmlspecialchars()` sebelum ditampilkan
- Validasi tipe file upload (jpeg/png/gif/webp)
- Kontrol akses berbasis session (halaman wajib login)
- Kontrol kepemilikan: hanya pemilik yang dapat menghapus post/komentarnya sendiri, dicek di SQL (`WHERE id = ? AND user_id = ?`)

## Dokumentasi

- **Dokumentasi Fungsi** — `Tutor.md`, penjelasan lengkap setiap method, parameter, return value, dan alur data

## Video Demo

Video demo aplikasi InstaApp dapat dilihat melalui Google Drive berikut:

https://drive.google.com/drive/folders/1XykLmxAizBd4X3CRvByWecNUbv_RWLfn
