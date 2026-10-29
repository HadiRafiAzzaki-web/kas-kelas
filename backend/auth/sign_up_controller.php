<?php
include_once __DIR__ . '/../connection.php';

$username = $_POST['name'];
$email = $_POST['email'];
$class = $_POST['class_name'];
$password = $_POST['password'];

$query = mysqli_query($connection, "insert into users(name, email, class_name, password, role) values('$username', '$email', '$class', '$password', 'siswa');");
if ($query) {
    header("Location: /kas-kelas/frontend/pages/auth/sign_in.php");
    exit();
} else {
    echo "Gagal Membuat Akun";
}