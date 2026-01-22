<?php
include 'config.php';
$id = $_GET['id'];
if(mysqli_query($conn, "DELETE FROM latihan WHERE id='$id'")){
    header("Location: admin_latihan.php?status=deleted");
}
?>