<?php
include 'config.php';

$judul = $_POST['judul'];
$deskripsi = $_POST['deskripsi'];

if ($_FILES['gambar_baru']['name'] != "") {
    $nama_gambar = $_FILES['gambar_baru']['name'];
    move_uploaded_file($_FILES['gambar_baru']['tmp_name'], "../img/" . $nama_gambar);
    $query = "UPDATE page_content SET content_text='$deskripsi', image_path='$nama_gambar' WHERE section_name='referensi_utama'";
} else {
    $query = "UPDATE page_content SET content_text='$deskripsi' WHERE section_name='referensi_utama'";
}

mysqli_query($conn, $query);
header("Location: manage_referensi.php?status=success");
?>