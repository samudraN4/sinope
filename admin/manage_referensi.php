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
    <link rel="stylesheet" href="style-admin.css"> </head>
<body class="bg-light">

<div class="d-flex">
    <?php include 'sidebar.php'; ?>

    <main class="flex-grow-1 p-4">
        <div class="container-fluid">
            <h2 class="fw-bold mb-4">Pengaturan Halaman Referensi</h2>

            <div class="card shadow-sm border-0 rounded-4 mb-5">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-card-image me-2"></i>Bagian Deskripsi Utama</h5>
                </div>
                <div class="card-body p-4">
                    <?php
                    include 'config.php';
                    $content = mysqli_query($conn, "SELECT * FROM page_content WHERE section_name = 'referensi_utama'");
                    $d = mysqli_fetch_assoc($content);
                    ?>
                    <form action="update_referensi_utama.php" method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Gambar Saat Ini</label>
                                <img src="../img/<?= $d['image_path']; ?>" class="img-fluid rounded border mb-2 d-block">
                                <input type="file" name="gambar_baru" class="form-control form-control-sm">
                                <small class="text-muted">Pilih file jika ingin mengganti gambar (21st.jpg)</small>
                            </div>
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Judul Halaman</label>
                                    <input type="text" name="judul" class="form-control" value="Inovasi Pembelajaran">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Penjelasan/Deskripsi</label>
                                    <textarea name="deskripsi" class="form-control" rows="8"><?= $d['content_text']; ?></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary shadow-sm">Simpan Perubahan Deskripsi</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-journal-text me-2"></i>Related: Daftar Pustaka</h5>
                    <button class="btn btn-success btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#addRefModal">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Referensi
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">No</th>
                                <th>Teks Daftar Pustaka</th>
                                <th>File</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $list = mysqli_query($conn, "SELECT * FROM referensi_list ORDER BY id DESC");
                            while($row = mysqli_fetch_assoc($list)) {
                            ?>
                            <tr>
                                <td class="ps-4"><?= $no++; ?></td>
                                <td style="max-width: 500px;" class="small"><?= $row['teks_referensi']; ?></td>
                                <td><span class="badge bg-danger-subtle text-danger"><i class="bi bi-file-pdf"></i> PDF</span></td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editRef<?= $row['id']; ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <a href="hapus_referensi.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus referensi ini?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>

                            <div class="modal fade" id="editRef<?= $row['id']; ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow-lg rounded-4">
                                        <form action="update_referensi.php" method="POST" enctype="multipart/form-data">
                                            <div class="modal-header bg-primary text-white border-0">
                                                <h5 class="modal-title fw-bold">Edit Referensi</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Teks Referensi</label>
                                                    <textarea name="teks" class="form-control" rows="4" required><?= $row['teks_referensi']; ?></textarea>
                                                </div>
                                                <div class="mb-0">
                                                    <label class="form-label fw-bold">Ganti File PDF (Opsional)</label>
                                                    <input type="file" name="file_pdf" class="form-control" accept=".pdf">
                                                    <small class="text-muted">File saat ini: <?= $row['nama_file']; ?></small>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-0 p-4 pt-0">
                                                <button type="button" class="btn btn-light fw-bold" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary fw-bold">Simpan Perubahan</button>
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

<div class="modal fade" id="addRefModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form action="simpan_referensi.php" method="POST" enctype="multipart/form-data">
                <div class="modal-header bg-dark text-white p-4 border-0">
                    <h5 class="modal-title fw-bold">Tambah Daftar Pustaka</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Teks Referensi (Format Lengkap)</label>
                        <textarea name="teks" class="form-control" rows="4" placeholder="Contoh: Berit S. Haug, Sonja M. Mork. 2021..."></textarea>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold">Upload File PDF</label>
                        <input type="file" name="file_pdf" class="form-control" accept=".pdf" required>
                    </div>
                </div>
                <div class="modal-footer p-4 pt-0 border-0">
                    <button type="submit" class="btn btn-primary w-100 fw-bold">Simpan Referensi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editRef<?= $row['id']; ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="update_referensi.php" method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Referensi ID: <?= $row['id']; ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?= $row['id']; ?>">
                    <div class="mb-3">
                        <label class="form-label">Teks Referensi</label>
                        <textarea name="teks" class="form-control" rows="3"><?= $row['teks_referensi']; ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ganti File PDF (Opsional)</label>
                        <input type="file" name="file_pdf" class="form-control" accept=".pdf">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>