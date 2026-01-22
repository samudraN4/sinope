<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id          = $_POST['id'];
    $title       = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $icon        = mysqli_real_escape_string($conn, $_POST['icon_class']);
    $bg_color    = mysqli_real_escape_string($conn, $_POST['bg_color']);
    $order       = $_POST['sort_order'];

    // Query Update berdasarkan kolom di database
    $sql = "UPDATE course_outcomes SET 
            title       = '$title', 
            description = '$description', 
            icon_class  = '$icon', 
            bg_color    = '$bg_color', 
            sort_order  = '$order' 
            WHERE id    = '$id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: home_content.php?status=updated");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>