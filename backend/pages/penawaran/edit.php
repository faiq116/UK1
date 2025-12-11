<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
include '../../../config/connection.php';

// Cek id_history ada
if (!isset($_GET['id'])) {
    die("ID tidak ditemukan");
}
$id_history = intval($_GET['id']);

// Ambil data history + barang + user
$q = "
    SELECT h.*, b.nama_barang, m.nama_lengkap, m.email, m.telp
    FROM history_lelang h
    JOIN tb_barang b ON h.id_barang = b.id_barang
    JOIN tb_masyarakat m ON h.id_user = m.id_user
    WHERE h.id_history = $id_history
";
$result = mysqli_query($connect, $q) or die(mysqli_error($connect));
if (mysqli_num_rows($result) == 0) {
    die("Data tidak ditemukan");
}
$item = $result->fetch_object();

// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = mysqli_real_escape_string($connect, $_POST['status']);

    // Update status history
    mysqli_query($connect, "UPDATE history_lelang SET status='$status' WHERE id_history=$id_history")
        or die(mysqli_error($connect));

    echo "<script>alert('Status berhasil diperbarui');window.location='index.php';</script>";
    exit;
}
?>

<div class="container-fluid pt-4 px-4">
    <div class="row">
        <div class="col-12 col-md-8 mx-auto">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden"
                style="background: rgba(40, 40, 40, 0.9); backdrop-filter: blur(12px);">

                <!-- Header -->
                <div class="card-header border-0 text-white py-4"
                    style="background: linear-gradient(135deg, #535353ff 0%, #000000ff 100%);">
                    <h4 class="mb-0 fw-bold">
                        <i class="bi bi-pencil-square me-2"></i> Ubah Status Penawaran
                    </h4>
                </div>

                <!-- Body -->
                <div class="card-body p-4 text-white">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nama Barang</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($item->nama_barang) ?>" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Penawar</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($item->nama_lengkap) ?> (<?= htmlspecialchars($item->email) ?>)" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">No Telepon</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($item->telp) ?>" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Penawaran</label>
                            <input type="text" class="form-control" value="Rp<?= number_format($item->penawaran_harga, 0, ',', '.') ?>" disabled>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="tunda" <?= $item->status == 'tunda' ? 'selected' : '' ?>>Tunda</option>
                                <option value="pemenang" <?= $item->status == 'pemenang' ? 'selected' : '' ?>>Pemenang</option>
                                <option value="kalah" <?= $item->status == 'kalah' ? 'selected' : '' ?>>Kalah</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-success">Simpan</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>