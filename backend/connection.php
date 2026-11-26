<?php
$connection = mysqli_connect("localhost", "root", "root", "db_kas_kelas");

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}
