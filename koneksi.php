<?php
$host = "localhost";
$user = "xiirpl3-3";
$pass = "3080146886";
$db   = "db_xiirpl3-3_1";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
