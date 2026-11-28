<?php
require __DIR__ . '/../../auth.php';
include_once __DIR__ . '/../../connection.php';
include __DIR__ . '/../../auth/getUserData.php';

$queryKas = mysqli_query($connection, "SELECT * FROM kas WHERE category = 'income' AND user_id = '$idUser' ORDER BY date DESC LIMIT 5");
$hitungTotal = mysqli_query($connection, "SELECT SUM(nominal) AS total_bayar, COUNT(id) AS total_transaksi FROM kas WHERE category = 'income' AND user_id = '$idUser'");
$dataLaporan = $hitungTotal ? mysqli_fetch_assoc($hitungTotal) : [];

$totalBayar = $dataLaporan['total_bayar'] ?? 0;
$totalTransaksi = $dataLaporan['total_transaksi'] ?? 0;