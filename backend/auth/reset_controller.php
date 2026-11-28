<?php
include_once __DIR__ . '/../connection.php';
session_start();
$email = trim($_POST['email']) ?? '';
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

if ($password !== $confirm_password) {
    $_SESSION['error_reset'] = "Password dan Confirm Password tidak sama";
    header("Location: /kas-kelas/frontend/pages/auth/reset.php?email=" . urldecode($email));
    exit();
}
$hashPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = mysqli_prepare($connection, 'update users set password = ? where email = ?');
mysqli_stmt_bind_param($stmt, "ss", $hashPassword, $email);

if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) === 1) {
    header("Location: /kas-kelas/frontend/pages/auth/sign_in.php");
    exit();
} else {
    $_SESSION['error_reset'] =  "Gagal Mengubah Password";
    header("Location: /kas-kelas/frontend/pages/auth/reset.php?email=" . urlencode($email));
    exit();
}