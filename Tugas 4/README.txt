# Desa Wisata Pulesari — Capstone Project

Aplikasi web sederhana berbasis **PHP, HTML, CSS, JavaScript, dan MariaDB (XAMPP)** untuk mengelola paket wisata dan pemesanan paket wisata UMKM Desa Wisata Pulesari.

## Fitur Utama
- **Beranda (`index.php`)**: Menampilkan daftar paket wisata (gambar & deskripsi), tombol *Daftar Paket*, serta video promosi YouTube.
- **Pemesanan Paket Wisata (`pemesanan.php`)**: Form pemesanan dengan validasi input, perhitungan otomatis *Harga Paket* dan *Jumlah Tagihan*, serta tombol *Simpan*, *Hitung*, dan *Reset*.
- **Modifikasi Pesanan (`modifikasi_pesanan.php`, `edit_pesanan.php`, `hapus_pesanan.php`)**: Melihat daftar pesanan, mengedit data, dan menghapus pesanan dengan konfirmasi.

## Struktur Folder
- `database/desa_wisata.sql` — Skema & data awal MariaDB/MySQL
- `css/style.css` — Styling layout & responsivitas
- `js/script.js` — Validasi form & kalkulasi harga
- `koneksi.php`, `header.php`, `footer.php` — Koneksi DB & template bersama
- `index.php`, `pemesanan.php`, `modifikasi_pesanan.php`, `edit_pesanan.php`, `hapus_pesanan.php`

## Cara Menjalankan di XAMPP
1. Salin folder project ke `C:\xampp\htdocs\desa_wisata_pulesari`.
2. Jalankan **Apache** dan **MySQL** di XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`, buat database `desa_wisata`, lalu import `database/desa_wisata.sql`.
4. Buka `http://localhost/desa_wisata_pulesari/`.
