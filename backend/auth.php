<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id'])) {
    header("Location: /kas-kelas/frontend/pages/auth/sign_in.php");
    exit();
}