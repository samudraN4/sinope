<?php
include 'config.php';

$teks = mysqli_real_escape_string($conn, $_POST['teks']);
$nama_file = $_FILES['file_pdf']['name'];
$tmp_file = $_FILES['file_pdf']['tmp_name'];

// Tentukan lokasi penyimpanan file
$path = "../uploads/" . $nama_file;

if (move_uploaded_file($tmp_file, $path)) {
    $query = "INSERT INTO referensi_list (teks_referensi, nama_file) VALUES ('$teks', '$nama_file')";
    if (mysqli_query($conn, $query)) {
        header("Location: manage_referensi.php?status=success_add");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    echo "Gagal mengupload file.";
}
?>