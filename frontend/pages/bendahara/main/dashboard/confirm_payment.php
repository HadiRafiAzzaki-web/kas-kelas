<?php
require __DIR__ . '/../../../../../backend/auth.php';
include __DIR__ . '/../../../../../backend/connection.php';
include __DIR__ . '/../../../../../backend/auth/getUserData.php';
include __DIR__ . '/../../../../../backend/queries/bendahara/confirm_payment_query.php';
include __DIR__ . '/../../../utils/numberFormat.php';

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
    <title>Confirm Payment</title>
    <link rel="stylesheet" href="../../styles/confirm_payment.css">
    <link rel="stylesheet" href="../../styles/header.css">
    <link rel="stylesheet" href="../../styles/logout_modal.css">
    <link rel="stylesheet" href="../../styles/sidebar.css">
    <link rel="stylesheet" href="../../styles/noData.css">
</head>

<body>
    <main class="container">
        <?php include __DIR__ . '/../../../components/sidebar.php' ?>
        <section class="dashboard">
            <?php include __DIR__ . '/../../../components/header.php' ?>
            <nav class="tabs">
                <?php foreach ($tabs as $tab => $label): ?>
                    <a href="?status=<?php echo urlencode($tab) ?>" class="tab <?php echo $status === $tab ? 'tab-active' : '' ?>">
                        <?php echo $label ?> <span class="tab-count"><?php echo $counts[$tab] ?></span>
                    </a>
                <?php endforeach; ?>
            </nav>

            <?php if (mysqli_num_rows($payments) === 0): ?>
                <h2>Belum ada data</h2>
            <?php else: ?>
                <table class="payments-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Nama</th>
                            <th>Metode</th>
                            <th>Nominal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($p = mysqli_fetch_assoc($payments)): ?>
                            <tr>
                                <td><?php echo $p['paid_at'] ?></td>
                                <td><?php echo $p['user_name'] ?></td>
                                <td><?php echo $p['method'] === 'qris' ? 'QRIS' : 'Transfer' ?></td>
                                <td><?php echo rupiah($p['nominal']) ?></td>
                                <td>
                                    <a href="./review_payment.php?id=<?php echo urlencode($p['id']) ?>"><?php echo $p['status'] === 'pending' ? 'Periksa' : 'Detail' ?></a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
        <?php include __DIR__ . '/../../../components/modalLogout.php' ?>
    </main>
    <script src="../../scripts/logout_modal.js"></script>
</body>

</html>