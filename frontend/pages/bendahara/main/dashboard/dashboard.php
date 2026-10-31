<?php
include_once __DIR__ . '/../../../../../backend/connection.php';
require __DIR__ . '/../../../../../backend/auth.php';
include __DIR__ . '/../../../../../backend/auth/getUserData.php';

$class = $data['class_name'];

$queryStudents = mysqli_query($connection, "Select * from users where class_name = '$class'");
$countStudents = mysqli_num_rows($queryStudents);

$queryKas = mysqli_query($connection, "select * from kas");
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
        <?php include __DIR__ . '/../../components/sidebar.php' ?>
        <section class="dashboard">
            <?php include __DIR__ . '/../../components/header.php' ?>
            <div class="card-group">
                <div class="card">
                    <h3>SALDO KAS SAAT INI</h3>
                    <p>Rp. 2.000.000</p>
                </div>
                <div class="card">
                    <h3>PEMASUKAN BULAN INI</h3>
                    <p>Rp. 2.000.000</p>
                </div>
                <div class="card">
                    <h3>PENGELUARAN BULAN INI</h3>
                    <p>Rp. 2.000.000</p>
                </div>
                <div class="card">
                    <h3>JUMLAH SISWA</h3>
                    <p><?php echo $countStudents ?></p>
                </div>
            </div>
            <table border="1">
                <tr>
                    <th>TANGGAL</th>
                    <th>KETERANGAN</th>
                    <th>JENIS</th>
                    <th>NOMINAL</th>
                </tr>
                <?php
                $no = 1;

                while ($kas = mysqli_fetch_assoc($queryKas)) {
                ?>
                    <tr>
                        <td><?php echo $kas['date'] ?></td>
                        <td><?php echo $kas['description'] ?></td>
                        <td><?php echo $kas['category'] ?></td>
                        <td>Rp. <?php echo $kas['nominal'] ?></td>
                    </tr>
                <?php
                }
                ?>
            </table>
            <?php include __DIR__ . '../../../components/modalLogout.php' ?>
        </section>
    </main>
    <script src="../../scripts/logout_modal.js"></script>
</body>

</html>