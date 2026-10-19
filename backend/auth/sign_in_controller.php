<?php
include_once __DIR__ . '/../connection.php';

$username = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

$users = mysqli_query($connection, "select password, role from users where name = '$username' and email = '$email'");

if ($user = mysqli_fetch_array($users)) {
    if ($password === $user['password']) {
        switch($user['role']) {
            case 'siswa':
                header("Location: /kas-kelas/frontend/pages/siswa/dashboard.php");
                exit();
            case 'bendahara':
                header("Location: /kas-kelas/frontend/pages/bendahara/dashboard.php");
                exit();
        }
    } else {
        echo "Password Salah";
    }
} else {
    echo "Username atau Email tidak ditemukan";
}