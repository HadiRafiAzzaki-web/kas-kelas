<?php
require __DIR__ . '/../../auth.php';
include __DIR__ . '/../../connection.php';
include __DIR__ . '/../../auth/getUserData.php';

$class = $data['class_name'] ?? '';
$status = $_GET['status'] ?? 'pending';
if (!in_array($status, ['pending', 'approved', 'rejected'], true)) {
    $status = 'pending';
}

$counts = [
    'pending' => 0,
    'approved' => 0,
    'rejected' => 0,
];

$stmt = mysqli_prepare($connection, 'select p.status, count(*) as total from payments p join users u on u.id = p.user_id where u.class_name = ? group by p.status');
mysqli_stmt_bind_param($stmt, "s", $class);
mysqli_stmt_execute($stmt);
$response = mysqli_stmt_get_result($stmt);
while ($row = mysqli_fetch_assoc($response)) {
    $counts[$row['status']] = $row['total'];
}

$stmt = mysqli_prepare($connection, 'select p.*, u.name as user_name from payments p join users u on u.id = p.user_id where u.class_name = ? and p.status = ? order by p.created_at desc');
mysqli_stmt_bind_param($stmt, "ss", $class, $status);
mysqli_stmt_execute($stmt);
$payments = mysqli_stmt_get_result($stmt);

$tabs = [
    'pending' => 'Menunggu',
    'approved' => 'Disetujui',
    'rejected' => 'Ditolak',
];