<?php

$nama_server   = "localhost";
$nama_pengguna = "root";
$kata_sandi    = "";
$nama_database = "kas_kelas_db"; 
$koneksi = mysqli_connect($nama_server, $nama_pengguna, $kata_sandi, $nama_database);

if (!$koneksi) {
    die("rusak weh, koneksi ke database gagal: " . mysqli_connect_error());
}
?>
