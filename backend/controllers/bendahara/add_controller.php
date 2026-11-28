<?php
include __DIR__ . '/../../connection.php';
include __DIR__ . '/../../auth.php';
include __DIR__ . '/../../auth/getUserData.php';

$userId = $_POST['user_id'] ?? $idUser;
$category = $_POST['category'];
$nominal = $_POST['nominal'];
$date = $_POST['date'];
$description = $_POST['description'];

$stmt = mysqli_prepare($connection, 'insert into kas (user_id, id_bendahara, date, nominal, category, description) values (?, ?, ?, ?, ?, ?)');
mysqli_stmt_bind_param($stmt, 'iissss', $userId, $idUser, $date, $nominal, $category, $description);
$query = mysqli_stmt_execute($stmt);
if ($query && $category === 'income') {
    header("Location: /kas-kelas/frontend/pages/bendahara/main/dashboard/income.php");
} else {
    header("Location: /kas-kelas/frontend/pages/bendahara/main/dashboard/expenditure.php");
}