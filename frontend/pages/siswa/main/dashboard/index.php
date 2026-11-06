<?php
include __DIR__ . '/../../../../../backend/connection.php';
require __DIR__ . '/../../../../../backend/auth.php';
include __DIR__ . '/../../../../../backend/auth/getUserData.php';


$ambil_kas_saya = mysqli_query($connection, "SELECT * FROM kas WHERE user_id = '$idUser' ORDER BY id DESC");

$ambil_riwayat = mysqli_query($connection, "SELECT * FROM kas WHERE user_id = '$idUser' ORDER BY id ASC");

$hitung_laporan = mysqli_query($connection, "SELECT SUM(nominal) AS total_bayar, COUNT(id) AS total_transaksi FROM kas WHERE user_id = '$idUser'");
$laporan = mysqli_fetch_assoc($hitung_laporan);

// Menentukan tab mana yang sedang aktif saat diklik (Bawaan awal: kas_saya)
$tab_aktif = isset($_GET['halaman']) ? $_GET['halaman'] : 'kas_saya';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Kas Kelas</title>
    <!-- <link rel="stylesheet" href="style.css"> -->
    <link rel="stylesheet" href="../../styles/sidebar.css">
    <link rel="stylesheet" href="../../styles/header.css">
    <link rel="stylesheet" href="../../styles/index.css">
    <link rel="stylesheet" href="../../styles/logout_modal.css">
</head>
<body>
    <main class="container">
        <?php include __DIR__ . '/../../../components/sidebar.php' ?>
        <section class="dashboard">
            <?php include __DIR__ . '/../../../components/header.php' ?>
        </section>
        <?php include __DIR__ . '/../../../components/modalLogout.php' ?>
    </main>


<script src="../../scripts/logout_modal.js"></script>
</body>
</html>
