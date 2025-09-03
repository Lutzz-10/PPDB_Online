## Cara Menjalankan Aplikasi PPDB Online

Ikuti langkah-langkah berikut untuk menjalankan aplikasi PPDB Online di lingkungan XAMPP Anda:

1.  **Pastikan XAMPP Berjalan:**
    *   Buka XAMPP Control Panel.
    *   Start modul `Apache` dan `MySQL`.

2.  **Buat Database:**
    *   Buka browser Anda dan akses `http://localhost/phpmyadmin`.
    *   Di phpMyAdmin, klik tab `Import`.
    *   Klik `Choose File` dan pilih file `database.sql` yang ada di direktori `C:\xampp\htdocs\ppdbonline\database.sql`.
    *   Klik `Go` untuk mengimpor database. Database bernama `ppdbonline` akan dibuat beserta tabel-tabelnya.

3.  **Akses Aplikasi:**
    *   Buka browser Anda dan akses `http://localhost/ppdbonline`.

### Fitur-fitur yang Tersedia:

**Untuk Calon Siswa:**
*   **Halaman Utama:** `http://localhost/ppdbonline/index.php`
*   **Pendaftaran Baru:** `http://localhost/ppdbonline/daftar.php` (Formulir pendaftaran dengan bidang dinamis dan upload dokumen)
*   **Login Siswa:** `http://localhost/ppdbonline/login.php` (Login menggunakan NISN dan Tanggal Lahir)
*   **Dashboard Siswa:** `http://localhost/ppdbonline/dashboard_siswa.php` (Setelah login, bisa melihat data dan edit profil)
*   **Lihat Perangkingan (Siswa):** `http://localhost/ppdbonline/ranking_siswa.php` (Dapat diakses setelah login siswa)
*   **Edit Profil Siswa:** `http://localhost/ppdbonline/edit_profil.php` (Mengubah data pribadi)
*   **Pengumuman:** `http://localhost/ppdbonline/pengumuman.php` (Mencari status pendaftaran berdasarkan nomor pendaftaran)

**Untuk Admin:**
*   **Login Admin:** `http://localhost/ppdbonline/admin/index.php`
    *   Username: `admin`
    *   Password: `admin`
*   **Dashboard Admin:** `http://localhost/ppdbonline/admin/dashboard.php` (Setelah login, melihat statistik pendaftar)
*   **Data Pendaftar:** `http://localhost/ppdbonline/admin/data_pendaftar.php` (Melihat daftar siswa, detail, dan update status)
*   **Jurnal Perangkingan (Admin):** `http://localhost/ppdbonline/admin/ranking.php` (Melihat daftar perangkingan semua pendaftar)

### Catatan Penting:
*   Pastikan folder `uploads` di `C:\xampp\htdocs\ppdbonline\uploads` memiliki izin tulis agar file dapat diunggah.
*   Untuk keamanan lebih lanjut, disarankan untuk menggunakan prepared statement pada query database dan menerapkan validasi input yang lebih ketat.
*   Password admin di-hash menggunakan SHA1. Untuk aplikasi produksi, disarankan menggunakan algoritma hashing yang lebih kuat seperti `password_hash()`.

Selamat mencoba!