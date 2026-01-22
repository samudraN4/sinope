<?php
include 'config.php';
session_start();

$act = $_GET['act'];

if ($act == 'tambah') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $password = mysqli_real_escape_string($conn, $_POST['password']); // Tanpa hash sesuai permintaan sebelumnya

    $query = "INSERT INTO admin (username, nama_lengkap, password) VALUES ('$username', '$nama', '$password')";
    if(mysqli_query($conn, $query)) {
        header("Location: admin_users.php?status=success");
    }
} 

elseif ($act == 'edit') {
    $id       = $_POST['id'];
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    if (!empty($password)) {
        $query = "UPDATE admin SET username='$username', nama_lengkap='$nama', password='$password' WHERE id='$id'";
    } else {
        $query = "UPDATE admin SET username='$username', nama_lengkap='$nama' WHERE id='$id'";
    }
    
    if(mysqli_query($conn, $query)) {
        header("Location: admin_users.php?status=updated");
    }
} 

elseif ($act == 'hapus') {
    $id = $_GET['id'];
    
    // Cegah hapus diri sendiri
    if ($id == $_SESSION['admin_id']) {
        echo "<script>alert('Anda tidak bisa menghapus akun anda sendiri!'); window.location='admin_users.php';</script>";
        exit;
    }

    $query = "DELETE FROM admin WHERE id='$id'";
    if(mysqli_query($conn, $query)) {
        header("Location: admin_users.php?status=deleted");
    }
}
?>