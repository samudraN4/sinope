<?php
// admin/view_file.php
ob_start();
include 'config.php';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $query = mysqli_query($conn, "SELECT nama_file FROM files WHERE id = '$id'");
    $data = mysqli_fetch_assoc($query);

    if ($data) {
        $file_path = "../uploads/" . $data['nama_file']; 

        if (file_exists($file_path)) {
            // Bersihkan output buffer sepenuhnya
            if (ob_get_length()) ob_clean();
            
            // Header khusus agar browser menganggap ini konten web biasa (Inline)
            header('Content-Type: application/pdf');
            header('Content-Disposition: inline; filename="document.pdf"');
            header('Cache-Control: public, must-revalidate, max-age=0');
            header('Pragma: public');
            header('Expires: Sat, 26 Jul 1997 05:00:00 GMT');
            header('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT');

            // JANGAN gunakan Content-Length jika masih otomatis terdownload
            // readfile akan mengirim data secara streaming
            readfile($file_path);
            exit;
        }
    }
}
?>