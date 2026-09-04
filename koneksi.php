<?php
// Config Koneksi Database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "es_teh"; 

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>