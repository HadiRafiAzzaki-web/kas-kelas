<?php
require __DIR__ . '/../../auth.php';
include __DIR__ . '/../../connection.php';
include __DIR__ . '/../../auth/getUserData.php';

$id          = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$date        = trim($_POST['date'] ?? '');
$nominal     = filter_var($_POST['nominal'] ?? '', FILTER_VALIDATE_INT);
$description = trim($_POST['description'] ?? '');

if (!$id) {
    http_response_code(400);
    exit('Invalid ID');
}

$editPage   = '/kas-kelas/frontend/pages/bendahara/main/dashboard/edit_detail.php?id=' . urlencode($id);
$detailPage = '/kas-kelas/frontend/pages/bendahara/main/dashboard/detail_payment.php';

$stmt = mysqli_prepare($connection, 'select category from kas where id = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$row) {
    http_response_code(404);
    exit('Transaksi tidak ditemukan');
}

$stmtUpdate = mysqli_prepare($connection, 'update kas set date = ?, nominal = ?, description = ? where id = ?');
mysqli_stmt_bind_param($stmtUpdate, 'sisi', $date, $nominal, $description, $id);

if (mysqli_stmt_execute($stmtUpdate)) {
    header('Location: ' . $detailPage . '?id=' . urlencode($id) . '&type=' . urlencode($row['category']));
    exit();
}

$_SESSION['error_edit'] = 'Gagal menyimpan perubahan';
header("Location: $editPage");
exit();