<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $lo = $_POST['total_lo_prodi'];
    $cpmk = $_POST['total_cpmk'];
    $sub = $_POST['total_sub_cpmk'];
    $penilaian = $_POST['total_assessment'];

    // Cek apakah ada file gambar baru
    if ($_FILES['image']['name'] != "") {
        $filename = time() . "_" . $_FILES['image']['name'];
        $tmp_name = $_FILES['image']['tmp_name'];
        move_uploaded_file($tmp_name, "../assets/img/" . $filename);
        
        // Update dengan gambar baru
        $sql = "UPDATE home_content SET 
                title='$title', content='$content', image_path='$filename',
                total_lo_prodi='$lo', total_cpmk='$cpmk', 
                total_sub_cpmk='$sub', total_assessment='$penilaian' 
                WHERE id='$id'";
    } else {
        // Update tanpa mengganti gambar
        $sql = "UPDATE home_content SET 
                title='$title', content='$content',
                total_lo_prodi='$lo', total_cpmk='$cpmk', 
                total_sub_cpmk='$sub', total_assessment='$penilaian' 
                WHERE id='$id'";
    }

    if (mysqli_query($conn, $sql)) {
        header("Location: home_content.php?status=success");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>