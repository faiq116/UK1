<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm sticky-top"
    style="background: linear-gradient(90deg, #0f0f0f, #1c1c1c, #000000);">
    <div class="container px-4 px-lg-5">

        <!-- Logo + Brand -->
        <a class="navbar-brand d-flex align-items-center fw-bold text-danger fs-4" href="../index.php">
            <i class="fa fa-gavel me-2 text-danger"></i> Lelang <span class="text-white">Online</span>
        </a>

        <!-- Navbar toggle (mobile) -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
            aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Isi navbar -->
        <div class="collapse navbar-collapse" id="navbarSupportedContent">

            <!-- Tengah: Menu -->
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 fw-semibold justify-content-center">
                <li class="nav-item mx-2">
                    <a class="nav-link px-3 rounded-pill <?= basename($_SERVER['PHP_SELF']) == 'index.php'
                                                                ? 'active text-white bg-danger' : 'text-light' ?>"
                        href="/UK1/frontend/index.php">
                        <i class="fa fa-home me-1"></i> Beranda
                    </a>
                </li>
                <li class="nav-item mx-2">
                    <a class="nav-link px-3 rounded-pill <?= basename($_SERVER['PHP_SELF']) == 'history.php'
                                                                ? 'active text-white bg-danger' : 'text-light' ?>"
                        href="/UK1/frontend/history.php">
                        <i class="fa fa-history me-1"></i> Histori
                    </a>
                </li>
            </ul>


            <!-- Kanan: Login/Register atau Profil -->
            <?php if (isset($_SESSION['id_user'])): ?>
                <div class="navbar-nav ms-auto">
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle d-flex align-items-center text-light"
                            data-bs-toggle="dropdown">
                            <img class="rounded-circle border border-danger shadow-sm me-2"
                                src="./template.user/img/profile-user.png"
                                alt="profile" style="width: 40px; height: 40px; object-fit: cover;">
                            <span class="d-none d-lg-inline-flex fw-semibold">
                                <?= htmlspecialchars($_SESSION['nama_lengkap']); ?>
                            </span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2 p-2 bg-dark">
                            <div class="dropdown-header text-center border-bottom mb-2">
                                <strong class="d-block text-danger">
                                    <?= htmlspecialchars($_SESSION['nama_lengkap']); ?>
                                </strong>
                                <small class="text-light">
                                    <?= isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : ''; ?>
                                </small>
                            </div>
                            <a href="auth/login.php?logout=1"
                                class="btn btn-outline-danger d-flex justify-content-center align-items-center w-100 rounded-pill">
                                <i class="fa fa-sign-out-alt me-2"></i> Logout
                            </a>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="d-flex ms-auto">
                    <a href="./auth/login.php" class="btn btn-outline-danger me-2 fw-semibold rounded-pill px-4">
                        <i class="fa fa-sign-in-alt me-1"></i> Login
                    </a>
                    <a href="./auth/register.php" class="btn btn-danger fw-semibold text-white rounded-pill px-4 shadow-sm">
                        <i class="fa fa-user-plus me-1"></i> Register
                    </a>
                </div>
            <?php endif; ?>

        </div>
    </div>
</nav>

<!-- Extra CSS biar lebih manis -->
<style>
    .navbar .nav-link {
        transition: all 0.3s ease-in-out;
    }

    .navbar .nav-link:hover {
        color: #ff4d4d !important;
        transform: translateY(-2px);
    }

    .navbar .btn {
        transition: all 0.3s ease-in-out;
    }

    .navbar .btn:hover {
        transform: scale(1.05);
        box-shadow: 0px 4px 12px rgba(255, 0, 0, 0.4);
    }
</style>

<!-- FontAwesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">