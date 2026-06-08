<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_desa_pini";

// Membuat koneksi
$conn = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>