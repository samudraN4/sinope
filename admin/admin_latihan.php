<?php
include 'config.php';

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_login'])) {
    header("Location: login.php");
    exit;
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manajemen Materi PDF</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style-admin.css"> 
</head>

<body class="bg-light">
<div class="d-flex">
    <?php include 'sidebar.php'; include 'config.php'; ?>

    <main class="flex-grow-1 p-4">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold m-0">Manajemen Konten Latihan</h2>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addLatihan">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Latihan
                </button>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">No</th>
                                <th>Nama Latihan</th>
                                <th>Tipe</th>
                                <th>Preview Script</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $query = mysqli_query($conn, "SELECT * FROM latihan ORDER BY urutan ASC");
                            while($row = mysqli_fetch_assoc($query)) {
                            ?>
                            <tr>
                                <td class="ps-4"><?= $no++; ?></td>
                                <td class="fw-bold"><?= $row['nama_latihan']; ?></td>
                                <td><span class="badge bg-info-subtle text-info"><?= $row['tipe']; ?></span></td>
                                <td><code><?= substr(htmlspecialchars($row['embed_code']), 0, 50); ?>...</code></td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editLat<?= $row['id']; ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <a href="hapus_latihan.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus latihan ini?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>

                            <div class="modal fade" id="editLat<?= $row['id']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content border-0 shadow rounded-4">
                                        <form action="update_latihan.php" method="POST">
                                            <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                            <div class="modal-header">
                                                <h5 class="modal-title fw-bold">Update Latihan</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Nama Latihan</label>
                                                    <input type="text" name="nama" class="form-control" value="<?= $row['nama_latihan']; ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Tipe (LiveWorksheet/Gform/dll)</label>
                                                    <input type="text" name="tipe" class="form-control" value="<?= $row['tipe']; ?>">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Embed Code (Script/Iframe)</label>
                                                    <textarea name="embed" class="form-control" rows="10" required><?= $row['embed_code']; ?></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-0">
                                                <button type="submit" class="btn btn-primary w-100 fw-bold">Simpan Perubahan</button>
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

<div class="modal fade" id="addLatihan" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form action="simpan_latihan.php" method="POST">
                <div class="modal-header bg-dark text-white border-0">
                    <h5 class="modal-title fw-bold">Tambah Latihan Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Latihan</label>
                        <input type="text" name="nama" class="form-control" placeholder="Contoh: Latihan Interaktif 1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tipe Latihan</label>
                        <select name="tipe" class="form-select">
                            <option value="LiveWorksheet">LiveWorksheet</option>
                            <option value="Google Form">Google Form</option>
                            <option value="Quizizz">Quizizz</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Paste Embed Script/Iframe</label>
                        <textarea name="embed" class="form-control" rows="8" placeholder="Masukkan kode embed di sini..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-success w-100 fw-bold">Publikasikan Latihan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>