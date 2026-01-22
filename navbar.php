<div class="container-fluid p-0">
    <nav class="navbar navbar-expand-lg bg-white navbar-light py-3 py-lg-0 px-lg-5">
        <a href="index" class="navbar-brand ml-lg-3">
            <h1 class="m-0 text-uppercase text-primary"><i class="fa fa-book-reader mr-3"></i>sInoPe</h1>
        </a>
        <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-between px-lg-3" id="navbarCollapse">
            <div class="navbar-nav mx-auto py-0">
                <?php 
                // Mengambil nama file tanpa ekstensi .php
                $current_page = basename($_SERVER['PHP_SELF'], ".php"); 
                ?>
                
                <a href="index" class="nav-item nav-link <?= ($current_page == 'index') ? 'active' : ''; ?>">Home</a>
                <a href="rps" class="nav-item nav-link <?= ($current_page == 'rps') ? 'active' : ''; ?>">RPS</a>
                <a href="course" class="nav-item nav-link <?= ($current_page == 'course') ? 'active' : ''; ?>">Courses</a>
                <a href="referensi" class="nav-item nav-link <?= ($current_page == 'referensi') ? 'active' : ''; ?>">Referensi</a>
                
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle <?= ($current_page == 'latihan') ? 'active' : ''; ?>" data-toggle="dropdown">Latihan</a>
                    <div class="dropdown-menu m-0">
                        <?php
                        include 'config.php';
                        $current_id = isset($_GET['id']) ? $_GET['id'] : '';
                        $query_nav = mysqli_query($conn, "SELECT id, nama_latihan FROM latihan ORDER BY urutan ASC");
                        while($row_nav = mysqli_fetch_assoc($query_nav)) {
                            // Cek apakah ID menu ini yang sedang aktif
                            $is_active = ($current_id == $row_nav['id']) ? 'active' : '';
                            // Link latihan tetap menggunakan parameter ?id, tapi file .php dihilangkan
                            echo '<a href="latihan?id='.$row_nav['id'].'" class="dropdown-item '.$is_active.'">'.$row_nav['nama_latihan'].'</a>';
                        }
                        ?>
                    </div>
                </div>
                
                <a href="contact" class="nav-item nav-link <?= ($current_page == 'contact') ? 'active' : ''; ?>">Lecturer</a>
            </div>
        </div>
    </nav>
</div>