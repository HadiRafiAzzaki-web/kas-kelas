<?php
require __DIR__ . '/../../../../../backend/auth.php';
include_once __DIR__ . '/../../../../../backend/connection.php';
include __DIR__ . '/../../../../../backend/auth/getUserData.php';
include __DIR__ . '/../../../../../backend/queries/bendahara/expenditure_query.php';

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
    <link rel="stylesheet" href="../../styles/sidebar.css">
    <link rel="stylesheet" href="../../styles/expenditure.css">
    <link rel="stylesheet" href="../../styles/logout_modal.css">
    <link rel="stylesheet" href="../../styles/modal.css">
    <link rel="stylesheet" href="../../styles/noData.css">
</head>

<body>
    <main class="container">
        <?php include __DIR__ . '/../../../components/sidebar.php' ?>
        <section class="dashboard">
            <?php include __DIR__ . '/../../../components/header.php' ?>
            <?php if ($checkQueryExist > 0): ?>
                <div class="submenu">
                    <button type="button" class="open-modal">Tambah Pengeluaran</button>
                    <select name="filter" id="monthFilter" class="filter-kas">
                        <?php foreach ($months as $month) : ?>
                            <option value="<?php echo $month['value'] ?>"><?php echo $month['month'] ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
                <table id="expendTable">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Nama</th>
                            <th>Nominal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        include __DIR__ . '/../../../utils/numberFormat.php';
                        date_default_timezone_set("Asia/Jakarta");
                        while ($kasExpend = mysqli_fetch_assoc($queryExpenditure)) {
                            $id = $kasExpend['id'];
                        ?>
                            <tr>
                                <td><?php echo $kasExpend['date'] ?></td>
                                <td><?php echo $kasExpend['user_name'] ?></td>
                                <td><?php echo rupiah($kasExpend['nominal']) ?></td>
                                <td><a href="./detail_payment.php?id=<?php echo urlencode($id) ?>&type=expend">Detail</a></td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            <?php else: ?>
                <?php include __DIR__ . '/../../../components/noData.php' ?>
            <?php endif; ?>
            <?php include __DIR__ . '/../../../components/modal.php' ?>
            <?php include __DIR__ . '/../../../components/modalLogout.php' ?>
        </section>
    </main>
    <script src="../../scripts/filterExpend.js"></script>
    <script src="../../scripts/logout_modal.js"></script>
    <script src="../../scripts/modal.js"></script>
</body>

</html>