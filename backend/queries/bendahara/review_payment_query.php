<?php
require __DIR__ . '/../../auth.php';
include __DIR__ . '/../../connection.php';
include __DIR__ . '/../../auth/getUserData.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    exit('Invalid Id');
}

$class = $data['class_name'];

$stmt = mysqli_prepare($connection, 'select p.*, u.name as user_name, r.name as reviewer_name from payments p join users u on u.id = p.user_id left join users r on r.id = p.reviewed_by where p.id = ? and u.class_name = ?');
mysqli_stmt_bind_param($stmt, "is", $id, $class);
mysqli_stmt_execute($stmt);
$payment = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$payment) {
    exit('Pembayaran tidak ditemukan');
}

$proofBaseUrl = '/kas-kelas/frontend/assets/uploads/proofs/';
$proofUrl = $proofBaseUrl . rawurlencode(basename($payment['proof']));

$isPending = $payment['status'] === 'pending';
$listPage = './confirm_payment.php?status=' . urlencode($payment['status']);

$statusLabels = [
    'pending' => 'Menunggu',
    'approved' => 'Disetujui',
    'rejected' => 'Ditolak',
];