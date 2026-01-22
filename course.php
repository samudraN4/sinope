<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'head.php';?>
</head>

<body>
     <?php include 'topbar.php';?>
     <?php include 'navbar.php';?>



    <!-- Header Start -->
    <?php
		include 'config.php';
		
		$query = mysqli_query($conn, "SELECT * FROM hero WHERE id = 4 ");
		$row = mysqli_fetch_array($query);
	?>

    <div class="jumbotron jumbotron-fluid page-header position-relative overlay-bottom" style="margin-bottom: 90px;">
        <div class="container text-center py-5">
            <h1 class="text-white display-1"><?php echo $row['hero_title']; ?></h1>
            <div class="d-inline-flex text-white mb-5">
                <h2 class="m-0 text-uppercase"><a class="text-white" href=""><?php echo $row['hero_subtitle']; ?></h2>
                
            </div>
            
        </div>
    </div>
    <!-- Header End -->


    <!-- Courses Start -->
    <div class="container-fluid py-5">
        <div class="container py-5">
            <div class="row mx-0 justify-content-center">
                <div class="col-lg-8">
                    <div class="section-title text-center position-relative mb-5">
                        <h6 class="d-inline-block position-relative text-secondary text-uppercase pb-2">Bahan Kajian Perkuliahan</h6>
                        <h1 class="display-4">Here what will we learn</h1>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <?php
                include 'config.php';
                
                // 1. Pengaturan Paginasi
                $limit = 6; // Jumlah materi per halaman
                $page = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
                $mulai = ($page > 1) ? ($page * $limit) - $limit : 0;

                // 2. Hitung Total Data untuk Paginasi
                $result_total = mysqli_query($conn, "SELECT id FROM files");
                $total_data = mysqli_num_rows($result_total);
                $total_halaman = ceil($total_data / $limit);

                // 3. Ambil data dengan LIMIT
                $query = mysqli_query($conn, "SELECT * FROM files ORDER BY id ASC LIMIT $mulai, $limit");
                
                // Counter untuk gambar (agar tetap konsisten meskipun pindah halaman)
                $i = $mulai + 1;

                while ($row = mysqli_fetch_array($query)) {
                    // Logika gambar statis 1-6
                    $image_number = ($i - 1) % 6 + 1;
                ?>
                    <div class="col-lg-4 col-md-6 pb-4">
                        <a class="courses-list-item position-relative d-block overflow-hidden mb-2" href="admin/tampil_materi.php?id=<?= $row['id']; ?>">
                            <img class="img-fluid" src="img/courses-<?= $image_number; ?>.jpg" alt="<?= $row['judul_materi']; ?>">
                            <div class="courses-text">
                                <h4 class="text-center text-white px-3"><?= $row['deskripsi']; ?></h4>
                                <div class="border-top w-100 mt-3">
                                    <div class="d-flex justify-content-center p-4">
                                        <span class="text-white">
                                            <i class="fa fa-tag mr-2"></i><?= $row['judul_materi']; ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php 
                    $i++; 
                } 
                ?>
            </div>   

            <div class="row">
                <div class="col-12">
                    <nav aria-label="Page navigation">
                        <ul class="pagination pagination-lg justify-content-center mb-0">
                            <li class="page-item <?= ($page <= 1) ? 'disabled' : ''; ?>">
                                <a class="page-link rounded-0" href="?halaman=<?= $page - 1; ?>" aria-label="Previous">
                                    <span aria-hidden="true">&laquo;</span>
                                </a>
                            </li>

                            <?php for ($x = 1; $x <= $total_halaman; $x++): ?>
                                <li class="page-item <?= ($page == $x) ? 'active' : ''; ?>">
                                    <a class="page-link" href="?halaman=<?= $x; ?>"><?= $x; ?></a>
                                </li>
                            <?php endfor; ?>

                            <li class="page-item <?= ($page >= $total_halaman) ? 'disabled' : ''; ?>">
                                <a class="page-link rounded-0" href="?halaman=<?= $page + 1; ?>" aria-label="Next">
                                    <span aria-hidden="true">&raquo;</span>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- Courses End -->


    <!-- Footer Start -->
    <?php include 'footer.php';?>
    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary rounded-0 btn-lg-square back-to-top"><i class="fa fa-angle-double-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>