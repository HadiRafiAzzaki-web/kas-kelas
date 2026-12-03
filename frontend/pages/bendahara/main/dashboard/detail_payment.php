<?php
require __DIR__ . '/../../../../../backend/auth.php';
include __DIR__ . '/../../../../../backend/connection.php';
include __DIR__ . '/../../../utils/numberFormat.php';
include __DIR__ . '/../../../../../backend/auth/getUserData.php';
include __DIR__ . '/../../../../../backend/queries/bendahara/detail_payment_query.php';

if ($data['role'] !== 'bendahara') {
    header("Location: /kas-kelas/frontend/pages/auth/sign_in.php");
    exit();
}

$isIncome = $type === 'income';
$title = $isIncome ? 'Receipt of Fund' : 'Receipts of Expend';
$backLink = $isIncome ? './income.php' : './expenditure.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title . ' ' . $id ?></title>
    <link rel="stylesheet" href="../../styles/detail_payment.css">
    <link rel="stylesheet" href="../../styles/header.css">
    <link rel="stylesheet" href="../../styles/logout_modal.css">
    <link rel="stylesheet" href="../../styles/sidebar.css">
</head>

<body>
    <main class="container">
        <?php include __DIR__ . '/../../../components/sidebar.php' ?>
        <section class="dashboard">
            <?php include __DIR__ . '/../../../components/header.php' ?>
            <a href="./edit_detail.php?id=<?php echo urlencode($id) ?>" class="edit">Edit <?php echo $type === 'income' ? 'Pembayaran' : 'Pengeluaran' ?></a>
            <table>
                <tr>
                    <td><strong>ID <?php echo $type === 'income' ? 'Pembayaran' : 'Pengeluaran' ?>:</strong></td>
                    <td><?php echo $id ?></td>
                </tr>
                <tr>
                    <td><strong>Tanggal <?php echo $type === 'income' ? 'Pembayaran' : 'Pengeluaran' ?>:</strong></td>
                    <td><?php echo $transaction['date'] ?></td>
                </tr>
                <tr>
                    <td><strong>Nama <?php echo $type === 'income' ? 'Pembayaran' : 'Pengeluaran' ?>:</strong></td>
                    <td><?php echo $transaction['user_name'] ?></td>
                </tr>
                <tr>
                    <td><strong>Nominal:</strong></td>
                    <td><?php echo rupiah($transaction['nominal']) ?></td>
                </tr>
                <tr>
                    <td><strong>Deskripsi:</strong></td>
                    <td><?php echo $transaction['description'] ?></td>
                </tr>
            </table>
        </section>
        <?php include __DIR__ . '/../../../components/modalLogout.php' ?>
    </main>
    <script src="../../scripts/logout_modal.js"></script>
</body>

</html>