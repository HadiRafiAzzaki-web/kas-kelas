<?php
include_once __DIR__ . '/../../../../../backend/connection.php';
require __DIR__ . '/../../../../../backend/auth.php';
include __DIR__ . '/../../../../../backend/auth/getUserData.php';
include __DIR__ . '/../../../utils/numberFormat.php';
include __DIR__ . '/../../../../../backend/queries/siswa/laporan_query.php';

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
    <title>Laporan Kas Siswa</title>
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
            <form method="GET" style="padding: 0 24px; margin-bottom: 16px; display: flex; align-items: center; gap: 10px; font-weight: 700; color: #701a75;">
                <span>PERIODE :</span>
                <select name="awal" onchange="this.form.submit()" style="padding: 8px 16px; border-radius: 8px; border: 1px solid #f0abfc; background: #ffffff; color: #86198f; font-weight: 600;">
                    <option value="">Pilih Bulan</option>
                    <?php foreach ($daftarBulan as $num => $nama): ?>
                        <option value="<?= $num ?>" <?= $bulanAwal == $num ? 'selected' : '' ?>><?= $nama ?></option>
                    <?php endforeach; ?>
                </select>
                <span>S/D</span>
                <select name="akhir" onchange="this.form.submit()" style="padding: 8px 16px; border-radius: 8px; border: 1px solid #f0abfc; background: #ffffff; color: #86198f; font-weight: 600;">
                    <option value="">Pilih Bulan</option>
                    <?php foreach ($daftarBulan as $num => $nama): ?>
                        <option value="<?= $num ?>" <?= $bulanAkhir == $num ? 'selected' : '' ?>><?= $nama ?></option>
                    <?php endforeach; ?>
                </select>
            </form>
            <div class="card-group" style="grid-template-columns: repeat(3, 1fr);">
                <div class="card">
                    <h4>Total Pembayaran</h4>
                    <p><?php echo rupiah($totalBayar) ?></p>
                </div>
                <div class="card">
                    <h4>Total Transaksi</h4>
                    <p><?php echo $totalTransaksi ?> Transaksi</p>
                </div>
                <div class="card">
                    <h4>Belum Bayar</h4>
                    <p>Tidak ada</p>
                </div>
            </div>
            <div style="width: calc(100% - 48px); margin: 0 24px; background: #ffffff; padding: 20px; border-radius: 12px; box-shadow: 0 2px 10px rgba(134, 25, 143, 0.06);">
                <h4 style="margin-bottom: 16px; color: #701a75;">Grafik Pembayaran Kas</h4>
                <div style="display: flex; align-items: flex-end; justify-content: space-between; height: 150px; padding: 10px 20px 0 20px; border-bottom: 2px solid #f5d0fe; border-left: 2px solid #f5d0fe;">
                    <?php foreach ($bulanGrafik as $nomorBulan => $namaSingkat): 
                        $nominal = $dataBatang[$nomorBulan];
                        
                        if ($nominal > 0) {
                            $tinggiPx = (sqrt($nominal) / sqrt($nilaiMax)) * 110 + 15;
                        } else {
                            $tinggiPx = 6;
                        }
                    ?>
                        <div style="text-align: center;" title="<?php echo rupiah($nominal); ?>">
                            <div style="width: 24px; height: <?php echo round($tinggiPx); ?>px; background: linear-gradient(180deg, #f43f5e, #f472b6); border-radius: 4px 4px 0 0; margin: 0 auto;"></div>
                            <small><?php echo $namaSingkat; ?></small>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php include __DIR__ . '/../../../components/modalLogout.php' ?>
        </section>
    </main>
    <script src="../../scripts/logout_modal.js"></script>
</body>

</html>
