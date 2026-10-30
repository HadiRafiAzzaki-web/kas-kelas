<?php
include_once __DIR__ . '/../../../../../backend/connection.php';
require __DIR__ . '/../../../../../backend/auth.php';

$idUser = $_SESSION['id'];
$query = mysqli_query($connection, "select * from users where id = '$idUser'");
$data = mysqli_fetch_assoc($query);

$class = $data['class_name'];

$queryStudents = mysqli_query($connection, "select * from users where role = 'siswa' and class_name = '$class' order by name asc");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students</title>
    <link rel="stylesheet" href="../../styles/students.css">
    <link rel="stylesheet" href="../../styles/header.css">
    <link rel="stylesheet" href="../../styles/sidebar.css">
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
            <div class="filter-group">
                <input type="text" name="search" placeholder="Cari Nama Siswa" id="searchStudent" class="search-student">
                <select name="filter" id="statusFilter" class="filter-student">
                    <option value="">Semua</option>
                    <option value="lunas">Lunas</option>
                    <option value="belum_lunas">Belum Lunas</option>
                </select>
            </div>
            <table border="1" id="studentTable">
                <thead>
                    <tr>
                        <th>ABSEN</th>
                        <th>NAMA</th>
                        <th>STATUS KAS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    date_default_timezone_set("Asia/Jakarta");

                    while ($student = mysqli_fetch_assoc($queryStudents)) {
                        $studentId = $student['id'];

                        $queryKasStatus = mysqli_query($connection, "select date from kas where user_id = '$studentId' order by date desc limit 1");
                        $kasStatus = mysqli_fetch_assoc($queryKasStatus);
                        $status = '';

                        if ($kasStatus) {
                            $lastDate = $kasStatus['date'];

                            $lastTime = strtotime($lastDate);
                            $now = time();

                            $secondsDifference = $now - $lastTime;
                            $daysDifference = $secondsDifference / 86400;

                            if ($daysDifference > 7) {
                                $status = "belum_lunas";
                            } else {
                                $status = "lunas";
                            }
                        } else {
                            $status = "belum_lunas";
                        }

                    ?>
                        <tr>
                            <td><?php echo $no++ ?></td>
                            <td><?php echo $student['name'] ?></td>
                            <td data-status=<?php echo $status ?>><?php echo ucwords(str_replace("_", " ", $status)) ?></td>
                            <td>Detail</td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </section>
    </main>
    <script src="../../scripts/filterStudent.js"></script>
</body>

</html>