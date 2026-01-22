<?php $current_page = basename($_SERVER['PHP_SELF']); ?>

<aside class="sidebar-wrapper sidebar">
    <div class="sidebar-header">
        <div class="admin-profile">
            <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                <i class="bi bi-person-fill text-white fs-5"></i>
            </div>
            <div>
                <h6 class="mb-0 fw-bold text-white">Administrator</h6>
                <small class="text-muted"><span class="admin-status"></span> Online</small>
            </div>
        </div>
    </div>

    <div class="sidebar-menu">
        <div class="nav-category">Main Navigation</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?= ($current_page == 'hero.php') ? 'active' : '' ?>" href="hero.php">
                    <i class="bi bi-window-stack"></i> Hero Section
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($current_page == 'home_content.php') ? 'active' : '' ?>" href="home_content.php">
                    <i class="bi bi-house-door"></i> Home Content
                </a>
            </li>
        </ul>

        <div class="nav-category">Course Settings</div>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link" href="admin_materi.php"><i class="bi bi-file-earmark-pdf"></i> Manage FIle</a></li>
            <li class="nav-item"><a class="nav-link" href="manage_referensi.php"><i class="bi bi-journals"></i> Referensi</a></li>
            <li class="nav-item"><a class="nav-link" href="admin_latihan.php"><i class="bi bi-pencil-square"></i> Latihan</a></li>
            <li class="nav-item"><a class="nav-link" href="lecturer.php"><i class="bi bi-people"></i> Lecturer</a></li>
            <li class="nav-item"><a class="nav-link" href="admin_user.php"><i class="bi bi-person"></i> Admin</a></li>
        </ul>

        <div class="nav-category">Account Management</div>
        <ul class="nav flex-column mb-4">
            <li class="nav-item">
                <a class="nav-link text-danger" href="logout.php">
                    <i class="bi bi-box-arrow-right"></i> Sign Out
                </a>
            </li>
        </ul>
    </div>
</aside>