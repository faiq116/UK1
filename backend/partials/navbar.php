<!-- Content Start -->
<div class="content">
    <!-- Navbar Start -->
    <nav class="navbar navbar-expand bg-secondary navbar-dark sticky-top px-4 py-0">
        <a href="index.html" class="navbar-brand d-flex d-lg-none me-4">
            <h2 class="text-primary mb-0"><i class="fa fa-user-edit"></i></h2>
        </a>
        <a href="#" class="sidebar-toggler flex-shrink-0">
            <i class="fa fa-bars"></i>
        </a>

        <div class="navbar-nav align-items-center ms-auto">

            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                    <img class="rounded-circle me-lg-2" src="../../template.admin/img/businessman.png" alt="" style="width: 35px; height: 35px;">
                    <span class="d-none d-lg-inline-flex"> <?php echo $_SESSION['level']; ?></span>
                </a>
                <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-3 mt-2 p-2 bg-secondary">
                    <div class="dropdown-header text-center border-bottom mb-2">
                        <strong class="d-block text-white"><?php echo $_SESSION['nama_petugas']; ?></strong>
                        <small class="text-muted"><?php echo $_SESSION['level']; ?></small>
                    </div>
                    <a href="../../actions/auth/logout.php" class="dropdown-item d-flex align-items-center text-danger">
                        <i class="fa fa-sign-out-alt me-2"></i> Keluar
                    </a>
                </div>
            </div>
        </div>
    </nav>
    <!-- Navbar End -->