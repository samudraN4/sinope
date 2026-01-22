<?php 
include 'config.php';

// Ambil data dosen dari database
$query = mysqli_query($conn, "SELECT * FROM lecturer_info LIMIT 1");
$lec = mysqli_fetch_assoc($query);

// Jika data kosong (fallback agar tidak error)
if (!$lec) {
    $lec = [
        'nama_dosen' => 'Nama Dosen',
        'gelar' => '',
        'prodi' => 'Belum diatur',
        'organisasi' => 'Belum diatur',
        'lokasi' => 'Belum diatur',
        'email' => 'email@contoh.com'
    ];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'head.php';?>
    <title>Lecturer - sInoPe</title>
</head>

<body>
    <?php include 'topbar.php';?>
    <?php include 'navbar.php';?>

     <!-- Header Start -->
    <?php
		include 'config.php';
		
		$query = mysqli_query($conn, "SELECT * FROM hero WHERE id = 7 ");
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


    <div class="container-fluid">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 mb-5 mb-lg-0">
                    <div class="bg-light d-flex flex-column justify-content-center px-5" style="height: 450px;">
                        <div class="d-flex align-items-center mb-4">
                            <div class="btn-icon bg-primary mr-4">
                                <i class="fa fa-2x fa-user-alt text-white"></i>
                            </div>
                            <div class="mt-n1">
                                <h4>About Lecturer</h4>
                                <p class="m-0 text-dark">Home Based : <?= $lec['prodi']; ?></p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-4">
                            <div class="btn-icon bg-secondary mr-4">
                                <i class="fa fa-2x fa-university text-white"></i>
                            </div>
                            <div class="mt-n1">
                                <h4>Organization</h4>
                                <p class="m-0 text-dark"><?= $lec['organisasi']; ?></p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-4">
                            <div class="btn-icon bg-success mr-4">
                                <i class="fa fa-2x fa-map-marker-alt text-white"></i>
                            </div>
                            <div class="mt-n1">
                                <h4>Our Location</h4>
                                <p class="m-0 text-dark"><?= $lec['lokasi']; ?></p>
                            </div>
                        </div>                        
                        <div class="d-flex align-items-center">
                            <div class="btn-icon bg-warning mr-4">
                                <i class="fa fa-2x fa-envelope text-white"></i>
                            </div>
                            <div class="mt-n1">
                                <h4>Email Us</h4>
                                <p class="m-0 text-dark"><?= $lec['email']; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-7">
                    <div class="section-title position-relative mb-4">
                        <h6 class="d-inline-block position-relative text-secondary text-uppercase pb-2">Any Question?</h6>
                        <h1 class="display-4">Send Us A Message</h1>
                    </div>
                    <div class="contact-form">
                        <form action="send_message.php" method="POST">
                            <div class="row">
                                <div class="col-6 form-group">
                                    <input type="text" name="name" class="form-control border-top-0 border-right-0 border-left-0 p-0" placeholder="Your Name" required="required">
                                </div>
                                <div class="col-6 form-group">
                                    <input type="email" name="email" class="form-control border-top-0 border-right-0 border-left-0 p-0" placeholder="Your Email" required="required">
                                </div>
                            </div>
                            <div class="form-group">
                                <input type="text" name="subject" class="form-control border-top-0 border-right-0 border-left-0 p-0" placeholder="Subject" required="required">
                            </div>
                            <div class="form-group">
                                <textarea name="message" class="form-control border-top-0 border-right-0 border-left-0 p-0" rows="5" placeholder="Message" required="required"></textarea>
                            </div>
                            <div>
                                <button class="btn btn-primary py-3 px-5" type="submit">Send Message</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include 'footer.php';?>
    <a href="#" class="btn btn-lg btn-primary rounded-0 btn-lg-square back-to-top"><i class="fa fa-angle-double-up"></i></a>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <script src="js/main.js"></script>
</body>

</html>