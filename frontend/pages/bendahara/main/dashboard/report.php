<?php
include __DIR__ . '/../../../../../backend/connection.php';
require __DIR__ . '/../../../../../backend/auth.php';
include __DIR__ . '/../../../../../backend/auth/getUserData.php';
include __DIR__ . '/../../../utils/numberFormat.php';
include __DIR__ . '/../../../../../backend/queries/bendahara/report_query.php';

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
    <title>Document</title>
    <link rel="stylesheet" href="../../styles/header.css">
    <link rel="stylesheet" href="../../styles/logout_modal.css">
    <link rel="stylesheet" href="../../styles/sidebar.css">
    <link rel="stylesheet" href="../../styles/report.css">
</head>

<body>
    <main class="container">
        <?php include __DIR__ . '/../../../components/sidebar.php' ?>
        <section class="dashboard">
            <?php include __DIR__ . '/../../../components/header.php' ?>
            <h3>LAPORAN KEUANGAN</h3>
            <p>Kelas <?php echo $class ?></p>
            <form method="GET">
                <input type="month" name="period" value="<?php echo $period ?>" onchange="this.form.submit()">
            </form>
            <div class="report-cards">
                <div class="card">
                    <h4>Total Masuk</h4>
                    <p><?php echo rupiah($in) ?></p>
                </div>
                <div class="card">
                    <h4>Total Keluar</h4>
                    <p><?php echo rupiah($out) ?></p>
                </div>
                <div class="card">
                    <h4>Saldo Sekarang</h4>
                    <p><?php echo rupiah($balance) ?></p>
                </div>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama</th>
                        <th>Keterangan</th>
                        <th>Pemasukan</th>
                        <th>Pengeluaran</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($transactions) > 0): ?>
                        <?php while ($transaction = mysqli_fetch_assoc($transactions)): ?>
                            <tr>
                                <td><?php echo date('d/m/Y', strtotime($transaction['date'])) ?></td>
                                <td><?php echo $transaction['user_name'] ?></td>
                                <td><?php echo $transaction['description'] ?></td>
                                <td><?php echo $transaction['category'] === 'income' ? rupiah($transaction['nominal']) : '-' ?></td>
                                <td><?php echo $transaction['category'] === 'expend' ? rupiah($transaction['nominal']) : '-' ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4">Belum ada transaksi</td>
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