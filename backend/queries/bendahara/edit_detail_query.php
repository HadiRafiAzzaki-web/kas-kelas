<?php
require __DIR__ . '/../../auth.php';
include __DIR__ . '/../../connection.php';
include __DIR__ . '/../../auth/getUserData.php';

//get data
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(400);
    exit('Invalid ID');
}

$stmt = mysqli_prepare($connection, "select kas.*, users.name as user_name from kas left join users on kas.user_id = users.id where kas.id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$transaction = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$transaction) {
    http_response_code(404);
    exit('Transaksi tidak ditemukan');
}

$error = $_SESSION['error_edit'] ?? null;
unset($_SESSION['error_edit']);

$isIncome = $transaction['category'] === 'income';
$title = $isIncome ? 'Edit Pemasukan' : 'Edit Pengeluaran';
$cancel = './detail_payment.php?id=' . urlencode($id) . '&type=' . urlencode($transaction['category']);