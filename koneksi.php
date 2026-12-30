<?php
// Config Koneksi Database
$host = "127.0.0.1";
$user = "root";
$pass = "";
$db   = "es_teh";
$port = 3307;

$koneksi = mysqli_connect($host, $user, $pass, $db, $port);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>