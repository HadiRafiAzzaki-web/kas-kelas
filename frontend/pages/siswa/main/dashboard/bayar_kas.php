<?php
include_once __DIR__ . '/../../../../../backend/connection.php';
require __DIR__ . '/../../../../../backend/auth.php';
include __DIR__ . '/../../../../../backend/auth/getUserData.php';
include __DIR__ . '/../../../utils/numberFormat.php';
include __DIR__ . '/../../../../../backend/queries/siswa/payment_query.php';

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
    <title>Bayar Kas - Transfer & QRIS</title>
    <link rel="stylesheet" href="../../styles/sidebar.css">
    <link rel="stylesheet" href="../../styles/header.css">
    <link rel="stylesheet" href="../../styles/index.css">
    <link rel="stylesheet" href="../../styles/bayar_kas.css">
    <link rel="stylesheet" href="../../styles/logout_modal.css">
</head>

<body>
    <main class="container">
        <?php include __DIR__ . '/../../../components/sidebar.php' ?>
        <section class="dashboard">
            <?php include __DIR__ . '/../../../components/header.php' ?>

            <div class="wadah-transfer">
                <div class="kartu-form">
                    <h3>Konfirmasi Pembayaran Kas</h3>
                    
                    <div class="info-rekening">
                        <p><strong>Transfer Bank (BCA):</strong> 1234-5678-90 a.n Siti Rahma (Bendahara)</p>
                        <p><strong>E-Wallet (DANA / GoPay):</strong> 0812-3456-7890 a.n Siti Rahma</p>
                    </div>

                    <?php if ($pesanSukses): ?>
                        <div class="alert-sukses"><?php echo $pesanSukses; ?></div>
                    <?php endif; ?>
                    <?php if ($pesanError): ?>
                        <div class="alert-error"><?php echo $pesanError; ?></div>
                    <?php endif; ?>

                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="grup-input">
                            <label>Nominal Bayar (Rp)</label>
                            <input type="number" name="nominal" placeholder="Contoh: 10000" required>
                        </div>

                        <div class="grup-input">
                            <label>Metode Pembayaran</label>
                            <select name="method" required>
                                <option value="transfer">Transfer Bank / E-Wallet</option>
                                <option value="qris">QRIS</option>
                            </select>
                        </div>

                        <div class="grup-input">
                            <label>Tanggal Transfer</label>
                            <input type="date" name="paid_at" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>

                        <div class="grup-input">
                            <label>Keterangan</label>
                            <input type="text" name="description" placeholder="Contoh: Kas minggu ke-1" required>
                        </div>

                        <div class="grup-input">
                            <label>Upload Bukti Transfer (JPG/PNG)</label>
                            <input type="file" name="proof" accept=".jpg,.jpeg,.png" required>
                        </div>

                        <button type="submit" name="kirim_pembayaran" class="tombol-kirim">Kirim Bukti Pembayaran</button>
                    </form>
                </div>

                <div class="kartu-riwayat-transfer">
                    <h3>Status Pengajuan Transfer Saya</h3>
                    <table class="tabel-transfer">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Metode</th>
                                <th>Nominal</th>
                                <th>Status</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($qRiwayatPayment)): ?>
                                <tr>
                                    <td><?php echo date('d/m/Y', strtotime($row['paid_at'])); ?></td>
                                    <td><?php echo strtoupper($row['method']); ?></td>
                                    <td><?php echo rupiah($row['nominal']); ?></td>
                                    <td>
                                        <span class="badge-<?php echo $row['status']; ?>">
                                            <?php echo strtoupper($row['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo $row['reject_reason'] ?? '-'; ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <?php include __DIR__ . '/../../../components/modalLogout.php' ?>
        </section>
    </main>
    <script src="../../scripts/logout_modal.js"></script>
</body>

</html>
