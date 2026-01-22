<?php
include 'config.php';

$id = $_GET['id'];

// 1. Ambil nama file dari database dulu
$data = mysqli_query($conn, "SELECT nama_file FROM files WHERE id = '$id'");
$row  = mysqli_fetch_array($data);
$target_file = "../uploads/" . $row['nama_file'];

// 2. Hapus file fisik dari folder uploads
if (file_exists($target_file)) {
    unlink($target_file);
}

// 3. Hapus record dari database
mysqli_query($conn, "DELETE FROM files WHERE id = '$id'");

header("location:admin_materi.php?status=hapus-berhasil");
?>