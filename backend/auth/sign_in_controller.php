<?php
include_once __DIR__ . '/../connection.php';
session_start();

$username = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

$users = mysqli_query($connection, "select id, password, role from users where name = '$username' and email = '$email' and password = '$password'");

if ($user = mysqli_fetch_array($users)) {
    $_SESSION['id'] = $user['id'];
    switch ($user['role']) {
        case 'siswa':
            header("Location: /kas-kelas/frontend/pages/siswa/main/dashboard/index.php");
            exit();
        case 'bendahara':
            header("Location: /kas-kelas/frontend/pages/bendahara/main/dashboard/dashboard.php");
            exit();
    }
}
$_SESSION['error_login'] = "Nama, Email atau Password salah";
header('Location: /kas-kelas/frontend/pages/auth/sign_in.php');
exit();
