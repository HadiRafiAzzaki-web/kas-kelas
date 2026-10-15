<?php
include_once __DIR__ . '/../connection.php';

$username = $_POST['username'];
$email = $_POST['email'];
$class = $_POST['class_name'];
$password = $_POST['password'];

mysqli_query($connection, "insert into users(username, email, class_name, password, role) values('$username', '$email', '$class', '$password', 'siswa');");
header("Location: /kas-kelas/frontend/pages/auth/sign_in.php");