<?php
include 'config.php';

$id = $_POST['id'];
$judul = $_POST['judul_materi'];
$kategori = $_POST['kategori'];
$deskripsi = $_POST['deskripsi'];

// Cek apakah ada file baru yang diunggah
if ($_FILES['file_pdf']['name'] != "") {
    $nama_file = $_FILES['file_pdf']['name'];
    $tmp_name = $_FILES['file_pdf']['tmp_name'];
    
    // Pindah file ke folder uploads (path relatif sesuai struktur Anda)
    move_uploaded_file($tmp_name, "../uploads/" . $nama_file);

    // Update dengan file baru
    $query = "UPDATE files SET judul_materi='$judul', kategori='$kategori', deskripsi='$deskripsi', nama_file='$nama_file' WHERE id='$id'";
} else {
    // Update tanpa mengganti file
    $query = "UPDATE files SET judul_materi='$judul', kategori='$kategori', deskripsi='$deskripsi' WHERE id='$id'";
}

if (mysqli_query($conn, $query)) {
    header("Location: admin_materi.php?status=sukses_update");
} else {
    echo "Gagal mengupdate: " . mysqli_error($conn);
}
?>