<?php
include_once __DIR__ . '/../connection.php';
session_start();

$username = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

$stmt = mysqli_prepare($connection, 'select id, password, role from users where name = ? and email = ?');
mysqli_stmt_bind_param($stmt, "ss", $username, $email);
mysqli_stmt_execute($stmt);

$user = mysqli_fetch_array(mysqli_stmt_get_result($stmt));

if ($user && password_verify($password, $user['password'])) {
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
