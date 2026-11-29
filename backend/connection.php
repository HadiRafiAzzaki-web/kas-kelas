<?php
$host       = "localhost";
$user       = "root";
$password   = "root";
$database   = "db_kas_kelas";
$connection = mysqli_connect($host, $user, $password, $database);

if (!$connection) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
