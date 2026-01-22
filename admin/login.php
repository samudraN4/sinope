<?php
include 'config.php';

$error = '';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']); // Gunakan escape string juga di sini

    // Cari user berdasarkan username dan password sekaligus (Tanpa Hash)
    $query = mysqli_query($conn, "SELECT * FROM admin WHERE username = '$username' AND password = '$password'");
    
    if (mysqli_num_rows($query) === 1) {
        $row = mysqli_fetch_assoc($query);
        
        // Langsung set session karena password sudah cocok di query SQL
        $_SESSION['admin_login'] = true;
        $_SESSION['admin_id'] = $row['id'];
        $_SESSION['admin_nama'] = $row['nama_lengkap'];
        
        header("Location: hero.php"); 
        exit;
    } else {
        // Jika query tidak menghasilkan baris, berarti username atau password salah
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - sInoPe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; height: 100vh; display: flex; align-items: center; }
        .login-card { max-width: 400px; width: 100%; margin: auto; border: none; border-radius: 15px; }
    </style>
</head>
<body>
    <div class="card shadow login-card">
        <div class="card-body p-5">
            <div class="text-center mb-4">
                <h3 class="fw-bold text-primary">Admin Login</h3>
                <p class="text-muted">Akses Dashboard sInoPe</p>
            </div>

            <?php if($error): ?>
                <div class="alert alert-danger text-center"><?= $error; ?></div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" name="login" class="btn btn-primary w-100 py-2 fw-bold">Login Sekarang</button>
            </form>
        </div>
    </div>
</body>
</html>