<?php
ob_start(); // Memulai buffer agar tidak ada output yang bocor
include 'config.php';

$query = mysqli_query($conn, "SELECT nama_file FROM files WHERE kategori = 'RPS' ORDER BY id DESC LIMIT 1");
$data = mysqli_fetch_assoc($query);

if ($data) {
    $file_path = "uploads/" . $data['nama_file'];

    if (file_exists($file_path)) {
        // Hapus semua output/teks yang mungkin tidak sengaja keluar sebelumnya
        ob_end_clean(); 
        
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . $data['nama_file'] . '"');
        header('Content-Length: ' . filesize($file_path));
        header('Accept-Ranges: bytes');

        readfile($file_path);
        exit;
    } else {
        echo "File fisik tidak ditemukan.";
    }
} else {
    echo "Data RPS tidak ditemukan.";
}
?>