<?php
include 'config.php';

$id    = $_POST['id'];
$nama  = mysqli_real_escape_string($conn, $_POST['nama']);
$tipe  = mysqli_real_escape_string($conn, $_POST['tipe']);
$embed = mysqli_real_escape_string($conn, $_POST['embed']);

$query = "UPDATE latihan SET nama_latihan='$nama', tipe='$tipe', embed_code='$embed' WHERE id='$id'";

if(mysqli_query($conn, $query)){
    header("Location: admin_latihan.php?status=updated");
}
?>