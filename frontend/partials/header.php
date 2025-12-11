<?php
// Pastikan file koneksi ada
require_once(__DIR__ . '/../../config/connection.php');

// Ambil semua data foto dari database
$qFoto = "SELECT * FROM tb_foto ORDER BY id ASC";
$result = mysqli_query($connect, $qFoto);

// Pastikan query berhasil dieksekusi
if (!$result) {
    die("Query failed: " . mysqli_error($connect));
}

// Gunakan variabel boolean untuk menandai slide aktif
$firstItem = true;
?>

<header>
    <div id="fotoCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">

            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <?php $activeClass = $firstItem ? 'active' : '';
                $firstItem = false; ?>

                <div class="carousel-item <?= $activeClass ?>">
                    <!-- Background + Overlay -->
                    <div class="carousel-bg"
                        style="background: linear-gradient(rgba(0,0,0,0.6), rgba(26,0,0,0.8)), 
                                 url('../storages/foto/<?= htmlspecialchars($row['foto']); ?>') center/cover no-repeat; 
                                min-height: 90vh;">
                        <div class="container px-4 px-lg-5 d-flex align-items-end justify-content-center h-100 pb-5">
                            <!-- Caption -->
                            <div class="text-center text-white p-4 rounded custom-caption"
                                style="background: rgba(0,0,0,0.55); border: 2px solid #dc3545;">
                                <h1 class="display-4 fw-bold text-danger text-shadow">
                                    <?= htmlspecialchars($row['namafoto']); ?>
                                </h1>
                                <p class="lead fw-normal text-light mb-0">
                                    <?= htmlspecialchars($row['deskripsi']); ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>

        </div>

        <!-- Tombol Prev -->
        <button class="carousel-control-prev" type="button" data-bs-target="#fotoCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"
                style="filter: invert(25%) sepia(90%) saturate(5000%) hue-rotate(340deg) brightness(90%) contrast(95%);">
            </span>
            <span class="visually-hidden">Previous</span>
        </button>

        <!-- Tombol Next -->
        <button class="carousel-control-next" type="button" data-bs-target="#fotoCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"
                style="filter: invert(25%) sepia(90%) saturate(5000%) hue-rotate(340deg) brightness(90%) contrast(95%);">
            </span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</header>

<!-- Sedikit CSS tambahan -->
<style>
    .custom-caption h1 {
        text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.8);
    }

    .carousel-control-prev-icon,
    .carousel-control-next-icon {
        width: 3rem;
        height: 3rem;
    }

    .carousel-bg {
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>