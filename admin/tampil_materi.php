<?php
include 'config.php';

// Ambil ID dari URL
$id = isset($_GET['id']) ? $_GET['id'] : '';

if ($id == '') {
    header("Location: admin_materi.php"); // Redirect jika ID tidak ada
    exit;
}

// Ambil data materi berdasarkan ID
$query = mysqli_query($conn, "SELECT * FROM files WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "Data tidak ditemukan.";
    exit;
}

// Lokasi file (sesuaikan jika folder admin Anda berbeda)
$path_file = "../uploads/" . $data['nama_file'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pratinjau Materi - <?= $data['judul_materi']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        .pdf-viewer-container {
            height: calc(100vh - 160px);
            background: #525659;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<div class="container-fluid p-4">
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <div class="d-flex align-items-center">
                <a href="<?= isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'admin_materi.php'; ?>" 
                class="btn btn-white border shadow-sm rounded-3 me-3">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <div>
                    <h4 class="fw-bold mb-0 text-dark"><?= $data['judul_materi']; ?></h4>
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3"><?= $data['kategori']; ?></span>
                </div>
            </div>
        </div>
        <div class="col-md-4 text-md-end">
            
            <a href="<?= $path_file; ?>" download class="btn btn-primary shadow-sm rounded-3 px-4">
                <i class="bi bi-download me-2"></i>Unduh
            </a>
        </div>
    </div>

    <div class="pdf-container" style="background: #525659; padding: 20px; height: 850px;">
        <div class="pdf-viewer shadow-lg rounded-3 overflow-hidden" style="height: 100%; width: 100%; background: white;">
            
            <object 
                data="view_file.php?id=<?= $id; ?>#toolbar=0&navpanes=0&scrollbar=0" 
                type="application/pdf" 
                width="100%" 
                height="100%">
                
                <iframe 
                    src="view_file.php?id=<?= $id; ?>#toolbar=0&navpanes=0" 
                    width="100%" 
                    height="100%" 
                    style="border: none;"
                    sandbox="allow-scripts allow-same-origin">
                    
                </iframe>
            </object>
            
        </div>
    </div>

</div>

<script>
    // Fungsi untuk memicu print dari dalam iframe
    function printPDF() {
        const frame = document.getElementById('pdfFrame');
        if (frame) {
            frame.contentWindow.focus();
            frame.contentWindow.print();
        }
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>