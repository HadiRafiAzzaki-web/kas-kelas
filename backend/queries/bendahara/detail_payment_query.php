<?php
require __DIR__ . '/../../auth.php';
include __DIR__ . '/../../connection.php';
include __DIR__ . '/../../auth/getUserData.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$type = $_GET['type'] ?? '';
if (!$id || !in_array($type, ['income', 'expend'])) {
    exit('Invalid ID');
}

$stmt = mysqli_prepare($connection, 'select kas.*, users.name as user_name from kas left join users on kas.user_id = users.id where kas.id = ? and kas.category = ?');
mysqli_stmt_bind_param($stmt, "is", $id, $type);
mysqli_stmt_execute($stmt);
$transaction = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$transaction) {
    exit('Transaction not found');
}
