<?php
require __DIR__ . '/../../../../../backend/auth.php';
include_once __DIR__ . '/../../../../../backend/connection.php';
include __DIR__ . '/../../../../../backend/auth/getUserData.php';
include __DIR__ . '/../../../utils/numberFormat.php';
include __DIR__ . '/../../../../../backend/queries/bendahara/dashboard_query.php';

if ($data['role'] !== 'bendahara') {
    header("Location: /kas-kelas/frontend/pages/auth/sign_in.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Bendahara</title>
    <link rel="stylesheet" href="../../styles/sidebar.css">
    <link rel="stylesheet" href="../../styles/header.css">
    <link rel="stylesheet" href="../../styles/dashboard.css">
    <link rel="stylesheet" href="../../styles/logout_modal.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    <main class="container">
        <?php include __DIR__ . '/../../../components/sidebar.php' ?>
        <section class="dashboard">
            <?php include __DIR__ . '/../../../components/header.php' ?>
            <div class="card-group">
                <div class="card">
                    <h4>Saldo Kas Saat Ini</h4>
                    <p><?php echo rupiah($balanceData) ?></p>
                </div>
                <div class="card">
                    <h4>Pemasukan Bulan Ini</h4>
                    <p><?php echo rupiah($incomeData) ?></p>
                </div>
                <div class="card">
                    <h4>Pengeluaran Bulan Ini</h4>
                    <p><?php echo rupiah($expendData) ?></p>
                </div>
                <div class="card">
                    <h4>Jumlah Siswa</h4>
                    <p><?php echo $countStudents ?></p>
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
                    <?php if (mysqli_num_rows($queryKas) > 0): ?>
                        <?php while ($kas = mysqli_fetch_assoc($queryKas)): ?>
                            <tr>
                                <td><?php echo $kas['date'] ?></td>
                                <td><?php echo $kas['description'] ?></td>
                                <td><?php echo $kas['category'] ?></td>
                                <td><?php echo rupiah($kas['nominal']) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <?php include __DIR__ . '/../../../components/noData.php' ?>
                    <?php endif; ?>
                </tbody>
            </table>
            <?php include __DIR__ . '/../../../components/modalLogout.php' ?>
        </section>
    </main>
    <script src="../../scripts/logout_modal.js"></script>
</body>

</html>