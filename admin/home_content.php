<?php 
include 'config.php';

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_login'])) {
    header("Location: login.php");
    exit;
}


// Mengambil data home content (asumsi ID 1 untuk pengaturan utama)
$query_home = mysqli_query($conn, "SELECT * FROM home_content WHERE id = 1");
$home = mysqli_fetch_array($query_home);
$query_features = mysqli_query($conn, "SELECT * FROM course_outcomes ORDER BY sort_order ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Home Content Management</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <link rel="stylesheet" href="style-admin.css">
</head>
<body>

<div class="d-flex">
    <?php include 'sidebar.php'; ?>

    <main class="main-content flex-grow-1">
        <div class="container-fluid">
            
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <h2 class="page-title mb-1">Home Content</h2>
                    <p class="text-muted mb-0">Kelola deskripsi mata kuliah dan data statistik pencapaian.</p>
                </div>
                <?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
                    <div class="alert alert-success py-2 px-3 mb-0 rounded-3 small">
                        <i class="bi bi-check-circle me-1"></i> Data berhasil diperbarui!
                    </div>
                <?php endif; ?>
            </div>

            <form action="update_home_content_proses.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $home['id'] ?>">

                <div id="section-home" class="card border-0 shadow-sm p-4 rounded-4">
                    <h5 class="section-title text-success mb-4 fw-bold">
                        <i class="bi bi-house-gear-fill me-2"></i> Deskripsi & Statistik Utama
                    </h5>
                    
                    <div class="row g-4">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Judul Deskripsi</label>
                            <input type="text" class="form-control form-control-lg bg-light border-1 shadow-yes" 
                                   name="title" value="<?= $home['title'] ?>" 
                                   placeholder="Contoh: Deskripsi Matakuliah Inovasi Pembelajaran Biologi">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Paragraf Deskripsi</label>
                            <textarea class="form-control bg-light border-1 " 
                                      name="content" rows="5" 
                                      placeholder="Masukkan narasi mata kuliah..."><?= $home['content'] ?></textarea>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Gambar Ilustrasi Content</label>
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <?php if($home['image_path']): ?>
                                    <img src="../assets/img/<?= $home['image_path'] ?>" class="rounded-3 border shadow-sm" style="width: 120px; height: 80px; object-fit: cover;">
                                <?php endif; ?>
                                <div class="flex-grow-1">
                                    <input type="file" class="form-control border-2" name="image">
                                    <small class="text-muted">Biarkan kosong jika tidak ingin mengganti gambar.</small>
                                </div>
                            </div>
                        </div>

                        <hr class="my-3 opacity-50">

                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-success text-uppercase">LO PRODI</label>
                            <input type="number" class="form-control form-control-lg border-success border-2 shadow-none fw-bold" 
                                   name="total_lo_prodi" value="<?= $home['total_lo_prodi'] ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-primary text-uppercase">CPMK</label>
                            <input type="number" class="form-control form-control-lg border-primary border-2 shadow-none fw-bold" 
                                   name="total_cpmk" value="<?= $home['total_cpmk'] ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-danger text-uppercase">SUB CPMK</label>
                            <input type="number" class="form-control form-control-lg border-danger border-2 shadow-none fw-bold" 
                                   name="total_sub_cpmk" value="<?= $home['total_sub_cpmk'] ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-warning text-uppercase">PENILAIAN</label>
                            <input type="number" class="form-control form-control-lg border-warning border-2 shadow-none fw-bold" 
                                   name="total_assessment" value="<?= $home['total_assessment'] ?>">
                        </div>

                        <div class="col-12 mt-5">
                            <button type="submit" class="btn btn-success px-5 py-2 fw-bold rounded-3 shadow">
                                <i class="bi bi-cloud-arrow-up-fill me-2"></i>Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </div>
            </form>
			<br>
			
			<div id="section-features" class="card border-0 shadow-sm p-4 rounded-4 mt-4">
				<div class="d-flex justify-content-between align-items-center mb-4">
					<h5 class="section-title text-primary fw-bold mb-0">
						<i class="bi bi-grid-fill me-2"></i> Capaian Matakuliah
					</h5>
					<button class="btn btn-primary btn-sm rounded-3" data-bs-toggle="modal" data-bs-target="#addFeatureModal">
						<i class="bi bi-plus-lg me-1"></i> Tambah CPMK
					</button>
				</div>

				<div class="table-responsive">
					<table class="table table-hover align-middle">
						<thead class="bg-light">
							<tr class="small text-muted text-uppercase">
								<th>Urutan</th>
								<th>Ikon</th>
								<th>Judul & Deskripsi</th>
								<th>Warna</th>
								<th class="text-center">Aksi</th>
							</tr>
						</thead>
						<tbody>
							<?php while($f = mysqli_fetch_array($query_features)): ?>
							<tr>
								<td><span class="badge bg-light text-dark border">#<?= $f['sort_order'] ?></span></td>
								<td><i class="fa fa-<?= $f['icon_class'] ?> fs-4"></i></td>
								<td>
									<div class="fw-bold"><?= $f['title'] ?></div>
									<div class="small text-muted text-truncate" style="max-width: 250px;"><?= $f['description'] ?></div>
								</td>
								<td><span class="badge" style="background-color: <?= $f['bg_color'] ?>;"><?= $f['bg_color'] ?></span></td>
								<td class="text-center">
									<div class="btn-group">
										<button type="button" class="btn btn-sm btn-outline-primary btn-edit-feature" 
												data-bs-toggle="modal" 
												data-bs-target="#editFeatureModal"
												data-id="<?= $f['id'] ?>"
												data-title="<?= $f['title'] ?>"
												data-desc="<?= $f['description'] ?>"
												data-icon="<?= $f['icon_class'] ?>"
												data-color="<?= $f['bg_color'] ?>"
												data-order="<?= $f['sort_order'] ?>">
											<i class="bi bi-pencil"></i>
										</button>
										<a href="hapus_feature.php?id=<?= $f['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus materi ini?')">
											<i class="bi bi-trash"></i>
										</a>
									</div>
								</td>
							</tr>
							<?php endwhile; ?>
						</tbody>						
					</table>
				</div>
			</div>

			<div class="modal fade" id="addFeatureModal" tabindex="-1" aria-hidden="true">
				<div class="modal-dialog modal-dialog-centered">
					<div class="modal-content border-0 shadow">
						<div class="modal-header">
							<h5 class="modal-title fw-bold">Tambah CPMK</h5>
							<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
						</div>
						<form action="simpan_feature.php" method="POST">
							<div class="modal-body">
								<div class="mb-3">
									<label class="form-label small fw-bold">CPMK</label>
									<input type="text" name="title" class="form-control" required>
								</div>
								<div class="mb-3">
									<label class="form-label small fw-bold">Deskripsi</label>
									<textarea name="description" class="form-control" rows="3" required></textarea>
								</div>
								<div class="row">
									<div class="col-md-6 mb-3">
										<label class="form-label small fw-bold">Ikon (Bootstrap Icon Name)</label>
										<input type="text" name="icon_class" class="form-control" placeholder="e.g: book, school" required>
									</div>
									<div class="col-md-6 mb-3">
										<label class="form-label small fw-bold">Warna Latar (Hex/Color Name)</label>
										<input type="text" name="bg_color" class="form-control" placeholder="e.g: #3498db atau red" required>
									</div>
								</div>
								<div class="mb-3">
									<label class="form-label small fw-bold">Urutan Tampil</label>
									<input type="number" name="sort_order" class="form-control" value="1">
								</div>
							</div>
							<div class="modal-footer border-0">
								<button type="submit" class="btn btn-primary w-100">Simpan CPMK</button>
							</div>
						</form>
					</div>
				</div>
			</div>
			
			<div class="modal fade" id="editFeatureModal" tabindex="-1" aria-hidden="true">
				<div class="modal-dialog modal-dialog-centered">
					<div class="modal-content border-0 shadow">
						<div class="modal-header bg-primary text-white">
							<h5 class="modal-title fw-bold">Edit Materi</h5>
							<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
						</div>
						<form action="update_feature_proses.php" method="POST">
							<input type="hidden" name="id" id="edit-id">
							<div class="modal-body">
								<div class="mb-3">
									<label class="form-label small fw-bold">Judul Materi</label>
									<input type="text" name="title" id="edit-title" class="form-control" required>
								</div>
								<div class="mb-3">
									<label class="form-label small fw-bold">Deskripsi</label>
									<textarea name="description" id="edit-desc" class="form-control" rows="3" required></textarea>
								</div>
								<div class="row">
									<div class="col-md-6 mb-3">
										<label class="form-label small fw-bold">Ikon (Bootstrap Icon)</label>
										<input type="text" name="icon_class" id="edit-icon" class="form-control" required>
									</div>
									<div class="col-md-6 mb-3">
										<label class="form-label small fw-bold">Warna Latar</label>
										<input type="text" name="bg_color" id="edit-color" class="form-control" required>
									</div>
								</div>
								<div class="mb-3">
									<label class="form-label small fw-bold">Urutan</label>
									<input type="number" name="sort_order" id="edit-order" class="form-control">
								</div>
							</div>
							<div class="modal-footer border-0">
								<button type="submit" class="btn btn-primary w-100 shadow">Simpan Perubahan</button>
							</div>
						</form>
					</div>
				</div>
			</div>
			
			
			
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('.btn-edit-feature').forEach(button => {
    button.addEventListener('click', function() {
        // Ambil data dari atribut tombol
        const id = this.getAttribute('data-id');
        const title = this.getAttribute('data-title');
        const desc = this.getAttribute('data-desc');
        const icon = this.getAttribute('data-icon');
        const color = this.getAttribute('data-color');
        const order = this.getAttribute('data-order');

        // Masukkan ke dalam input modal
        document.getElementById('edit-id').value = id;
        document.getElementById('edit-title').value = title;
        document.getElementById('edit-desc').value = desc;
        document.getElementById('edit-icon').value = icon;
        document.getElementById('edit-color').value = color;
        document.getElementById('edit-order').value = order;
    });
});
</script>
</body>
</html>