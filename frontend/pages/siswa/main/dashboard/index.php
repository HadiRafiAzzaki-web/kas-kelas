<?php
include_once __DIR__ . '/../../../../../backend/connection.php';
require __DIR__ . '/../../../../../backend/auth.php';
include __DIR__ . '/../../../../../backend/auth/getUserData.php';

if (!function_exists('rupiah')) {
    function rupiah($angka) {
        return "Rp. " . number_format((float)$angka, 0, ',', '.');
    }
}

$namaUser = mysqli_real_escape_string($connection, $data['name'] ?? '');

$queryKas = mysqli_query($connection, "SELECT * FROM kas WHERE category = 'income' AND description LIKE '%$namaUser%' ORDER BY date DESC LIMIT 5");
$hitungTotal = mysqli_query($connection, "SELECT SUM(nominal) AS total_bayar, COUNT(id) AS total_transaksi FROM kas WHERE category = 'income' AND description LIKE '%$namaUser%'");
$dataLaporan = $hitungTotal ? mysqli_fetch_assoc($hitungTotal) : [];

$totalBayar = $dataLaporan['total_bayar'] ?? 0;
$totalTransaksi = $dataLaporan['total_transaksi'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa</title>
    <link rel="stylesheet" href="../../styles/sidebar.css?v=3">
    <link rel="stylesheet" href="../../styles/header.css?v=3">
    <link rel="stylesheet" href="../../styles/index.css?v=3">
    <link rel="stylesheet" href="../../styles/logout_modal.css">
    <link rel="stylesheet" href="https://jsdelivr.net">
</head>

<body>
    <main class="container">
        <?php include __DIR__ . '/../../../components/sidebar.php' ?>
        <section class="dashboard">
            <?php include __DIR__ . '/../../../components/header.php' ?>
            <div class="card-group">
                <div class="card">
                    <h4>Kas Mingguan</h4>
                    <p><?php echo rupiah(5000) ?></p>
                </div>
                <div class="card">
                    <h4>Total Kas Dibayar</h4>
                    <p><?php echo rupiah($totalBayar) ?></p>
                </div>
                <div class="card">
                    <h4>Total Transaksi</h4>
                    <p><?php echo $totalTransaksi ?></p>
                </div>
                <div class="card">
                    <h4>Status Tanggungan</h4>
                    <p>Tidak Ada</p>
                </div>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                        <th>Jenis</th>
                        <th>Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($queryKas && mysqli_num_rows($queryKas) > 0): ?>
                        <?php while ($kas = mysqli_fetch_assoc($queryKas)): ?>
                            <tr>
                                <td><?php echo $kas['date'] ?></td>
                                <td><?php echo $kas['description'] ?></td>
                                <td><?php echo $kas['category'] ?></td>
                                <td><?php echo rupiah($kas['nominal']) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align: center;">Belum ada data transaksi</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <?php include __DIR__ . '/../../../components/modalLogout.php' ?>
        </section>
    </main>
    <script src="../../scripts/logout_modal.js"></script>
</body>

</html>
