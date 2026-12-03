<?php
require __DIR__ . '/../../../../../backend/auth.php';
include __DIR__ . '/../../../../../backend/connection.php';
include __DIR__ . '/../../../../../backend/auth/getUserData.php';
include __DIR__ . '/../../../utils/numberFormat.php';
include __DIR__ . '/../../../../../backend/queries/bendahara/review_payment_query.php';

if ($data['role'] !== 'bendahara') {
    header("Location: /kas-kelas/frontend/pages/auth/sign_in.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Payment #<?php echo $id ?></title>
    <link rel="stylesheet" href="../../styles/header.css">
    <link rel="stylesheet" href="../../styles/logout_modal.css">
    <link rel="stylesheet" href="../../styles/sidebar.css">
    <link rel="stylesheet" href="../../styles/confirm_payment.css">
</head>

<body>
    <main class="container">
        <?php include __DIR__ . '/../../../components/sidebar.php' ?>
        <section class="dashboard">
            <?php include __DIR__ . '/../../../components/header.php' ?>
            <a href="<?php echo $listPage ?>" class="back-link">&larr; Kembali</a>
            <h2>Periksa Pembayaran #<?php echo $id ?></h2>
            <div class="review">
                <dl class="review-info">
                    <dt>Status</dt>
                    <dd><span class="badge badge--<?php echo $payment['status'] ?>"><?php echo $payment['status'] ?></span></dd>

                    <dt>Nama</dt>
                    <dd><?php echo $payment['user_name'] ?></dd>

                    <dt>Nominal</dt>
                    <dd><?php echo rupiah($payment['nominal']) ?></dd>

                    <dt>Metode</dt>
                    <dd><?php echo $payment['method'] === 'qris' ? 'QRIS' : 'Transfer' ?></dd>

                    <dt>Tanggal Bayar</dt>
                    <dd><?php echo $payment['paid_at'] ?></dd>

                    <dt>Deskripsi</dt>
                    <dd><?php echo $payment['description'] ?? '-' ?></dd>

                    <?php if (!$isPending): ?>
                        <dt>Diperiksa oleh</dt>
                        <dd><?php echo $payment['reviewer_name'] ?? '-' ?> <?php echo $payment['reviewed_at'] ?? '-' ?></dd>
                    <?php endif; ?>

                    <?php if ($payment['status'] === 'rejected'): ?>
                        <dt>Alasan ditolak</dt>
                        <dd><?php echo $payment['reject_reason'] ?? '-' ?></dd>
                    <?php endif; ?>

                    <?php if ($payment['status'] === 'approved' && $payment['kas_id']): ?>
                        <dt>Nota</dt>
                        <dd><a href="./detail_payment.php?id=<?php echo urlencode($payment['kas_id']) ?>&type=income">Lihat di kas</a></dd>
                    <?php endif; ?>
                    
                </dl>
                <figure class="proof">
                    <a href="<?php echo $proofUrl ?>" target="_blank" rel="noopener">
                        <img src="<?php echo $proofUrl ?>" alt="Bukti pembayaran dari <?php echo $payment['user_name'] ?>">
                    </a>
                    <figcaption>Klik gambar untuk memperbesar</figcaption>
                </figure>
            </div>
            <?php if ($isPending): ?>
                <div class="decision">
                    <form action="/kas-kelas/backend/controllers/bendahara/add_payment_controller.php" method="post" onsubmit="return confirm('Setujui pembayaran ini dan masukkan ke kas?')">
                        <input type="hidden" name="id" value="<?php echo $id ?>">
                        <input type="hidden" name="action" value="approved">
                        <button type="submit" class="btn btn--approve">Setujui</button>
                    </form>

                    <form action="/kas-kelas/backend/controllers/bendahara/add_payment_controller.php" method="post" class="reject-form">
                        <input type="hidden" name="id" value="<?php echo $id ?>">
                        <input type="hidden" name="action" value="rejected">
                        <label for="reason">Alasan penolakan</label>
                        <input type="text" id="reason" name="reason" maxlength="255" required placeholder="Contoh: Nominal tidak sesuai" required>
                        <button type="submit" class="btn btn--reject">Tolak</button>
                    </form>
                </div>
            <?php endif; ?>
        </section>
        <?php include __DIR__ . '/../../../components/modalLogout.php' ?>
    </main>
    <script src="../../scripts/logout_modal.js"></script>
</body>

</html>