<?php
include_once __DIR__ . '/../connection.php';

$username = $_POST['name'];
$email = $_POST['email'];
$class = $_POST['class_name'];
$school = $_POST['school_name'];
$password = $_POST['password'];

mysqli_query($connection, "insert into users(name, email, class_name, school_name, password, role) values('$username', '$email', '$class', '$school', '$password', 'siswa');");
header("Location: /kas-kelas/frontend/pages/auth/sign_in.php");