<?php
/**
 * File Pemrosesan Data Pendaftaran Siswa
 */

// Best Practice: Gunakan require_once dengan nama file huruf kecil sesuai sistem file (koneksi.php)
require_once("koneksi.php");

// Memastikan skrip hanya diakses melalui pengiriman form (method POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['daftar'])) {
    
    try {
        // 1. Mengambil dan membersihkan (sanitasi) input dari formulir
        $nama    = trim($_POST['nama'] ?? '');
        $alamat  = trim($_POST['alamat'] ?? '');
        $jk      = trim($_POST['jenis_kelamin'] ?? '');
        $agama   = trim($_POST['agama'] ?? '');
        $sekolah = trim($_POST['sekolah_asal'] ?? '');

        // 2. Validasi input kosong (Defensive Programming)
        if (empty($nama) || empty($alamat) || empty($jk) || empty($agama) || empty($sekolah)) {
            throw new InvalidArgumentException("Semua kolom pada formulir wajib diisi.");
        }

        // 3. Menyiapkan Query dengan Prepared Statement untuk mencegah SQL Injection
        $sql  = "INSERT INTO calon_siswa (nama, alamat, jenis_kelamin, agama, sekolah_asal) VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($db, $sql);

        if (!$stmt) {
            throw new RuntimeException("Gagal menyiapkan statement SQL.");
        }

        // Mengikat parameter ke placeholder ("sssss" = 5 data bertipe String)
        mysqli_stmt_bind_param($stmt, "sssss", $nama, $alamat, $jk, $agama, $sekolah);

        // Mengeksekusi query
        mysqli_stmt_execute($stmt);

        // Menutup statement dan koneksi database
        mysqli_stmt_close($stmt);
        mysqli_close($db);

        // Redirect kembali ke halaman form dengan status sukses
        header('Location: Form-daftar.php?status=sukses');
        exit;

    } catch (InvalidArgumentException $e) {
        // Menangani error akibat validasi input pengguna
        header('Location: Form-daftar.php?status=gagal&pesan=' . urlencode($e->getMessage()));
        exit;

    } catch (Exception $e) {
        // Menangani error database atau sistem secara aman
        error_log("Error Pendaftaran Siswa: " . $e->getMessage());
        header('Location: Form-daftar.php?status=gagal');
        exit;
    }

} else {
    // Menolak akses langsung via URL (GET request)
    http_response_code(403);
    die("Akses dilarang! Halaman ini hanya dapat diakses melalui formulir pendaftaran.");
}
?>