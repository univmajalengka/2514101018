=== PANDUAN MENJALANKAN DI XAMPP ===

1. Ekstrak folder `desa_wisata_pulesari` ke dalam folder `htdocs` di XAMPP:
   Contoh: C:\xampp\htdocs\desa_wisata_pulesari

2. Buka XAMPP Control Panel, lalu klik Start pada:
   - Apache
   - MySQL (MariaDB)

3. Buka browser dan akses phpMyAdmin:
   http://localhost/phpmyadmin

4. Buat database baru bernama `desa_wisata`, atau langsung klik menu Import
   lalu pilih file `database/desa_wisata.sql` dan klik Go / Kirim.

5. Buka aplikasi di browser:
   http://localhost/desa_wisata_pulesari/

6. Jika password root MySQL di komputer Anda tidak kosong,
   sesuaikan bagian `$pass = "";` pada file `koneksi.php`.
