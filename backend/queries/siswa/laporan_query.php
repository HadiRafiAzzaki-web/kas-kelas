<?php
require __DIR__ . '/../../auth.php';
include_once __DIR__ . '/../../connection.php';
include __DIR__ . '/../../auth/getUserData.php';

$bulanAwal = isset($_GET['awal']) ? mysqli_real_escape_string($connection, $_GET['awal']) : '';
$bulanAkhir = isset($_GET['akhir']) ? mysqli_real_escape_string($connection, $_GET['akhir']) : '';

$sql = "SELECT SUM(nominal) AS total_bayar, COUNT(id) AS total_transaksi FROM kas WHERE category = 'income' AND user_id = '$idUser'";
if ($bulanAwal !== '' && $bulanAkhir !== '') {
    $sql .= " AND MONTH(date) BETWEEN '$bulanAwal' AND '$bulanAkhir'";
}

$hitungTotal = mysqli_query($connection, $sql);
$dataLaporan = $hitungTotal ? mysqli_fetch_assoc($hitungTotal) : [];

$totalBayar = $dataLaporan['total_bayar'] ?? 0;
$totalTransaksi = $dataLaporan['total_transaksi'] ?? 0;

$daftarBulan = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];