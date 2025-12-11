<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include __DIR__ . '/../../config/connection.php';

$query = "
    SELECT b.*, l.status 
    FROM tb_barang b
    LEFT JOIN tb_lelang l ON b.id_barang = l.id_barang
";
$result = mysqli_query($connect, $query) or die(mysqli_error($connect));
?>

<style>
    .card-lelang {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card-lelang:hover {
        transform: scale(1.03);
        box-shadow: 0 6px 16px rgba(220, 53, 69, 0.6);
        /* shadow merah */
    }
</style>

<section class="py-5" style="background: #111;">
    <div class="container px-4 px-lg-5 mt-4">
        <h2 class="text-center fw-bold mb-5 text-danger">
            <i class="fa fa-gavel me-2"></i> Barang Lelang Sedang Berjalan
        </h2>

        <div class="row gx-4 gx-lg-5 row-cols-1 row-cols-md-2 row-cols-xl-4 justify-content-center">
            <?php while ($dataBarang = mysqli_fetch_assoc($result)): ?>
                <?php
                $foto_pertama = null;
                if (!empty($dataBarang['foto'])) {
                    $fotos = json_decode($dataBarang['foto'], true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($fotos) && !empty($fotos)) {
                        $foto_pertama = $fotos[0];
                    }
                }
                ?>
                <div class="col mb-3">
                    <div class="card card-lelang h-100 border-0 rounded-4 shadow-sm overflow-hidden"
                        style="background: #1a1a1a; color: #fff; min-height: 280px;">

                        <!-- Badge -->
                        <div class="position-absolute top-0 start-0 m-2">
                            <?php if ($dataBarang['status'] === 'dibuka'): ?>
                                <span class="badge bg-danger text-white rounded-pill px-2 py-1 shadow-sm small">
                                    Sedang Lelang
                                </span>
                            <?php else: ?>
                                <span class="badge bg-secondary text-white rounded-pill px-2 py-1 shadow-sm small">
                                    Tidak Tersedia
                                </span>
                            <?php endif; ?>
                        </div>

                        <!-- Gambar -->
                        <?php if ($foto_pertama): ?>
                            <img class="card-img-top"
                                src="/UK1/storages/barang/<?= htmlspecialchars($foto_pertama) ?>"
                                alt="Gambar <?= htmlspecialchars($dataBarang['nama_barang']) ?>"
                                style="height: 140px; object-fit: cover; border-bottom: 2px solid #dc3545;" />
                        <?php else: ?>
                            <img class="card-img-top"
                                src="https://via.placeholder.com/300x200?text=Tidak+Ada+Gambar"
                                alt="Tidak Ada Gambar"
                                style="height: 140px; object-fit: cover; border-bottom: 2px solid #dc3545;" />
                        <?php endif; ?>

                        <!-- Detail -->
                        <div class="card-body p-3 text-center">
                            <h6 class="fw-bold text-white mb-1 text-truncate">
                                <?= htmlspecialchars($dataBarang['nama_barang']) ?>
                            </h6>
                            <p class="text-muted small mb-1">#<?= htmlspecialchars($dataBarang['id_barang']) ?></p>
                            <div class="harga fs-6 fw-bold text-success">
                                Rp <?= number_format($dataBarang['harga_awal'], 0, ',', '.') ?>
                            </div>
                        </div>

                        <!-- Tombol -->
                        <div class="card-footer p-2 bg-dark border-0">
                            <div class="d-grid">
                                <?php if (isset($_SESSION['id_user'])): ?>
                                    <a class="btn btn-danger btn-sm fw-semibold shadow-sm"
                                        href="/UK1/frontend/pages/detail.php?id_barang=<?= htmlspecialchars($dataBarang['id_barang']) ?>">
                                        <i class="fa fa-gavel me-1"></i> Ikut Lelang
                                    </a>
                                <?php else: ?>
                                    <a class="btn btn-outline-light btn-sm fw-semibold shadow-sm"
                                        href="/UK1/frontend/auth/login.php">
                                        <i class="fa fa-sign-in-alt me-1"></i> Login
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>

                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>