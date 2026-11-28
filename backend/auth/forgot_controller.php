<?php
include_once __DIR__ . "/../connection.php";
session_start();
$email = $_POST['email'];

$stmt = mysqli_prepare($connection, 'select email from users where email = ?');
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_array(mysqli_stmt_get_result($stmt));

$users = mysqli_query($connection, "select email from users where email = '$email'");

if ($user) {
    if ($email === $user['email']) {
        header("Location: /kas-kelas/frontend/pages/auth/reset.php?email=" . urlencode($email));
        exit();
    }
} else {
    $_SESSION['error_forgot'] = "Email Tidak Ditemukan";
    header("location: /kas-kelas/frontend/pages/auth/forgot.php");
}