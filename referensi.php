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
		
		$query = mysqli_query($conn, "SELECT * FROM hero WHERE id = 5 ");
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


    <!-- Detail Start -->
    <div class="container-fluid ">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="mb-5">
                        <?php
                        include 'config.php';
                        // Ambil data dari tabel page_content untuk section referensi_utama
                        $query_utama = mysqli_query($conn, "SELECT * FROM page_content WHERE section_name = 'referensi_utama'");
                        $data_utama = mysqli_fetch_assoc($query_utama);
                        
                        // Jika data ditemukan, gunakan data dari DB. Jika tidak, gunakan teks default.
                        $judul = $data_utama['judul'] ?? 'Inovasi Pembelajaran';
                        $gambar = $data_utama['image_path'] ?? '21st.jpg';
                        $isi_konten = $data_utama['content_text'] ?? 'Deskripsi belum diisi.';
                        ?>

                        <div class="section-title position-relative mb-5">
                            <h6 class="d-inline-block position-relative text-secondary text-uppercase pb-2">Ringkasan & Reference</h6>
                            <h1 class="display-4"><?= $judul; ?></h1>
                        </div>

                        <img class="img-fluid rounded w-100 mb-4" src="img/<?= $gambar; ?>" alt="<?= $judul; ?>">

                        <p align="justify"><?= $isi_konten; ?></p> 
                    </div>

                    <h2 class="mb-3">Related Reference</h2>
                    <div class="col-lg-12">
                        <ul class="list-group list-group-flush">
                            <?php
                            include 'config.php';
                            $get_ref = mysqli_query($conn, "SELECT * FROM referensi_list");
                            while($ref = mysqli_fetch_assoc($get_ref)) {
                            ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <h6 class="mb-0 pe-3" style="line-height: 1.5; font-weight: 500;"><?= $ref['teks_referensi']; ?></h6>
                                <a href="uploads/<?= $ref['nama_file']; ?>" class="badge badge-primary badge-pill py-2 px-3">Download</a>
                            </li>
                            <?php } ?>
                        </ul>
                    </div>
               </div>

                
            </div>
        </div>
    </div>
    <!-- Detail End -->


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