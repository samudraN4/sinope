<?php
include 'config.php';

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_login'])) {
    header("Location: login.php");
    exit;
}


// Ambil data berdasarkan ID
$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM hero WHERE id = '$id'");
$data = mysqli_fetch_array($query);

// Jika ID tidak ditemukan
if (!$data) {
    header("Location: hero.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Hero - Admin Dashboard</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style-admin.css">
</head>
<body>

<div class="d-flex">
    <?php include 'sidebar.php'; ?>

    <main class="main-content flex-grow-1">
        <div class="container-fluid">
            <div class="row mb-4">
                <div class="col-12">
                    <h2 class="page-title mb-1">Edit Hero Section</h2>
                    <p class="text-muted">Perbarui konten slider utama untuk halaman depan.</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-dark p-4 border-0">
                    <h5 class="modal-title fw-bold text-white fs-5">
                        <i class="bi bi-pencil-square me-2"></i>Update Data #<?php echo $id; ?>
                    </h5>
                </div>
                
                <form action="update_hero_proses.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
                    
                    <div class="card-body p-4">
                        <div class="row g-4">
                            <div class="col-md-12">
                                <label class="form-label fw-bold text-dark">Headline Utama</label>
                                <input type="text" name="headline" class="form-control form-control-lg bg-light border-0" 
                                       value="<?php echo $data['hero_title']; ?>" required>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold text-dark">Sub-Headline / Deskripsi</label>
                                <textarea name="sub_headline" class="form-control bg-light border-0" rows="3"><?php echo $data['hero_subtitle']; ?></textarea>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold text-dark d-block">Background Saat Ini</label>
                                <div class="mb-3">
                                    <img src="assets/img/hero/<?php echo $data['hero_bg_image']; ?>" 
                                         class="rounded-3 shadow-sm border" style="max-height: 200px; width: auto;">
                                </div>
                                
                                <label class="form-label fw-bold text-dark">Ganti Gambar (Opsional)</label>
                                <div class="input-group">
                                    <input type="file" name="background" class="form-control bg-light border-0" id="heroImageUpdate">
                                    <label class="input-group-text bg-light border-0" for="heroImageUpdate"><i class="bi bi-upload"></i></label>
                                </div>
                                <small class="text-muted mt-2 d-block small">Biarkan kosong jika tidak ingin mengganti gambar latar.</small>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer bg-white border-0 p-4 pt-0 d-flex gap-2">
                        <a href="hero.php" class="btn btn-link text-secondary text-decoration-none fw-medium">Batal</a>
                        <button type="submit" class="btn btn-primary px-5 py-2 rounded-3 shadow">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>