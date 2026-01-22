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
		include 'config.php'; // Pastikan koneksi database sudah benar

		// Mengambil satu data hero (misal data dengan ID 1)
		$query = mysqli_query($conn, "SELECT * FROM hero WHERE id = 1 ");
		$row = mysqli_fetch_array($query);
	?>
	
    <div class="jumbotron jumbotron-fluid position-relative overlay-bottom" style="margin-bottom: 90px;">
        <div class=" text-center my-5 py-5">
            <h1 class="text-white mt-4 mb-4"><?php echo $row['hero_subtitle']; ?></h1>
            <h1 class="text-white display-1 mb-5"><?php echo $row['hero_title']; ?></h1>
            <div class="mx-auto mb-5" style="width: 100%; max-width: 600px;">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <button class="btn btn-outline-light bg-white text-body px-4 dropdown-toggle" type="button" data-toggle="dropdown"
                            aria-haspopup="true" aria-expanded="false">Courses</button>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="#">Courses 1</a>
                            <a class="dropdown-item" href="#">Courses 2</a>
                            <a class="dropdown-item" href="#">Courses 3</a>
                        </div>
                    </div>
                    <input type="text" class="form-control border-light" style="padding: 30px 25px;" placeholder="Keyword">
                    <div class="input-group-append">
                        <button class="btn btn-secondary px-4 px-lg-5">Search</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Header End -->


    <!-- About Start -->
	<?php
		include 'config.php';

		// Mengambil data dari tabel home_content (asumsi record utama memiliki id 1)
		$query_home = mysqli_query($conn, "SELECT * FROM home_content WHERE id = 1");
		$home = mysqli_fetch_array($query_home);
	?>
    <div class="container-fluid py-5">
        <div class="container py-5">
            <div class="row">
                <div class="col-lg-5 mb-5 mb-lg-0" style="min-height: 500px;">
                    <div class="position-relative h-100">
                        <img class="position-absolute w-100 h-100" src="img/about.jpg" style="object-fit: cover;">
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="section-title position-relative mb-4">
                        <h6 class="d-inline-block position-relative text-secondary text-uppercase pb-2">About</h6>
                        <h1 class="display-4"><?php echo $home['title']; ?></h1>
                    </div>
                    <p><?php echo $home['content']; ?></p>
                    <div class="row pt-3 mx-0">
                        <div class="col-3 px-0">
                            <div class="bg-success text-center p-4">
                                <h1 class="text-white" data-toggle="counter-up"><?php echo $home['total_lo_prodi']; ?></h1>
                                <h6 class="text-uppercase text-white">LO Prodi<span class="d-block"></span></h6>
                            </div>
                        </div>
                        <div class="col-3 px-0">
                            <div class="bg-primary text-center p-4">
                                <h1 class="text-white" data-toggle="counter-up"><?php echo $home['total_cpmk']; ?></h1>
                                <h6 class="text-uppercase text-white">CPMK<span class="d-block"></span></h6>
                            </div>
                        </div>
                        <div class="col-3 px-0">
                            <div class="bg-secondary text-center p-4">
                                <h1 class="text-white" data-toggle="counter-up"><?php echo $home['total_sub_cpmk']; ?></h1>
                                <h6 class="text-uppercase text-white">Sub CPMK<span class="d-block"></span></h6>
                            </div>
                        </div>
                        <div class="col-3 px-0">
                            <div class="bg-warning text-center p-4">
                                <h1 class="text-white" data-toggle="counter-up"><?php echo $home['total_assessment']; ?></h1>
                                <h6 class="text-uppercase text-white">Penilaian<span class="d-block"></span></h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->


    <!-- Feature Start -->
	<?php
		include 'config.php';

		// Ambil data dari tabel course_outcomes yang aktif
		$query_materi = mysqli_query($conn, "SELECT * FROM course_outcomes WHERE is_active = 1 ORDER BY sort_order ASC");
	?>
    <div class="container-fluid py-5">
        <div class="container py-5">
            <div class="row">
                <div class="col-lg-7 mb-5 mb-lg-0">
                    <div class="section-title position-relative mb-4">
                        <h6 class="d-inline-block position-relative text-secondary text-uppercase pb-2">CPMK</h6>
                        <h1 class="display-4">Capaian Matakuliah</h1>
                    </div>
                    <p class="mb-4 pb-2">Inovasi Pembelajaran dibutuhkan agar Mahasiswa calon guru terlatih untuk ber-inovasi dalam proses pembelajaran. Selain itu mahasiswa juga diharapkan mampu menguasai keterampilan abad 21</p>
                    <div class="materi-container">
						<?php while($materi = mysqli_fetch_array($query_materi)): ?>
						
						<div class="d-flex mb-3">
							<div class="btn-icon mr-4" style="background-color: <?= $materi['bg_color']; ?>; width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
								<i class="fa fa-2x fa-<?= $materi['icon_class']; ?> text-white"></i>
							</div>

							<div class="mt-n1">
								<h4 class="fw-bold"><?= $materi['title']; ?></h4>
								
								<p class="text-muted"><?= $materi['description']; ?></p>
							</div>
						</div>

						<?php endwhile; ?>
					</div>
                </div>
                <div class="col-lg-5" style="min-height: 500px;">
                    <div class="position-relative h-100">
                        <img class="position-absolute w-100 h-100" src="img/feature.jpg" style="object-fit: cover;">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Feature Start -->


    <!-- Courses Start 
    <div class="container-fluid px-0 py-5">
        <div class="row mx-0 justify-content-center pt-5">
            <div class="col-lg-6">
                <div class="section-title text-center position-relative mb-4">
                    <h6 class="d-inline-block position-relative text-secondary text-uppercase pb-2">Bahan Kajian</h6>
                    <h1 class="display-4">Here what we will learn</h1>
                </div>
            </div>
        </div>
        <div class="owl-carousel courses-carousel">
            <div class="courses-item position-relative">
                <img class="img-fluid" src="img/courses-1.jpg" alt="">
                <div class="courses-text">
                    <h4 class="text-center text-white px-3">Konsep Dasar Inovasi Pembelajaran</h4>
                    <div class="border-top w-100 mt-3">
                        <div class="d-flex justify-content-between p-4">
                            <span class="text-white"><i class="fa fa-user mr-2"></i>Pertemuan 2</span>
                            
                        </div>
                    </div>
                    <div class="w-100 bg-white text-center p-4" >
                        <a class="btn btn-primary" href="detail.html">Course Detail</a>
                    </div>
                </div>
            </div>
            <div class="courses-item position-relative">
                <img class="img-fluid" src="img/courses-2.jpg" alt="">
                <div class="courses-text">
                    <h4 class="text-center text-white px-3">Landasan modernisasi pentingnya inovasi pembelajaran</h4>
                    <div class="border-top w-100 mt-3">
                        <div class="d-flex justify-content-between p-4">
                            <span class="text-white"><i class="fa fa-user mr-2"></i>Pertemuan 3</span>
                        </div>
                    </div>
                    <div class="w-100 bg-white text-center p-4" >
                        <a class="btn btn-primary" href="detail.html">Course Detail</a>
                    </div>
                </div>
            </div>
            <div class="courses-item position-relative">
                <img class="img-fluid" src="img/courses-3.jpg" alt="">
                <div class="courses-text">
                    <h4 class="text-center text-white px-3">Pembelajaran biologi berorientasi keterampilan abad 21</h4>
                    <div class="border-top w-100 mt-3">
                        <div class="d-flex justify-content-between p-4">
                            <span class="text-white"><i class="fa fa-user mr-2"></i>Pertemuan 4</span>
                        </div>
                    </div>
                    <div class="w-100 bg-white text-center p-4" >
                        <a class="btn btn-primary" href="detail.html">Course Detail</a>
                    </div>
                </div>
            </div>
            <div class="courses-item position-relative">
                <img class="img-fluid" src="img/courses-4.jpg" alt="">
                <div class="courses-text">
                    <h4 class="text-center text-white px-3">Pembelajaran biologi berorientasi revolusi industri 4.0</h4>
                    <div class="border-top w-100 mt-3">
                        <div class="d-flex justify-content-between p-4">
                            <span class="text-white"><i class="fa fa-user mr-2"></i>Pertemuan 5</span>
						</div>
                    </div>
                    <div class="w-100 bg-white text-center p-4" >
                        <a class="btn btn-primary" href="detail.html">Course Detail</a>
                    </div>
                </div>
            </div>
            <div class="courses-item position-relative">
                <img class="img-fluid" src="img/courses-5.jpg" alt="">
                <div class="courses-text">
                    <h4 class="text-center text-white px-3">Pembelajaran biologi berorientasi era society 5.0</h4>
                    <div class="border-top w-100 mt-3">
                        <div class="d-flex justify-content-between p-4">
                            <span class="text-white"><i class="fa fa-user mr-2"></i>Pertemuan 6</span>
                        </div>
                    </div>
                    <div class="w-100 bg-white text-center p-4" >
                        <a class="btn btn-primary" href="detail.html">Course Detail</a>
                    </div>
                </div>
            </div>
            <div class="courses-item position-relative">
                <img class="img-fluid" src="img/courses-6.jpg" alt="">
                <div class="courses-text">
                    <h4 class="text-center text-white px-3">Pembelajaran biologi berbasis PAIKEM</h4>
                    <div class="border-top w-100 mt-3">
                        <div class="d-flex justify-content-between p-4">
                            <span class="text-white"><i class="fa fa-user mr-2"></i>Pertemuan 7</span>
                        </div>
                    </div>
                    <div class="w-100 bg-white text-center p-4" >
                        <a class="btn btn-primary" href="detail.html">Course Detail</a>
                    </div>
                </div>
            </div>
        </div>
		
		Courses Start -->
        


    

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