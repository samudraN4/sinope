<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title       = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $icon        = $_POST['icon_class'];
    $bg_color    = $_POST['bg_color'];
    $order       = $_POST['sort_order'];

    $sql = "INSERT INTO course_outcomes (title, description, icon_class, bg_color, sort_order, is_active) 
            VALUES ('$title', '$description', '$icon', '$bg_color', '$order', 1)";

    if (mysqli_query($conn, $sql)) {
        header("Location: home_content.php?status=success");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>