<?php
include_once __DIR__ . '/../../../../../backend/connection.php';
require __DIR__ . '/../../../../../backend/auth.php';

$idUser = $_SESSION['id'];
$query = mysqli_query($connection, "select * from users where id = '$idUser'");
$data = mysqli_fetch_assoc($query);

$queryExpenditure = mysqli_query($connection, "select kas.*, users.name as user_name from kas left join users on kas.user_id = users.id where kas.category = 'expenditure'");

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
    <link rel="stylesheet" href="../../styles/expenditure.css">
</head>

<body>
    <main class="container">
        <section class="sidebar">
            <div class="profile">
                <?php if ($data['img_profile'] !== null) {
                ?>
                    <img src="<?php echo $data['img_profile'] ?>" alt="Photo Profile" class="profile-img">
                <?php
                } else {
                ?>
                    <img src="../../assets/logos/person.svg" alt="Photo Profile" class="profile-img">
                <?php
                }
                ?>
                <div class="profile-name">
                    <p><?php echo $data['name']; ?></p>
                </div>
                <div class="profile-role">
                    <p><?php echo $data['role']; ?></p>
                </div>
            </div>
            <a href="/kas-kelas/backend/auth/logout.php" onclick="return confirm('Apakah Anda yakin ingin keluar?');" class="logout">Logout</a>
        </section>
        <section class="dashboard">
            <header>
                <nav>
                    <a href="dashboard.php">Dashboard</a>
                    <a href="students.php">Siswa</a>
                    <a href="income.php">Pemasukan</a>
                    <a href="expenditure.php">Pengeluaran</a>
                    <a href="">Laporan</a>
                </nav>
                <div class="header-submenu">
                    <div class="setting">
                        <img src="../../assets/logos/setting.svg" alt="Setting" onclick="return confirm('Settings');">
                    </div>
                    <div class="header-profile">
                        <?php if ($data['img_profile'] !== null) {
                        ?>
                            <img src="<?php echo $data['img_profile'] ?>" alt="Profile" onclick="return confirm('Profile');">
                        <?php
                        } else {
                        ?>
                            <img src="../../assets/logos/person.svg" alt="Profile" onclick="return confirm('Profile');">
                        <?php
                        }
                        ?>
                    </div>
                </div>
            </header>
            <div class="submenu">
                <a href="">Tambah Pengeluaran</a>
                <select name="filter" id="monthFilter" class="filter-kas">
                    <?php foreach ($months as $month) : ?>
                        <option value="<?php echo $month['value'] ?>"><?php echo $month['month'] ?></option>
                    <?php endforeach ?>
                </select>
            </div>
            <table border="1" id="expendTable">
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
                    date_default_timezone_set("Asia/Jakarta");

                    while ($kasExpend = mysqli_fetch_assoc($queryExpenditure)) {
                    ?>
                        <tr>
                            <td><?php echo $kasExpend['date'] ?></td>
                            <td><?php echo $kasExpend['user_name'] ?></td>
                            <td>Rp. <?php echo number_format((float) $kasExpend['nominal'], 0, ',', '.') ?></td>
                            <td>Detail</td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </section>
    </main>
    <script src="../../scripts/filterExpend.js"></script>
</body>

</html>