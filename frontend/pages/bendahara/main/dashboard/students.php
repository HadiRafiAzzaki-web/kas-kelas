<?php
include_once __DIR__ . '/../../../../../backend/connection.php';
require __DIR__ . '/../../../../../backend/auth.php';
include __DIR__ . '/../../../../../backend/auth/getUserData.php';

if ($data['role'] !== 'bendahara') {
    header("Location: /kas-kelas/frontend/pages/auth/sign_in.php");
    exit();
}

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
    <link rel="stylesheet" href="../../styles/logout_modal.css">
</head>

<body>
    <main class="container">
        <?php include __DIR__ . '/../../../components/sidebar.php' ?>
        <section class="dashboard">
            <?php include __DIR__ . '/../../../components/header.php' ?>
            <div class="filter-group">
                <input type="text" name="search" placeholder="Cari Nama Siswa" id="searchStudent" class="search-student">
                <select name="filter" id="statusFilter" class="filter-student">
                    <option value="">Semua</option>
                    <option value="lunas">Lunas</option>
                    <option value="belum_lunas">Belum Lunas</option>
                </select>
            </div>
            <table id="studentTable">
                <thead>
                    <tr>
                        <th>Absen</th>
                        <th>Nama</th>
                        <th>Status Kas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($queryStudents) > 0): ?>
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
                    <?php else: ?>
                        <tr>
                            <td colspan="4">Belum ada siswa</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <?php include __DIR__ . '/../../../components/modalLogout.php' ?>
        </section>
    </main>
    <script src="../../scripts/filterStudent.js"></script>
    <script src="../../scripts/logout_modal.js"></script>
</body>

</html>