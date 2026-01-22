<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Hero Section Management</title>
    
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
                    <h2 class="page-title mb-1">Header Teks</h2>
                    
                </div>
                <div class="col-md-6 text-md-end">
                    <button class="btn btn-primary shadow-sm rounded-3 py-2 px-4 fw-semibold" data-bs-toggle="modal" data-bs-target="#heroModal">
                        <i class="bi bi-plus-lg me-2"></i>Tambah Record Baru
                    </button>
                </div>
            </div>

            <div class="card border-0 shadow-sm overflow-hidden">
                <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">Daftar Teks Header</h5>
                    <div class="search-box">
                        <div class="input-group input-group-sm border rounded-2">
                            <span class="input-group-text bg-transparent border-0"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control border-0" placeholder="Cari headline...">
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light-subtle">
                            <tr>
                                <th class="ps-4 text-uppercase small fw-bold text-muted">ID</th>
                                <th class="text-uppercase small fw-bold text-muted">Preview</th>
                                <th class="text-uppercase small fw-bold text-muted">Headline & Deskripsi</th>
                                <th class="text-uppercase small fw-bold text-muted">Status</th>
                                <th class="text-center text-uppercase small fw-bold text-muted">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
							<?php
							include 'config.php';
							$data = mysqli_query($conn, "SELECT * FROM hero ORDER BY id DESC");
							while ($row = mysqli_fetch_array($data)) {
							?>
							<tr>
								<td class="ps-4"><span class="fw-medium">#<?= $row['id']; ?></span></td>
								<td>
									<div class="hero-img-container shadow-sm">
										<img src="assets/img/hero/<?= $row['hero_bg_image']; ?>" class="hero-preview-img rounded-3">
									</div>
								</td>
								<td>
									<div class="fw-bold text-dark mb-0"><?= $row['hero_title']; ?></div>
									<div class="text-muted small"><?= $row['hero_subtitle']; ?></div>
								</td>
								<td><span class="badge rounded-pill bg-success-subtle text-success">Aktif</span></td>
								<td class="text-center">
									<div class="btn-group">
										<a href="edit_hero.php?id=<?= $row['id']; ?>" class="btn btn-action btn-edit me-2">
											<i class="bi bi-pencil-square"></i>
										</a>
										<a href="hapus_hero.php?id=<?= $row['id']; ?>" class="btn btn-action btn-delete" 
										   onclick="return confirm('Yakin ingin menghapus data ini?')">
											<i class="bi bi-trash3"></i>
										</a>
									</div>
								</td>
							</tr>
							<?php } ?>
						</tbody>
                    </table>
                </div>
                
                <div class="card-footer bg-white border-top py-3 px-4">
                    <div class="row align-items-center">
                        <div class="col-md-6 small text-muted text-center text-md-start">
                            Menampilkan 2 dari 2 data hero
                        </div>
                        <div class="col-md-6 text-md-end text-center mt-2 mt-md-0">
                             <small class="text-primary fw-medium pointer">Lihat Semua Record <i class="bi bi-arrow-right ms-1"></i></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<div class="modal fade" id="heroModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-dark p-4 border-0">
                <h5 class="modal-title fw-bold text-white fs-5"><i class="bi bi-plus-circle me-2"></i>Input Konten Hero Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="simpan_hero.php" method="POST" enctype="multipart/form-data">
                <div class="modal-body p-4">
                    <div class="row g-4">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold text-dark">Headline Utama</label>
                            <input type="text" name="headline" class="form-control form-control-lg border-2 shadow-none" placeholder="Masukkan judul utama..." required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold text-dark">Sub-Headline / Deskripsi Singkat</label>
                            <textarea name="sub_headline" class="form-control border-2 shadow-none" rows="3" placeholder="Jelaskan secara singkat..."></textarea>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold text-dark">Upload Gambar Background</label>
                            <div class="upload-area p-4 border-2 border-dashed rounded-3 text-center bg-light">
                                <i class="bi bi-cloud-arrow-up fs-1 text-primary mb-2"></i>
                                <input type="file" name="background" class="form-control mt-2 shadow-none" id="heroImageInput" required>
                                <p class="small text-muted mt-2">Format: JPG, PNG, WEBP (Maks 2MB). Rekomendasi 1920x1080 px.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light px-4 py-2 fw-medium rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-5 py-2 fw-bold rounded-3 shadow">Simpan Konten <i class="bi bi-check-lg ms-2"></i></button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>