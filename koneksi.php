<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "db_sekolah";

$koneksi = mysqli_connect($host, $user, $password, $dbname);

if (!$koneksi) {
    die("connection failed: " .  mysqli_connect_error());
}
