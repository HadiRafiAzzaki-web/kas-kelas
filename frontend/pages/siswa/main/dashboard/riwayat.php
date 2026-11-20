<?php
include_once __DIR__ . '/../../../../../backend/connection.php';
require __DIR__ . '/../../../../../backend/auth.php';
include __DIR__ . '/../../../../../backend/auth/getUserData.php';

if (!function_exists('rupiah')) {
    function rupiah($angka) {
        return "Rp. " . number_format((float)$angka, 0, ',', '.');
    }
}

$namaUser = mysqli_real_escape_string($connection, $data['name'] ?? '');
$bulanPilih = isset($_GET['bulan']) ? mysqli_real_escape_string($connection, $_GET['bulan']) : '';

$sql = "SELECT * FROM kas WHERE category = 'income' AND description LIKE '%$namaUser%'";
if ($bulanPilih !== '') {
    $sql .= " AND MONTH(date) = '$bulanPilih'";
}
$sql .= " ORDER BY date ASC";
$queryKas = mysqli_query($connection, $sql);

$daftarBulan = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Kas Siswa</title>
    <link rel="stylesheet" href="../../styles/sidebar.css?v=3">
    <link rel="stylesheet" href="../../styles/header.css?v=3">
    <link rel="stylesheet" href="../../styles/index.css?v=3">
    <link rel="stylesheet" href="../../styles/logout_modal.css">
    <link rel="stylesheet" href="https://jsdelivr.net">
</head>

<body>
    <main class="container">
        <?php include __DIR__ . '/../../../components/sidebar.php' ?>
        <section class="dashboard">
            <?php include __DIR__ . '/../../../components/header.php' ?>
            <form method="GET" style="padding: 0 24px; margin-bottom: 16px;">
                <select name="bulan" onchange="this.form.submit()" style="padding: 8px 16px; border-radius: 8px; border: 1px solid #f0abfc; background: #ffffff; color: #86198f; font-weight: 600;">
                    <option value="">Bulan</option>
                    <?php foreach ($daftarBulan as $num => $nama): ?>
                        <option value="<?= $num ?>" <?= $bulanPilih == $num ? 'selected' : '' ?>><?= $nama ?></option>
                    <?php endforeach; ?>
                </select>
            </form>
            <table>
                <thead>
                    <tr>
                        <th>TANGGAL</th>
                        <th>KETERANGAN</th>
                        <th>JENIS</th>
                        <th>JUMLAH</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($queryKas && mysqli_num_rows($queryKas) > 0): ?>
                        <?php while ($kas = mysqli_fetch_assoc($queryKas)): ?>
                            <tr>
                                <td><?php echo date('d/m/Y', strtotime($kas['date'])) ?></td>
                                <td><?php echo $kas['description'] ?></td>
                                <td>PEMASUKAN</td>
                                <td><?php echo rupiah($kas['nominal']) ?></td>
                                <td>LUNAS</td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center;">Belum ada riwayat transaksi</td>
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
