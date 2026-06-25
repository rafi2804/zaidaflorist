<?php
$host = "localhost";
$user = "root";
$pass = ""; 
$db   = "db_spk_zaida_florist"; // Nama database diubah

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (mysqli_connect_errno()) {
    echo "Koneksi database gagal: " . mysqli_connect_error();
}