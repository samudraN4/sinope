<?php
include 'config.php';

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_login'])) {
    header("Location: login.php");
    exit;
}


$id = $_GET['id'];

// Ambil nama file gambar dulu untuk dihapus dari folder
$data = mysqli_query($conn, "SELECT hero_bg_image FROM hero WHERE id='$id'");
$row  = mysqli_fetch_array($data);
unlink("assets/img/hero/" . $row['hero_bg_image']);

// Hapus data dari database
$query = "DELETE FROM hero WHERE id='$id'";
if (mysqli_query($conn, $query)) {
    header("Location: hero.php?status=deleted");
}
?>