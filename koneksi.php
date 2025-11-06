<?php
// koneksi.php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "sipak";

$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
// optional: set charset
mysqli_set_charset($koneksi, "utf8mb4");
?>
