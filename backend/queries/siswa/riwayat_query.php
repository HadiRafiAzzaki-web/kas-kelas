<?php
include_once __DIR__ . '/../../connection.php';
require __DIR__ . '/../../auth.php';
include __DIR__ . '/../../auth/getUserData.php';

$bulanPilih = isset($_GET['bulan']) ? mysqli_real_escape_string($connection, $_GET['bulan']) : '';

$sql = "SELECT * FROM kas WHERE category = 'income' AND user_id = '$idUser'";
if ($bulanPilih !== '') {
    $sql .= " AND MONTH(date) = '$bulanPilih'";
}
$sql .= " ORDER BY date ASC";
$queryKas = mysqli_query($connection, $sql);

$daftarBulan = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];