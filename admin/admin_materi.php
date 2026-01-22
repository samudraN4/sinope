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
<body style="font-family: 'Inter', sans-serif; background-color: #f8f9fa;">

<div class="d-flex">
    <?php include 'sidebar.php'; ?>

    <main class="main-content flex-grow-1 p-4">
        <div class="container-fluid">
            
            <div class="row mb-4 align-items-center">
                <div class="col-md-6">
                    <h2 class="fw-bold text-dark mb-1">Manajemen Materi PDF</h2>
                    <p class="text-muted small">Kelola file RPS dan materi pembelajaran Biologi</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <button class="btn btn-primary shadow-sm rounded-3 py-2 px-4 fw-semibold" data-bs-toggle="modal" data-bs-target="#materiModal">
                        <i class="bi bi-cloud-arrow-up me-2"></i>Unggah Materi Baru
                    </button>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white py-3 px-4 border-bottom">
                    <h5 class="mb-0 fw-bold text-dark">Daftar Materi</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 text-uppercase small fw-bold text-muted" style="width: 80px;">ID</th>
                                <th class="text-uppercase small fw-bold text-muted">Materi & Deskripsi</th>
                                <th class="text-uppercase small fw-bold text-muted">File Informasi</th>
                                <th class="text-uppercase small fw-bold text-muted">Kategori</th>
                                <th class="text-center text-uppercase small fw-bold text-muted">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            include 'config.php';
                            $data = mysqli_query($conn, "SELECT * FROM files ORDER BY id DESC");
                            while ($row = mysqli_fetch_array($data)) {
                            ?>
                            <tr>
                                <td class="ps-4"><span class="fw-medium text-muted">#<?= $row['id']; ?></span></td>
                                <td>
                                    <div class="fw-bold text-dark mb-0"><?= $row['judul_materi']; ?></div>
                                    <div class="text-muted small text-truncate" style="max-width: 300px;"><?= $row['deskripsi']; ?></div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-danger-subtle p-2 rounded-3 me-2">
                                            <i class="bi bi-file-earmark-pdf-fill text-danger"></i>
                                        </div>
                                        <span class="small fw-medium text-dark"><?= $row['nama_file']; ?></span>
                                    </div>
                                </td>
                                <td>
                                    <?php 
                                    $badgeClass = ($row['kategori'] == 'RPS') ? 'bg-primary-subtle text-primary' : 'bg-info-subtle text-info';
                                    ?>
                                    <span class="badge rounded-pill <?= $badgeClass; ?> px-3"><?= $row['kategori']; ?></span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <a href="tampil_materi.php?id=<?= $row['id']; ?>" class="btn btn-outline-secondary btn-sm rounded-2 me-2">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <button class="btn btn-outline-primary btn-sm rounded-2 me-2" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#editModal"
                                                data-id="<?= $row['id']; ?>"
                                                data-judul="<?= $row['judul_materi']; ?>"
                                                data-kategori="<?= $row['kategori']; ?>"
                                                data-deskripsi="<?= $row['deskripsi']; ?>">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <a href="hapus_materi.php?id=<?= $row['id']; ?>" class="btn btn-outline-danger btn-sm rounded-2" onclick="return confirm('Hapus materi ini?')">
                                            <i class="bi bi-trash3"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

<div class="modal fade" id="materiModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-dark p-4 border-0">
                <h5 class="modal-title fw-bold text-white"><i class="bi bi-file-earmark-plus me-2"></i>Input Materi Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="simpan_materi.php" method="POST" enctype="multipart/form-data">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Judul Materi</label>
                        <input type="text" name="judul_materi" class="form-control border-2 shadow-none" placeholder="Contoh: RPS Pertemuan 1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kategori</label>
                        <select name="kategori" class="form-select border-2 shadow-none">
                            <option value="RPS">RPS (Rencana Pembelajaran)</option>
                            <option value="Materi">Materi Perkuliahan</option>
                            <option value="Latihan">Latihan & Tugas</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi Singkat</label>
                        <textarea name="deskripsi" class="form-control border-2 shadow-none" rows="3" placeholder="Jelaskan isi materi..."></textarea>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Pilih File PDF</label>
                        <div class="p-3 border-2 border-dashed rounded-3 bg-light text-center">
                            <input type="file" name="file_pdf" class="form-control shadow-none" accept=".pdf" required>
                            <small class="text-muted d-block mt-2">Hanya file .pdf yang diperbolehkan</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4 fw-bold shadow">Mulai Unggah <i class="bi bi-check-lg ms-2"></i></button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-primary p-4 border-0">
                <h5 class="modal-title fw-bold text-white"><i class="bi bi-pencil-square me-2"></i>Edit Materi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="update_materi.php" method="POST" enctype="multipart/form-data">
                <div class="modal-body p-4">
                    <input type="hidden" name="id" id="edit-id">
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Judul Materi</label>
                        <input type="text" name="judul_materi" id="edit-judul" class="form-control border-2 shadow-none" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kategori</label>
                        <select name="kategori" id="edit-kategori" class="form-select border-2 shadow-none">
                            <option value="RPS">RPS (Rencana Pembelajaran)</option>
                            <option value="Materi">Materi Perkuliahan</option>
                            <option value="Latihan">Latihan & Tugas</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi Singkat</label>
                        <textarea name="deskripsi" id="edit-deskripsi" class="form-control border-2 shadow-none" rows="3"></textarea>
                    </div>
                    
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Ganti File PDF (Opsional)</label>
                        <div class="p-3 border-2 border-dashed rounded-3 bg-light text-center">
                            <input type="file" name="file_pdf" class="form-control shadow-none" accept=".pdf">
                            <small class="text-muted d-block mt-2">Kosongkan jika tidak ingin mengganti file</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4 fw-bold shadow">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const editModal = document.getElementById('editModal');
if (editModal) {
    editModal.addEventListener('show.bs.modal', event => {
        const button = event.relatedTarget;
        
        // Ekstrak info dari atribut data-bs-*
        const id = button.getAttribute('data-id');
        const judul = button.getAttribute('data-judul');
        const kategori = button.getAttribute('data-kategori');
        const deskripsi = button.getAttribute('data-deskripsi');

        // Isi input modal
        editModal.querySelector('#edit-id').value = id;
        editModal.querySelector('#edit-judul').value = judul;
        editModal.querySelector('#edit-kategori').value = kategori;
        editModal.querySelector('#edit-deskripsi').value = deskripsi;
    });
}
</script>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>