<?php
include __DIR__ . '/../connection.php';


$idUser = $_SESSION['id'];
$stmt = mysqli_prepare($connection, 'select * from users where id = ?');
mysqli_stmt_bind_param($stmt, 'i', $idUser);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));