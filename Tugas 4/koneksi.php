<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "desa_wisata";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi ke database MariaDB gagal: " . mysqli_connect_error());
}
?>
