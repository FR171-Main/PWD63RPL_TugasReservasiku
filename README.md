# PWD63RPL_TugasReservasiku
Tugas UAS praktikum PWD
# ReservasiKu — Sistem Manajemen Reservasi (PHP & MySQL)

Tugas UAS Praktikum Pemrograman Web Dinamis (PWD) — Aplikasi web manajemen reservasi berbasis **PHP Native**, **MariaDB/MySQL**, dan **Bootstrap 5** dengan sistem autentikasi multi-role (**Admin** dan **Client**).

---

## Fitur Utama

### 1. Role Client
* **Registrasi & Login:** Pendaftaran akun pelanggan baru serta login berbasis sesi (`$_SESSION`).
* **Buat Reservasi:** Formulir pengajuan reservasi (nama tamu, nomor HP, tanggal, jam, jumlah orang, keperluan, dan catatan) dengan pembuatan kode reservasi unik otomatis (`RSV...`).
* **Riwayat Reservasi:** Memantau daftar dan status reservasi yang telah diajukan (`Menunggu`, `Dikonfirmasi`, `Ditolak`, `Selesai`).

### 2. Role Admin
* **Dashboard Statistik:** Ringkasan jumlah total reservasi, reservasi berstatus *Menunggu*, dan total pengguna terdaftar.
* **Manajemen Reservasi:** Melihat seluruh data reservasi pelanggan dan memperbarui status reservasi secara *real-time*.
* **Manajemen Pengguna:** Mengelola daftar akun terdaftar serta mengubah hak akses (`client` / `admin`) dengan proteksi agar admin tidak mengubah akunnya sendiri yang sedang aktif.
* **Laporan & Ekspor Data:** Rekapitulasi jumlah reservasi per status serta laporan detail dengan fitur pencarian, filter tanggal/status, cetak halaman (`window.print()`), dan ekspor ke format **CSV/Excel**.

---

## Cara Mengoperasikan Aplikasi

### 1. Persiapan Lingkungan Server
1. Pastikan web server (**Apache** / **Nginx** / **XAMPP**) dan database server (**MariaDB** / **MySQL**) sudah berjalan.
2. Letakkan folder proyek ini di direktori root web server (misalnya `htdocs/aplikasi_reservasi_m01` pada XAMPP atau `/srv/http/aplikasi_reservasi_m01` pada Linux).

### 2. Konfigurasi Database
1. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`) atau terminal MariaDB/MySQL.
2. Buat database baru bernama **`db_pwd_reservasi`**.
3. Import file SQL yang tersedia di **`database/db_pwd_reservasi.sql`**.
4. Sesuaikan kredensial koneksi database pada file **`config/koneksi.php`** (`$host`, `$user`, `$pass`, `$db`) sesuai pengaturan server lokal Anda.

### 3. Menjalankan & Mengakses Aplikasi
1. Buka browser dan akses **`http://localhost/aplikasi_reservasi_m01/`**.
2. **Akses Client:** Klik **Daftar** untuk membuat akun baru, lalu login menggunakan akun tersebut untuk membuat dan memantau reservasi.
3. **Akses Admin:** Secara default, akun baru memiliki role `client`. Untuk mengubahnya menjadi `admin`, jalankan perintah SQL berikut pada database `db_pwd_reservasi`:
   ```sql
   UPDATE users SET role = 'admin' WHERE username = 'username_anda';
   ```
4. Login kembali menggunakan akun tersebut untuk masuk ke **Dashboard Admin**.

---

## Tampilan Program

### 1. Halaman Login & Registrasi
<img width="1113" height="1226" alt="Login_1" src="https://github.com/user-attachments/assets/0feea94e-99bd-468c-961f-4139db664a4c" />
<img width="1113" height="1226" alt="Daftar_1" src="https://github.com/user-attachments/assets/8700f629-e765-40ce-9faa-682e94f1bcf4" />

### 2. Dashboard Client (Pengajuan & Riwayat Reservasi)
<img width="2544" height="917" alt="Menu_Client_1" src="https://github.com/user-attachments/assets/ef45270d-8988-43d5-9c9d-4d330908a9d6" />
<img width="2544" height="917" alt="Menu_Client_1" src="https://github.com/user-attachments/assets/ef45270d-8988-43d5-9c9d-4d330908a9d6" />

### 3. Dashboard Admin & Manajemen Reservasi
<img width="2544" height="917" alt="Menu_Client_1" src="https://github.com/user-attachments/assets/ef45270d-8988-43d5-9c9d-4d330908a9d6" />
<img width="2544" height="917" alt="Menu_Admin_2" src="https://github.com/user-attachments/assets/704794b7-3f56-4753-983b-45dfc82d260c" />
<img width="2544" height="917" alt="Menu_Admin_3" src="https://github.com/user-attachments/assets/dff1a75d-4c56-4ad9-a625-25154b100900" />
<img width="2544" height="917" alt="Menu_Admin_4" src="https://github.com/user-attachments/assets/d2e4aca5-dabb-45ee-a119-9953db87f82a" />

### 4. Halaman Laporan & Laporan Detail
<img width="2551" height="1020" alt="Menu_LaporanDetail_1" src="https://github.com/user-attachments/assets/298166eb-4d08-44d4-b6c6-c4fbab0547de" />
