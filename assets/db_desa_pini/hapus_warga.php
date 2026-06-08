<?php
include 'koneksi.php';

$id = $_GET['id_warga'];

mysqli_query($conn,
"DELETE FROM warga WHERE id_warga='$id'");
header('location:data_warga.php');
?>