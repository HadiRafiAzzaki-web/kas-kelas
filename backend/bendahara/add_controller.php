<?php
include __DIR__ . '/../connection.php';
include __DIR__ . '/../auth.php';
include __DIR__ . '/../auth/getUserData.php';

$class = $data['class_name'];

$userId = $_POST['user_id'] ?? $idUser;
$category = $_POST['category'];
$nominal = $_POST['nominal'];
$date = $_POST['date'];
$description = $_POST['description'];

$query = mysqli_query($connection, "insert into kas (user_id, id_bendahara, date, nominal, category, description) values ('$userId', '$idUser', '$date', '$nominal', '$category', '$description')");
if ($category === 'income') {
    header("Location: /kas-kelas/frontend/pages/bendahara/main/dashboard/income.php");
} else {
    header("Location: /kas-kelas/frontend/pages/bendahara/main/dashboard/expenditure.php");
}