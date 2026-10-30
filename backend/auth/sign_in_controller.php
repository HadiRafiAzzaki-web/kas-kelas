<?php
include_once __DIR__ . '/../connection.php';
session_start();

$username = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

$users = mysqli_query($connection, "select id, password, role from users where name = '$username' and email = '$email'");

if ($user = mysqli_fetch_array($users)) {
    if ($password === $user['password']) {
        switch($user['role']) {
            case 'siswa':
                $_SESSION['id'] = $user['id'];
                header("Location: /kas-kelas/frontend/pages/siswa/main/dashboard/dashboard.php");
                exit();
            case 'bendahara':
                $_SESSION['id'] = $user['id'];
                header("Location: /kas-kelas/frontend/pages/bendahara/main/dashboard/dashboard.php");
                exit();
        }
    } else {
        echo "Password Salah";
        exit();
    }
} else {
    echo "Username atau Email tidak ditemukan";
    exit();
}