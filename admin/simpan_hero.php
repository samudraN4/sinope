<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Mengamankan input dari SQL Injection
    $title    = mysqli_real_escape_string($conn, $_POST['headline']);
    $subtitle = mysqli_real_escape_string($conn, $_POST['sub_headline']);
    
    // 1. Tentukan Folder Tujuan Baru (Contoh: naik satu level ke folder assets publik)
    $target_dir = "../img/hero/"; 
    
    // Buat folder otomatis jika belum ada
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $filename = time() . "_" . basename($_FILES['background']['name']); // Tambah prefix waktu agar nama file unik
    $target_file = $target_dir . $filename;

    // 2. Proses Upload
    if (move_uploaded_file($_FILES['background']['tmp_name'], $target_file)) {
        // Simpan nama file ke database sesuai struktur
        $query = "INSERT INTO hero (hero_title, hero_subtitle, hero_bg_image) 
                  VALUES ('$title', '$subtitle', '$filename')";
        
        if (mysqli_query($conn, $query)) {
            header("Location: hero.php?status=success");
        } else {
            echo "Error Database: " . mysqli_error($conn);
        }
    } else {
        echo "Gagal mengunggah gambar. Pastikan izin folder (Chmod) sudah benar.";
    }
}
?>