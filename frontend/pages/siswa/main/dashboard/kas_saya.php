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
$queryKas = mysqli_query($connection, "SELECT * FROM kas WHERE category = 'income' AND description LIKE '%$namaUser%' ORDER BY date DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kas Saya</title>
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
            <div class="card-group" style="grid-template-columns: repeat(3, 1fr);">
                <div class="card">
                    <h4>Kas Setiap Seminggu</h4>
                    <p><?php echo rupiah(5000) ?></p>
                </div>
                <div class="card">
                    <h4>Total Bayar Kas Perbulan</h4>
                    <p><?php echo rupiah(20000) ?></p>
                </div>
                <div class="card">
                    <h4>Status</h4>
                    <p>✓ LUNAS</p>
                </div>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>PERIODE</th>
                        <th>JUMLAH</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($queryKas && mysqli_num_rows($queryKas) > 0): ?>
                        <?php while ($kas = mysqli_fetch_assoc($queryKas)): ?>
                            <tr>
                                <td><?php echo date('d/m/Y', strtotime($kas['date'])) ?></td>
                                <td><?php echo rupiah($kas['nominal']) ?></td>
                                <td>LUNAS</td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" style="text-align: center;">Belum ada data kas</td>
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
