<?php
$server        = "localhost";
$user          = "root";
$password      = "";
$nama_database = "pendaftaran_siswa";

// Mengaktifkan mode error reporting MySQLi ke Exception agar bisa ditangkap try-catch
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // Membuat koneksi menggunakan mysqli_connect (menggantikan mysql_connect yang sudah usang)
    $db = mysqli_connect($server, $user, $password, $nama_database);
    
    // Mengatur charset koneksi ke utf8mb4 untuk mencegah masalah encoding karakter
    mysqli_set_charset($db, "utf8mb4");

} catch (mysqli_sql_exception $e) {
    // Mencatat detail error asli ke log server (tidak ditampilkan langsung ke user demi keamanan)
    error_log("Koneksi Database Gagal: " . $e->getMessage());
    
    // Menampilkan pesan error yang ramah dan aman kepada pengguna
    http_response_code(500);
    die("Terjadi kesalahan koneksi ke server database. Silakan hubungi administrator.");
}
?>