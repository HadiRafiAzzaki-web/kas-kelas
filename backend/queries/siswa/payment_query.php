<?php
/** @var mysqli $connection */

$userId = $data['id'] ?? $user['id'] ?? $_SESSION['id'] ?? $_SESSION['user_id'] ?? 0;
$pesanSukses = '';
$pesanError  = '';

if (isset($_POST['kirim_pembayaran'])) {
    $nominal     = $_POST['nominal'];
    $method      = $_POST['method'];
    $paid_at     = $_POST['paid_at'];
    $description = mysqli_real_escape_string($connection, $_POST['description']);

    $namaFile     = $_FILES['proof']['name'];
    $tmpFile      = $_FILES['proof']['tmp_name'];
    $ekstensi     = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
    $namaBaru     = 'bukti_' . $userId . '_' . time() . '.' . $ekstensi;
    $folderTujuan = __DIR__ . '/../../../uploads/proofs/';

    if (!is_dir($folderTujuan)) {
        mkdir($folderTujuan, 0777, true);
    }

    if (in_array($ekstensi, ['jpg', 'jpeg', 'png'])) {
        if (move_uploaded_file($tmpFile, $folderTujuan . $namaBaru)) {
            $queryInsert = "INSERT INTO payments (user_id, nominal, method, proof, description, paid_at, status) 
                            VALUES ('$userId', '$nominal', '$method', '$namaBaru', '$description', '$paid_at', 'pending')";
            if (mysqli_query($connection, $queryInsert)) {
                $pesanSukses = "Bukti pembayaran berhasil dikirim! Menunggu persetujuan Bendahara.";
            } else {
                $pesanError = "Gagal menyimpan data ke database.";
            }
        } else {
            $pesanError = "Gagal mengunggah foto bukti pembayaran.";
        }
    } else {
        $pesanError = "Format file harus JPG, JPEG, atau PNG.";
    }
}

$qRiwayatPayment = mysqli_query($connection, "SELECT * FROM payments WHERE user_id = '$userId' ORDER BY created_at DESC");
?>
