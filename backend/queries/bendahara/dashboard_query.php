<?php
require __DIR__ . '/../../auth.php';
include __DIR__ . '/../../connection.php';
include __DIR__ . '/../../auth/getUserData.php';

$class = $data['class_name'];

$queryStudents = mysqli_query($connection, "Select * from users where class_name = '$class'");
$countStudents = mysqli_num_rows($queryStudents);

$queryBalance = mysqli_query($connection, "select coalesce(sum( case when k.category = 'income' then k.nominal when k.category = 'expend' then -k.nominal else 0 end), 0) as balance from kas k join users u on u.id = k.id_bendahara where u.class_name = '$class'");
$balanceData = mysqli_fetch_assoc($queryBalance)['balance'];

$monthStart = date('Y-m-01');
$nextMonth = date('Y-m-01', strtotime('+1 month'));

$queryIncome = mysqli_query($connection, "select coalesce(sum(k.nominal), 0) as income from kas k join users u on u.id = k.id_bendahara where u.class_name = '$class' and k.category = 'income' and k.date >= '$monthStart' and k.date < '$nextMonth'");
$incomeData = mysqli_fetch_assoc($queryIncome)['income'];

$queryExpend = mysqli_query($connection, "select coalesce(sum(k.nominal), 0) as expend from kas k join users u on u.id = k.id_bendahara where u.class_name = '$class' and k.category = 'expend' and k.date >= '$monthStart' and k.date < '$nextMonth'");
$expendData = mysqli_fetch_assoc($queryExpend)['expend'];

$queryKas = mysqli_query($connection, "select k.* from kas k join users u on u.id = k.id_bendahara where u.class_name = '$class' order by str_to_date(k.date, '%d-%m-%y') asc limit 10");