<?php
include 'config.php';

$judul     = $_POST['judul_materi'];
$deskripsi = $_POST['deskripsi'];
$kategori  = $_POST['kategori'];

// Konfigurasi Upload
$filename = $_FILES['file_pdf']['name'];
$tmp_name = $_FILES['file_pdf']['tmp_name'];
$folder   = "../uploads/";

// Pindahkan file
if (move_uploaded_file($tmp_name, $folder . $filename)) {
    $query = "INSERT INTO files (judul_materi, deskripsi, nama_file, kategori) 
              VALUES ('$judul', '$deskripsi', '$filename', '$kategori')";
    
    if (mysqli_query($conn, $query)) {
        header("location:admin_materi.php?status=sukses");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    echo "Gagal upload file.";
}
?>