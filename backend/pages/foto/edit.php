<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
include '../../../config/connection.php';

// Ambil data berdasarkan ID
$id = $_GET['id'] ?? 0;
$qFoto = "SELECT * FROM tb_foto WHERE id = $id LIMIT 1";
$result = mysqli_query($connect, $qFoto);
$foto = mysqli_fetch_object($result);
?>

<div class="row mt-5">
    <div class="col-10 mx-auto">
        <div class="card glass-card border-0 shadow-xl rounded-4 overflow-hidden">

            <!-- Header -->
            <div class="card-header border-0 text-white py-4 header-gradient">
                <h4 class="mb-0 fw-bold d-flex align-items-center">
                    <i class="bi bi-pencil-square me-2"></i> Ubah Data Foto
                </h4>
            </div>

            <!-- Body -->
            <div class="card-body text-white p-4">
                <form action="../../actions/foto/update.php?id=<?= $foto->id ?>" method="POST" enctype="multipart/form-data">

                    <!-- Foto Lama -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Foto Saat Ini</label><br>
                        <img src="../../../storages/foto/<?= $foto->foto ?>"
                            alt="<?= htmlspecialchars($foto->namafoto) ?>"
                            width="170" height="100"
                            class="rounded-3 border border-secondary shadow-sm"
                            style="object-fit: cover;">
                    </div>

                    <!-- Upload Foto Baru -->
                    <div class="mb-3">
                        <label for="fotoInput" class="form-label fw-semibold">Ganti Foto (Opsional)</label>
                        <input type="file" name="foto" id="fotoInput" class="form-control modern-input">
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti foto.</small>
                    </div>

                    <!-- Nama Foto -->
                    <div class="mb-3">
                        <label for="namafotoInput" class="form-label fw-semibold">Nama Foto</label>
                        <input type="text" name="namafoto" id="namafotoInput" required
                            class="form-control modern-input"
                            placeholder="Masukkan nama foto"
                            value="<?= htmlspecialchars($foto->namafoto) ?>">
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-3">
                        <label for="deskripsiInput" class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="deskripsi" id="deskripsiInput" rows="4" required
                            class="form-control modern-input"
                            placeholder="Masukkan deskripsi foto"><?= htmlspecialchars($foto->deskripsi) ?></textarea>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" name="tombol"
                            class="btn btn-gradient px-4 py-2 rounded-pill shadow-sm me-2 text-white">
                            <i class="bi bi-save me-1"></i> Simpan
                        </button>
                        <a href="./index.php"
                            class="btn btn-outline-light px-4 py-2 rounded-pill shadow-sm">
                            <i class="bi bi-x-circle me-1"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    body {
        background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
        background-attachment: fixed;
        font-family: 'Poppins', sans-serif;
        color: #fff;
    }

    /* Glass effect */
    .glass-card {
        background: rgba(255, 255, 255, 0.06);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.15);
        animation: fadeIn 0.7s ease;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Header gradient sama seperti halaman lain */
    .header-gradient {
        background: linear-gradient(135deg, #535353 0%, #000000 100%);
    }

    /* Modern Input */
    .modern-input {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 12px;
        color: #fff;
        padding: 10px 14px;
        transition: all 0.3s ease;
    }

    .modern-input::placeholder {
        color: #bbb !important;
    }

    .modern-input:focus {
        background: rgba(255, 255, 255, 0.15);
        border-color: #ff512f;
        box-shadow: 0 0 12px rgba(255, 81, 47, 0.6);
        outline: none;
    }

    /* Gradient Button */
    .btn-gradient {
        background: linear-gradient(135deg, #ff512f, #dd2476);
        border: none;
        color: #fff;
        transition: all 0.4s ease;
    }

    .btn-gradient:hover {
        transform: translateY(-2px) scale(1.04);
        box-shadow: 0 0 15px rgba(221, 36, 118, 0.6);
        opacity: 0.95;
    }
</style>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>