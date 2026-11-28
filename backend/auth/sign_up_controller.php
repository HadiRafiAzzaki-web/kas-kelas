<?php
include_once __DIR__ . '/../connection.php';
session_start();
$username = $_POST['name'];
$email = $_POST['email'];
$class = $_POST['class_name'];
$address = $_POST['address'];
$password = $_POST['password'];
$role = 'siswa';

$hashPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = mysqli_prepare($connection, 'insert into users(name, email, class_name, address, password, role) values(?, ?, ?, ?, ?, ?)');
mysqli_stmt_bind_param($stmt, "ssssss", $username, $email, $class, $address, $hashPassword, $role);

$query = mysqli_stmt_execute($stmt);

if ($query) {
    header("Location: /kas-kelas/frontend/pages/auth/sign_in.php");
    exit();
} else {
    $_SESSION['error_signup'] = "Gagal Membuat Akun";
}