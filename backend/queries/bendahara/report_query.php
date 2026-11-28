<?php
require __DIR__ . '/../../auth.php';
include __DIR__ . '/../../connection.php';
include __DIR__ . '/../../auth/getUserData.php';

$class = $data['class_name'];
$period = $_GET['period'] ?? '';

$sql = "select k.*, u.name as user_name from kas k join users u on u.id = k.user_id where u.class_name = '$class'";

if ($period !== '') {
    $startDate = $period . '-01';
    $endDate = date('Y-m-d', strtotime($startDate . ' +1 month'));
    $sql .= " and k.date >= '$startDate' and k.date < '$endDate'";
}

$sql .= " order by k.date desc";
$transactions = mysqli_query($connection, $sql);

$in = 0;
$out = 0;
while ($transaction = mysqli_fetch_assoc($transactions)) {
    if ($transaction['category'] === 'income') {
        $in += $transaction['nominal'];
    } else {
        $out += $transaction['nominal'];
    }
}

if ($period !== '') {
    $startDate = $period . '-01';

    $sqlStart = "select coalesce(sum( case when k.category = 'income' then k.nominal when k.category = 'expend' then -k.nominal else 0 end), 0) as saldo_awal from kas k join users u on u.id = k.id_bendahara where u.class_name = '$class' and k.date < '$startDate'";

    $queryStart = mysqli_query($connection, $sqlStart);
    $dataStart = mysqli_fetch_assoc($queryStart);
    $startBalance = $dataStart['saldo_awal'];
} else {
    $startBalance = 0;
}

$balance = $startBalance + $in - $out;

$transactions = mysqli_query($connection, $sql);