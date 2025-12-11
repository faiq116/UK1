<?php
require_once(__DIR__ . '/../../../config/connection.php');

// Ambil ID barang
$id_barang = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id_barang <= 0) {
    die("ID barang tidak valid.");
}

$sql = "SELECT * FROM tb_barang WHERE id_barang = $id_barang LIMIT 1";
$result = mysqli_query($connect, $sql);
$barang = mysqli_fetch_assoc($result);

if (!$barang) {
    die("Data barang tidak ditemukan.");
}
?>

<?php include '../../partials/header.php'; ?>
<?php include '../../partials/sidebar.php'; ?>
<?php include '../../partials/navbar.php'; ?>

<div class="container-fluid pt-4 px-4">
    <div class="row">
        <div class="col-12 col-lg-10 mx-auto">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden"
                style="background: rgba(40, 40, 40, 0.9); backdrop-filter: blur(12px);">

                <!-- Header -->
                <div class="card-header border-0 text-white py-4"
                    style="background: linear-gradient(135deg, #535353 0%, #000000 100%);">
                    <h4 class="mb-0 fw-bold d-flex align-items-center">
                        <i class="bi bi-eye-fill me-2"></i> Detail Data Barang
                    </h4>
                </div>

                <!-- Body -->
                <div class="card-body text-white">

                    <!-- Nama Barang -->
                    <div class="mb-3">
                        <label for="nama_barang" class="form-label fw-semibold">Nama Barang</label>
                        <input type="text" id="nama_barang"
                            class="form-control bg-dark text-white border-secondary"
                            value="<?= htmlspecialchars($barang['nama_barang'] ?? '') ?>" disabled>
                    </div>

                    <!-- Tanggal -->
                    <div class="mb-3">
                        <label for="tgl" class="form-label fw-semibold">Tanggal Input</label>
                        <input type="date" id="tgl"
                            class="form-control bg-dark text-white border-secondary"
                            value="<?= htmlspecialchars($barang['tgl'] ?? '') ?>" disabled>
                    </div>

                    <!-- Harga Awal -->
                    <div class="mb-3">
                        <label for="harga_awal" class="form-label fw-semibold">Harga Awal</label>
                        <input type="text" id="harga_awal"
                            class="form-control bg-dark text-white border-secondary"
                            value="<?= 'Rp ' . number_format($barang['harga_awal'] ?? 0, 0, ',', '.') ?>" disabled>
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-3">
                        <label for="deskripsi_barang" class="form-label fw-semibold">Deskripsi Barang</label>
                        <textarea id="deskripsi_barang" rows="4"
                            class="form-control bg-dark text-white border-secondary" disabled><?= htmlspecialchars($barang['deskripsi_barang'] ?? '') ?></textarea>
                    </div>

                    <!-- Foto -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Foto Barang</label>
                        <div class="row">
                            <?php
                            if (!empty($barang['foto'])) {
                                $foto_array = json_decode($barang['foto'], true);
                                if (is_array($foto_array)) {
                                    foreach ($foto_array as $f) {
                                        echo '<div class="col-md-3 col-6 mb-3">';
                                        echo '   <img src="../../../storages/barang/' . htmlspecialchars($f) . '" 
                                                   alt="Foto Barang" class="img-fluid rounded shadow">';
                                        echo '</div>';
                                    }
                                }
                            } else {
                                echo "<p class='text-muted'>Tidak ada foto</p>";
                            }
                            ?>
                        </div>
                    </div>

                    <!-- Tombol -->
                    <div class="d-flex justify-content-end mt-4">
                        <a href="./index.php" class="btn btn-outline-light rounded-pill px-4">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>