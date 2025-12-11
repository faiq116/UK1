<?php
$current_page = basename($_SERVER['PHP_SELF']);
$current_uri  = $_SERVER['REQUEST_URI'];
?>
<style>
    /* Induk menu */
    .nav-link.active {
        background-color: transparent !important;
        color: #fff !important;
        font-weight: normal;
    }

    /* Submenu aktif */
    .nav-link.submenu.active {
        background-color: #eb1616 !important;
        color: #fff !important;
        font-weight: bold;
        border-radius: 20px;
    }
</style>

<div class="sidebar pe-4 pb-3">
    <nav class="navbar bg-secondary navbar-dark">
        <a href="#" class="navbar-brand mx-4 mb-3">
            <div class="text-center">
                <img src="../../template.admin/img/auction.png" alt="Logo" width="50" height="50">
                <h3 class="text-primary mb-0">Lelang Online</h3>
            </div>
        </a>

        <div class="navbar-nav w-100 mt-4">
            <!-- Dashboard -->
            <a href="../dashboard/index.php"
                class="nav-item nav-link submenu <?= (strpos($current_uri, 'dashboard') !== false) ? 'active' : '' ?>">
                <i class="fa fa-tachometer-alt me-2"></i> Dashboard
            </a>

            <!-- Data Pengguna -->

            <a href="../petugas/index.php"
                class="nav-item nav-link ps-5 small submenu <?= (strpos($current_uri, 'petugas') !== false) ? 'active' : '' ?>">
                <i class="fa fa-user me-2"></i> Operator
            </a>

            <!-- Data Barang (induk) -->
            <a href="#"
                class="nav-item nav-link <?= (strpos($current_uri, 'barang') !== false || strpos($current_uri, 'foto') !== false) ? 'fw-bold' : '' ?>">
                <i class="fa fa-box me-2"></i> Data Barang
            </a>

            <!-- Submenu Data Barang -->
            <a href="../barang/index.php"
                class="nav-item nav-link ps-5 small submenu <?= (strpos($current_uri, 'barang') !== false) ? 'active' : '' ?>">
                <i class="fa fa-box me-2"></i> Data Barang
            </a>

            <!-- Submenu Foto -->
            <a href="../foto/index.php"
                class="nav-item nav-link ps-5 small submenu <?= (strpos($current_uri, 'foto') !== false) ? 'active' : '' ?>">
                <i class="fa fa-image"></i> Foto
            </a>

            <!-- Penawaran -->
            <?php if (isset($_SESSION['level']) && $_SESSION['level'] === 'petugas') { ?>
                <a href="../penawaran/index.php"
                    class="nav-item nav-link ps-5 small submenu <?= (strpos($current_uri, 'penawaran') !== false) ? 'active' : '' ?>">
                    <i class="fa fa-handshake me-2"></i> Penawaran
                </a>
            <?php } ?>
            <!-- Data Laporan -->

            <a href="#"
                class="nav-item nav-link <?= (strpos($current_uri, 'laporan') !== false) ? 'fw-bold' : '' ?>">
                <i class="fa fa-chart-bar me-2"></i> Data Laporan
            </a>


            <a href="../laporan/index.php"
                class="nav-item nav-link ps-5 small submenu <?= (strpos($current_uri, 'laporan') !== false) ? 'active' : '' ?>">
                <i class="fa fa-file-alt me-2"></i> Laporan
            </a>

        </div>
    </nav>
</div>