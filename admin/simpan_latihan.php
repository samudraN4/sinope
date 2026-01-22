<?php
include 'config.php';

$nama  = mysqli_real_escape_string($conn, $_POST['nama']);
$tipe  = mysqli_real_escape_string($conn, $_POST['tipe']);
$embed = mysqli_real_escape_string($conn, $_POST['embed']);

$query = "INSERT INTO latihan (nama_latihan, tipe, embed_code) VALUES ('$nama', '$tipe', '$embed')";

if(mysqli_query($conn, $query)){
    header("Location: admin_latihan.php?status=success");
}
?>