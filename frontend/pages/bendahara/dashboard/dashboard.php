<?php
include_once __DIR__ . '/../../../../backend/connection.php';
session_start();

$idUser = $_SESSION['id'];
$query = mysqli_query($connection, "select * from users where id = '$idUser'");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Bendahara</title>
    <link rel="stylesheet" href="../styles/sidebar.css">
    <link rel="stylesheet" href="../styles/header.css">
    <link rel="stylesheet" href="../styles/dashboard.css">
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
                    <img src="../assets/logos/person.svg" alt="Photo Profile" class="profile-img">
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
            <a href="../../../../backend/auth/logout.php" onclick="return confirm('Apakah Anda yakin ingin keluar?');" class="logout">Logout</a>
        </section>
        <section class="dashboard">
            <header>
                <nav>
                    <a href="dashboard.php">Dashboard</a>
                    <a href="students.php">Siswa</a>
                    <a href="">Pemasukan</a>
                    <a href="">Pengeluaran</a>
                    <a href="">Laporan</a>
                </nav>
                <div class="header-submenu">
                    <div class="setting">
                        <img src="../assets/logos/setting.svg" alt="Setting" onclick="return confirm('Settings');">
                    </div>
                    <div class="header-profile">
                        <?php if ($data['img_profile'] !== null) {
                        ?>
                            <img src="<?php echo $data['img_profile'] ?>" alt="Profile" onclick="return confirm('Profile');">
                        <?php
                        } else {
                        ?>
                            <img src="../assets/logos/person.svg" alt="Profile" onclick="return confirm('Profile');">
                        <?php
                        }
                        ?>
                    </div>
                </div>
            </header>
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
                    <p>27</p>
                </div>
            </div>
            <table border="1">
                <tr>
                    <th>TANGGAL</th>
                    <th>KETERANGAN</th>
                    <th>JENIS</th>
                    <th>NOMINAL</th>
                </tr>
                <tr>
                    <td>14/08/2026</td>
                    <td>Kas Minggu ke-1</td>
                    <td>Pemasukan</td>
                    <td>Rp. 30.000</td>
                </tr>
                <tr>
                    <td>14/08/2026</td>
                    <td>Kas Minggu ke-1</td>
                    <td>Pemasukan</td>
                    <td>Rp. 30.000</td>
                </tr>
                <tr>
                    <td>14/08/2026</td>
                    <td>Kas Minggu ke-1</td>
                    <td>Pemasukan</td>
                    <td>Rp. 30.000</td>
                </tr>
                <tr>
                    <td>14/08/2026</td>
                    <td>Kas Minggu ke-1</td>
                    <td>Pemasukan</td>
                    <td>Rp. 30.000</td>
                </tr>
                <tr>
                    <td>14/08/2026</td>
                    <td>Kas Minggu ke-1</td>
                    <td>Pemasukan</td>
                    <td>Rp. 30.000</td>
                </tr>
                <tr>
                    <td>14/08/2026</td>
                    <td>Kas Minggu ke-1</td>
                    <td>Pemasukan</td>
                    <td>Rp. 30.000</td>
                </tr>
                <tr>
                    <td>14/08/2026</td>
                    <td>Kas Minggu ke-1</td>
                    <td>Pemasukan</td>
                    <td>Rp. 30.000</td>
                </tr>
                <tr>
                    <td>14/08/2026</td>
                    <td>Kas Minggu ke-1</td>
                    <td>Pemasukan</td>
                    <td>Rp. 30.000</td>
                </tr>
                <tr>
                    <td>14/08/2026</td>
                    <td>Kas Minggu ke-1</td>
                    <td>Pemasukan</td>
                    <td>Rp. 30.000</td>
                </tr>
                <tr>
                    <td>14/08/2026</td>
                    <td>Kas Minggu ke-1</td>
                    <td>Pemasukan</td>
                    <td>Rp. 30.000</td>
                </tr>
                <tr>
                    <td>14/08/2026</td>
                    <td>Kas Minggu ke-1</td>
                    <td>Pemasukan</td>
                    <td>Rp. 30.000</td>
                </tr>
                <tr>
                    <td>14/08/2026</td>
                    <td>Kas Minggu ke-1</td>
                    <td>Pemasukan</td>
                    <td>Rp. 30.000</td>
                </tr>
                <tr>
                    <td>14/08/2026</td>
                    <td>Kas Minggu ke-1</td>
                    <td>Pemasukan</td>
                    <td>Rp. 30.000</td>
                </tr>
                <tr>
                    <td>14/08/2026</td>
                    <td>Kas Minggu ke-1</td>
                    <td>Pemasukan</td>
                    <td>Rp. 30.000</td>
                </tr>
                <tr>
                    <td>14/08/2026</td>
                    <td>Kas Minggu ke-1</td>
                    <td>Pemasukan</td>
                    <td>Rp. 30.000</td>
                </tr>
                <tr>
                    <td>14/08/2026</td>
                    <td>Kas Minggu ke-1</td>
                    <td>Pemasukan</td>
                    <td>Rp. 30.000</td>
                </tr>
                <tr>
                    <td>14/08/2026</td>
                    <td>Kas Minggu ke-1</td>
                    <td>Pemasukan</td>
                    <td>Rp. 30.000</td>
                </tr>
                <tr>
                    <td>14/08/2026</td>
                    <td>Kas Minggu ke-1</td>
                    <td>Pemasukan</td>
                    <td>Rp. 30.000</td>
                </tr>
                <tr>
                    <td>14/08/2026</td>
                    <td>Kas Minggu ke-1</td>
                    <td>Pemasukan</td>
                    <td>Rp. 30.000</td>
                </tr>
            </table>
        </section>
    </main>
</body>

</html>