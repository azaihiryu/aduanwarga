# Sistem Pengaduan Masyarakat Berbasis Web (RT 02 RW 11 Kelurahan Kebon Kangkung)

Aplikasi web berbasis arsitektur MVC (Model-View-Controller) menggunakan PHP native dan MySQL/MariaDB untuk pencatatan, pemantauan status, dan tindak lanjut aduan warga lingkungan RT 02 RW 11 Kelurahan Kebon Kangkung.

## Struktur Folder MVC

- `config/` : Konfigurasi aplikasi dan koneksi basis data (`app.php`, `database.php`).
- `app/Core/` : Komponen inti MVC (`Database.php`, `Session.php`, `Router.php`, `Controller.php`, `Model.php`).
- `app/Models/` : Akses data dan aturan bisnis (`User.php`, `Complaint.php`, `ComplaintLog.php`, `Backup.php`).
- `app/Controllers/` : Pengendali alur dan otorisasi peran (`HomeController.php`, `AuthController.php`, `CitizenController.php`, `AdminController.php`, `PartnerController.php`).
- `app/Views/` : Antarmuka pengguna responsif untuk mobile dan desktop (`layouts/`, `home/`, `auth/`, `citizen/`, `admin/`, `partner/`, `errors/`, `partials/`).
- `public/` : Aset statis (`css/app.css`, `js/app.js`).
- `database.sql` : Skema tabel dan akun awal siap impor ke perangkat lain.

## Cara Menjalankan di Perangkat Lain (XAMPP / MySQL)

1. Salin seluruh folder `aduanwarga` ke direktori web server (misalnya `C:\xampp\htdocs\aduanwarga`).
2. Jalankan layanan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`, pilih tab **Import**, lalu pilih file `database.sql` dan klik **Go** (atau **Import**).
4. Sesuaikan kredensial di `config/database.php` jika host, port, username, atau kata sandi MySQL pada perangkat berbeda (standar XAMPP: host `127.0.0.1`, port `3306`, user `root`, password kosong).
5. Akses aplikasi melalui browser pada alamat `http://localhost/aduanwarga/`.

Untuk akses dari ponsel dalam satu jaringan Wi-Fi lokal, gunakan alamat IP komputer server (misalnya `http://192.168.x.x/aduanwarga/`).

## Akun Awal untuk Pengujian

| Peran | Nomor Telepon | Kata Sandi |
| --- | --- | --- |
| Admin RT | `081200000001` | `admin123` |
| Ketua RW 11 | `081200000002` | `admin123` |
| Satpam / Linmas | `081200000003` | `admin123` |
| Kepolisian Setempat | `081200000004` | `admin123` |
| Warga Contoh | `081200000005` | `warga123` |
