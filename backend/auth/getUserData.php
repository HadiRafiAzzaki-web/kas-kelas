<?php
include __DIR__ . '/../connection.php';


$idUser = $_SESSION['id'];
$query = mysqli_query($connection, "select * from users where id = '$idUser'");
$data = mysqli_fetch_assoc($query);