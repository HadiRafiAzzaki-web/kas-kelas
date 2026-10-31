<?php
include_once __DIR__ . '/../../../../../backend/connection.php';
require __DIR__ . '/../../../../../backend/auth.php';
include __DIR__ . '/../../../../../backend/auth/getUserData.php';

$queryIncome = mysqli_query($connection, "select kas.*, users.name as user_name from kas left join users on kas.user_id = users.id where kas.category = 'income'");
$checkQueryExist = mysqli_num_rows($queryIncome);
$transactionType = 'income';

$months = [
    [
        "month" => "All",
        "value" => "",
    ],
    [
        "month" => "January",
        "value" => "january",
    ],
    [
        "month" => "February",
        "value" => "february",
    ],
    [
        "month" => "March",
        "value" => "march",
    ],
    [
        "month" => "April",
        "value" => "april",
    ],
    [
        "month" => "May",
        "value" => "may",
    ],
    [
        "month" => "June",
        "value" => "june",
    ],
    [
        "month" => "July",
        "value" => "july",
    ],
    [
        "month" => "August",
        "value" => "august",
    ],
    [
        "month" => "September",
        "value" => "september",
    ],
    [
        "month" => "October",
        "value" => "october",
    ],
    [
        "month" => "November",
        "value" => "november",
    ],
    [
        "month" => "December",
        "value" => "december",
    ],
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../../styles/header.css">
    <link rel="stylesheet" href="../../styles/sidebar.css">
    <link rel="stylesheet" href="../../styles/income.css">
    <link rel="stylesheet" href="../../styles/modal.css">
    <link rel="stylesheet" href="../../styles/logout_modal.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    <main class="container">
        <?php include __DIR__ . '/../../components/sidebar.php' ?>
        <section class="dashboard">
            <?php include __DIR__ . '/../../components/header.php' ?>
            <?php if ($checkQueryExist > 0): ?>
                <div class="submenu">
                    <button type="button" class="open-modal">Tambah Pemasukan</button>
                    <select name="filter" id="monthFilter" class="filter-kas">
                        <?php foreach ($months as $month) : ?>
                            <option value="<?php echo $month['value'] ?>"><?php echo $month['month'] ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
                <table border="1" id="incomeTable">
                    <thead>
                        <tr>
                            <th>TANGGAL</th>
                            <th>NAMA</th>
                            <th>NOMINAL</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($kasIncome = mysqli_fetch_assoc($queryIncome)) {
                        ?>
                            <tr>
                                <td><?php echo $kasIncome['date'] ?></td>
                                <td><?php echo $kasIncome['user_name'] ?></td>
                                <td>Rp. <?php echo number_format((float) $kasIncome['nominal'], 0, ',', '.') ?></td>
                                <td>Detail</td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            <?php else: ?>
                <?php include __DIR__ . '/../../components/noData.php' ?>
            <?php endif; ?>
            <?php include __DIR__ . '/../../components/modal.php'; ?>
            <?php include __DIR__ . '/../../components/modalLogout.php'; ?>
        </section>
    </main>
    <script src="../../scripts/filterIncome.js"></script>
    <script src="../../scripts/modal.js"></script>
    <script src="../../scripts/logout_modal.js"></script>
</body>

</html>