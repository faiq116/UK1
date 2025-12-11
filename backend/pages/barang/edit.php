<?php
require_once(__DIR__ . '/../../../config/connection.php');

// Ambil ID barang
$id_barang = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id_barang <= 0) {
    die("ID barang tidak valid.");
}

$sql = "
    SELECT b.*, l.id_lelang, l.harga_akhir, l.status, l.tgl_lelang
    FROM tb_barang b
    LEFT JOIN tb_lelang l ON b.id_barang = l.id_barang
    WHERE b.id_barang = $id_barang
    LIMIT 1
";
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
                        <i class="bi bi-pencil-square me-2"></i> Edit Barang & Lelang
                    </h4>
                </div>

                <!-- Body -->
                <div class="card-body text-white">
                    <form action="../../actions/barang/update.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id_barang" value="<?= $barang['id_barang'] ?>">

                        <!-- Nama Barang -->
                        <div class="mb-3">
                            <label for="nama_barang" class="form-label fw-semibold">Nama Barang</label>
                            <input type="text" name="nama_barang" id="nama_barang"
                                class="form-control bg-dark text-white border-secondary"
                                value="<?= htmlspecialchars($barang['nama_barang'] ?? '') ?>" required>
                        </div>

                        <!-- Tanggal Input Barang -->
                        <div class="mb-3">
                            <label for="tgl" class="form-label fw-semibold">Tanggal Input Barang</label>
                            <input type="date" name="tgl" id="tgl"
                                class="form-control bg-dark text-white border-secondary"
                                value="<?= htmlspecialchars($barang['tgl'] ?? '') ?>">
                        </div>

                        <!-- Harga Awal -->
                        <div class="mb-3">
                            <label for="harga_awal" class="form-label fw-semibold">Harga Awal</label>
                            <input type="number" name="harga_awal" id="harga_awal"
                                class="form-control bg-dark text-white border-secondary"
                                value="<?= htmlspecialchars($barang['harga_awal'] ?? '') ?>" required>
                        </div>

                        <!-- Deskripsi -->
                        <div class="mb-3">
                            <label for="deskripsi_barang" class="form-label fw-semibold">Deskripsi Barang</label>
                            <textarea name="deskripsi_barang" id="deskripsi_barang" rows="4"
                                class="form-control bg-dark text-white border-secondary"><?= htmlspecialchars($barang['deskripsi_barang'] ?? '') ?></textarea>
                        </div>

                        <!-- Foto -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Foto Barang</label><br>
                            <?php if (!empty($barang['foto'])): ?>
                                <div class="d-flex flex-wrap mb-2">
                                    <?php
                                    $foto_array = json_decode($barang['foto'], true);
                                    if (is_array($foto_array)) {
                                        foreach ($foto_array as $f) {
                                            echo '<img src="../../../storages/barang/' . htmlspecialchars($f) . '" 
                                                alt="Foto Lama" width="120" class="m-1 rounded shadow">';
                                        }
                                    }
                                    ?>
                                </div>
                            <?php endif; ?>
                            <input type="file" name="foto[]" multiple class="form-control bg-dark text-white border-secondary">
                            <small class="text-muted">Kosongkan jika tidak ingin mengganti foto.</small>
                        </div>

                        <hr class="border-light">

                        <h5 class="fw-bold mb-3">Data Lelang</h5>

                        <!-- Status -->
                        <div class="mb-3">
                            <label for="status" class="form-label fw-semibold">Status Lelang</label>
                            <select name="status" id="status" class="form-select bg-dark text-white border-secondary">
                                <option value="">-- Pilih Status --</option>
                                <option value="dibuka" <?= ($barang['status'] == 'dibuka') ? 'selected' : '' ?>>Dibuka</option>
                                <option value="ditutup" <?= ($barang['status'] == 'ditutup') ? 'selected' : '' ?>>Ditutup</option>
                            </select>
                        </div>

                        <!-- Tanggal Lelang -->
                        <div class="mb-3">
                            <label for="tgl_lelang" class="form-label fw-semibold">Tanggal Berakhir Lelang</label>
                            <input type="date" name="tgl_lelang" id="tgl_lelang"
                                class="form-control bg-dark text-white border-secondary"
                                value="<?= htmlspecialchars($barang['tgl_lelang'] ?? '') ?>">
                        </div>

                        <!-- Harga Akhir -->
                        <div class="mb-3">
                            <label for="harga_akhir" class="form-label fw-semibold">Harga Akhir</label>
                            <input type="number" name="harga_akhir" id="harga_akhir"
                                class="form-control bg-dark text-white border-secondary"
                                value="<?= htmlspecialchars($barang['harga_akhir'] ?? '') ?>" placeholder="(Opsional)">
                            <small class="text-muted">Biarkan kosong jika tidak ingin mengubah harga akhir.</small>
                        </div>

                        <!-- Tombol -->
                        <div class="d-flex justify-content-between mt-4">
                            <a href="./index.php" class="btn btn-outline-light rounded-pill px-4">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" name="tombol"
                                class="btn btn-success rounded-pill px-4 shadow-sm">
                                <i class="bi bi-save2"></i> Update
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<?php include '../../partials/footer.php'; ?>
<?php include '../../partials/script.php'; ?>