<?php
include 'config.php';

$id = $_GET['id'];

// 1. Ambil nama file dari database untuk dihapus dari folder
$query_file = mysqli_query($conn, "SELECT nama_file FROM referensi_list WHERE id = '$id'");
$data = mysqli_fetch_assoc($query_file);
$file_path = "../uploads/" . $data['nama_file'];

// 2. Hapus file fisik jika ada
if (file_exists($file_path)) {
    unlink($file_path);
}

// 3. Hapus data dari database
$delete = mysqli_query($conn, "DELETE FROM referensi_list WHERE id = '$id'");

if ($delete) {
    header("Location: manage_referensi.php?status=success_delete");
} else {
    echo "Gagal menghapus data: " . mysqli_error($conn);
}
?>