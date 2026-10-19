<?php
include_once __DIR__ . "/../connection.php";

$email = $_POST['email'];

$users = mysqli_query($connection, "select email from users where email = '$email'");

if ($user = mysqli_fetch_array($users)) {
    if ($email === $user['email']) {
        header("Location: /kas-kelas/frontend/pages/auth/reset.php?email=" . urlencode($email));
        exit();
    }
} else {
    echo "Email Tidak Ditemukan";
}