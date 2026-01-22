<?php
include 'config.php';
// Proteksi session admin (Opsional jika sudah ada di config)
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['admin_login'])) { header("Location: login.php"); exit; }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - User Management</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="style-admin.css">
</head>
<body>

<div class="d-flex">
    <?php include 'sidebar.php'; ?>

    <main class="main-content flex-grow-1">
        <div class="container-fluid p-0">
            
            <div class="row mb-4 align-items-center">
                <div class="col-md-6">
                    <h2 class="page-title mb-1">Manajemen User</h2>
                    <p class="text-muted small">Kelola akun administrator sistem sInoPe</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <button class="btn btn-primary shadow-sm rounded-3 py-2 px-4 fw-semibold" data-bs-toggle="modal" data-bs-target="#userModal">
                        <i class="bi bi-person-plus me-2"></i>Tambah Admin Baru
                    </button>
                </div>
            </div>

            <div class="card border-0 shadow-sm overflow-hidden">
                <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">Daftar Administrator</h5>
                    <div class="search-box">
                        <div class="input-group input-group-sm border rounded-2">
                            <span class="input-group-text bg-transparent border-0"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control border-0" placeholder="Cari user...">
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light-subtle">
                            <tr>
                                <th class="ps-4 text-uppercase small fw-bold text-muted">ID</th>
                                <th class="text-uppercase small fw-bold text-muted">Profil</th>
                                <th class="text-uppercase small fw-bold text-muted">Username</th>
                                <th class="text-uppercase small fw-bold text-muted">Nama Lengkap</th>
                                <th class="text-center text-uppercase small fw-bold text-muted">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $data = mysqli_query($conn, "SELECT * FROM admin ORDER BY id DESC");
                            while ($row = mysqli_fetch_array($data)) {
                            ?>
                            <tr>
                                <td class="ps-4"><span class="fw-medium">#<?= $row['id']; ?></span></td>
                                <td>
                                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white fw-bold" style="width: 40px; height: 40px;">
                                        <?= strtoupper(substr($row['username'], 0, 1)); ?>
                                    </div>
                                </td>
                                <td><span class="fw-bold text-dark"><?= $row['username']; ?></span></td>
                                <td><?= $row['nama_lengkap']; ?></td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <button class="btn btn-action btn-edit me-2" data-bs-toggle="modal" data-bs-target="#editUser<?= $row['id']; ?>">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <a href="proses_user.php?act=hapus&id=<?= $row['id']; ?>" class="btn btn-action btn-delete" 
                                           onclick="return confirm('Yakin ingin menghapus akun ini?')">
                                            <i class="bi bi-trash3"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>

                            <div class="modal fade" id="editUser<?= $row['id']; ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow-lg rounded-4">
                                        <div class="modal-header bg-dark p-4">
                                            <h5 class="modal-title fw-bold text-white fs-5"><i class="bi bi-pencil-square me-2"></i>Update User</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="proses_user.php?act=edit" method="POST">
                                            <div class="modal-body p-4">
                                                <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Username</label>
                                                    <input type="text" name="username" class="form-control" value="<?= $row['username']; ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Nama Lengkap</label>
                                                    <input type="text" name="nama" class="form-control" value="<?= $row['nama_lengkap']; ?>" required>
                                                </div>
                                                <div class="mb-0">
                                                    <label class="form-label fw-semibold">Password Baru</label>
                                                    <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ganti">
                                                </div>
                                            </div>
                                            <div class="modal-footer border-0 p-4 pt-0">
                                                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold rounded-3 shadow">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

<div class="modal fade" id="userModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-dark p-4 border-0">
                <h5 class="modal-title fw-bold text-white fs-5"><i class="bi bi-person-plus me-2"></i>Registrasi Admin Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="proses_user.php?act=tambah" method="POST">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold text-dark">Username</label>
                            <input type="text" name="username" class="form-control border-2 shadow-none" placeholder="Contoh: admin_kreatif" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold text-dark">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control border-2 shadow-none" placeholder="Masukkan nama lengkap..." required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold text-dark">Password</label>
                            <input type="password" name="password" class="form-control border-2 shadow-none" placeholder="********" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light px-4 py-2 fw-medium rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-5 py-2 fw-bold rounded-3 shadow">Daftarkan Admin <i class="bi bi-check-lg ms-2"></i></button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>