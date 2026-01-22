<?php 
include 'config.php';

// Ambil ID dari URL
$id_latihan = mysqli_real_escape_string($conn, $_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM latihan WHERE id = '$id_latihan'");
$data = mysqli_fetch_assoc($query);
?>

<style>
    /* Memastikan div pembungkus LiveWorksheet benar-benar 100% */
    .embed-responsive div, 
    .embed-responsive iframe {
        width: 100% !important;
        margin: 0 auto;
    }

    /* Menghilangkan scrollbar horizontal jika muncul */
    body {
        overflow-x: hidden;
    }
</style>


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
		
		$query = mysqli_query($conn, "SELECT * FROM hero WHERE id = 6 ");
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

    <div class="container-fluid py-5">
        <div class="container">
            <div class="section-title text-center">
                <h2 class="display-4"><?= $data['nama_latihan']; ?></h2>
            </div>
            
            <div class="container-fluid p-0"> 
                <div class="row g-0 justify-content-center">
                    <div class="col-12 text-center">
                        <div class="embed-responsive" style="min-height: 800px;">
                            <?= $data['embed_code']; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php';?>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>

</body>
</html>