<?php
include_once __DIR__ . '/../../../../../backend/connection.php';
require __DIR__ . '/../../../../../backend/auth.php';
include __DIR__ . '/../../../../../backend/auth/getUserData.php';
include __DIR__ . '/../../../utils/numberFormat.php';
include __DIR__ . '/../../../../../backend/queries/siswa/riwayat_query.php';

if ($data['role'] !== 'siswa') {
    header("Location: /kas-kelas/frontend/pages/auth/sign_in.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Kas Siswa</title>
    <link rel="stylesheet" href="../../styles/sidebar.css">
    <link rel="stylesheet" href="../../styles/header.css">
    <link rel="stylesheet" href="../../styles/index.css">
    <link rel="stylesheet" href="../../styles/logout_modal.css">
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
