<?php
include_once __DIR__ . '/../connection.php';

$email = $_POST['email'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

if ($password !== $confirm_password) {
    echo "Password dan Confirm Password tidak sama";
    exit();
}

$query = mysqli_query($connection, "update users set password = '$password' where email = '$email'");

if (!$query) {
    mysqli_error($connection);
}

if ($query) {
    header("Location: /kas-kelas/frontend/pages/auth/sign_in.php");
} else {
    echo "Gagal Mengubah Password";
}