<?php
include 'config.php';

$id = $_POST['id'];
$teks = mysqli_real_escape_string($conn, $_POST['teks']);
$file_baru = $_FILES['file_pdf']['name'];

if ($file_baru != "") {
    // Jika ada upload file baru, hapus file lama terlebih dahulu
    $get_old = mysqli_query($conn, "SELECT nama_file FROM referensi_list WHERE id='$id'");
    $old_data = mysqli_fetch_assoc($get_old);
    unlink("../uploads/" . $old_data['nama_file']);

    // Upload file baru
    move_uploaded_file($_FILES['file_pdf']['tmp_name'], "../uploads/" . $file_baru);
    $query = "UPDATE referensi_list SET teks_referensi='$teks', nama_file='$file_baru' WHERE id='$id'";
} else {
    // Jika hanya update teks saja
    $query = "UPDATE referensi_list SET teks_referensi='$teks' WHERE id='$id'";
}

if (mysqli_query($conn, $query)) {
    header("Location: manage_referensi.php?status=success_update");
}
?>