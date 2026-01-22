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
		
		$query = mysqli_query($conn, "SELECT * FROM hero WHERE id = 2 ");
		$row = mysqli_fetch_array($query);
	?>


    <div class="jumbotron jumbotron-fluid page-header position-relative overlay-bottom" style="margin-bottom: 80px;">
        <div class="container text-center py-5">
            <h1 class="text-white display-1"><?php echo $row['hero_title']; ?></h1>
            <div class="d-inline-flex text-white mb-5">
                <h2 class="m-0 text-uppercase"><a class="text-white" href=""><?php echo $row['hero_subtitle']; ?></a></h2>
                
            </div>
            
        </div>
    </div>
    <!-- Header End -->


    <!-- Detail Start -->
    <div class="container-fluid py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="shadow rounded overflow-hidden" style="height: 800px;">
                    <embed src="view_rps.php#toolbar=0&navpanes=0" type="" width="100%" height="100%"  style="border: none;" />
                </div>
                <p class="text-center mt-3 text-muted small">
                    *Jika PDF tidak muncul, pastikan pengaturan browser Anda mengizinkan penampil PDF internal.
                </p>
            </div>

            <div class="container mt-4">
                <div class="d-flex justify-content-end mb-2">
                    <button onclick="printPDF()" class="btn btn-secondary btn-sm me-2">
                        <i class="bi bi-printer"></i> Cetak RPS
                    </button>
                    <a href="view_rps.php" download class="btn btn-primary btn-sm">
                        <i class="bi bi-download"></i> Unduh PDF
                    </a>
                </div>

                
            </div>

<script>
function printPDF() {
    const frame = document.getElementById('pdfFrame');
    frame.contentWindow.focus();
    frame.contentWindow.print();
}
</script>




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