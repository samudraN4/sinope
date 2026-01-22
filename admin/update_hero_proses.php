<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id       = $_POST['id'];
    $title    = mysqli_real_escape_string($conn, $_POST['headline']);
    $subtitle = mysqli_real_escape_string($conn, $_POST['sub_headline']);
    
    // Cek apakah user mengunggah gambar baru
    if ($_FILES['background']['name'] != "") {
        // Ambil data lama untuk menghapus file gambar lama
        $data_lama = mysqli_query($conn, "SELECT hero_bg_image FROM hero WHERE id = '$id'");
        $row = mysqli_fetch_array($data_lama);
        if ($row['hero_bg_image'] != "") {
            unlink("assets/img/hero/" . $row['hero_bg_image']);
        }

        // Upload gambar baru
        $filename = $_FILES['background']['name'];
        $tmp_name = $_FILES['background']['tmp_name'];
        move_uploaded_file($tmp_name, "assets/img/hero/" . $filename);

        // Update dengan gambar baru
        $query = "UPDATE hero SET 
                  hero_title    = '$title', 
                  hero_subtitle = '$subtitle', 
                  hero_bg_image = '$filename' 
                  WHERE id = '$id'";
    } else {
        // Update tanpa mengganti gambar
        $query = "UPDATE hero SET 
                  hero_title    = '$title', 
                  hero_subtitle = '$subtitle' 
                  WHERE id = '$id'";
    }

    if (mysqli_query($conn, $query)) {
        header("Location: hero.php?status=updated");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>