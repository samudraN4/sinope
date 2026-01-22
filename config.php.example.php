<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "namadatabase"; // Sesuaikan dengan nama DB Anda

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>