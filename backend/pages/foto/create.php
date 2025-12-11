<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
?>

<div class="row mt-5">
    <div class="col-10 mx-auto">
        <div class="card glass-card shadow-xl border-0 rounded-4 overflow-hidden">

            <!-- Header -->
            <div class="card-header border-0 text-white py-4 header-gradient">
                <h4 class="mb-0 fw-bold d-flex align-items-center">
                    <i class="bi bi-images me-2 text-danger"></i> Tambah Data Foto
                </h4>
            </div>

            <!-- Body -->
            <div class="card-body text-white p-4">
                <form action="../../actions/foto/store.php" method="POST" enctype="multipart/form-data">

                    <!-- Input Foto -->
                    <div class="mb-3">
                        <label for="fotoInput" class="form-label fw-semibold">Foto</label>
                        <input type="file" name="foto" class="form-control modern-input" id="fotoInput"
                            onchange="previewImages(event)" required>
                        <div id="preview-container" class="mt-3 d-flex gap-2 flex-wrap"></div>
                    </div>

                    <!-- Input Nama Foto -->
                    <div class="mb-3">
                        <label for="namafotoInput" class="form-label fw-semibold">Nama Foto</label>
                        <input type="text" name="namafoto" class="form-control modern-input"
                            id="namafotoInput" placeholder="Masukkan nama foto" required>
                    </div>

                    <!-- Input Deskripsi -->
                    <div class="mb-3">
                        <label for="deskripsiInput" class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control modern-input"
                            id="deskripsiInput" rows="4" placeholder="Tulis deskripsi foto..." required></textarea>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn btn-gradient rounded-pill px-4 shadow-sm me-2" name="tombol">
                            <i class="bi bi-save me-1"></i> Simpan
                        </button>
                        <a href="./index.php" class="btn btn-outline-light rounded-pill px-4 shadow-sm">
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

    /* Header gradient */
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

    /* Preview Image */
    #preview-container img {
        border-radius: 12px;
        object-fit: cover;
        width: 90px;
        height: 90px;
        border: 2px solid rgba(255, 255, 255, 0.2);
        transition: transform 0.3s ease, border-color 0.3s ease;
    }

    #preview-container img:hover {
        transform: scale(1.05);
        border-color: #ff512f;
    }
</style>

<script>
    function previewImages(event) {
        const container = document.getElementById('preview-container');
        container.innerHTML = '';
        Array.from(event.target.files).forEach(file => {
            const reader = new FileReader();
            reader.onload = e => {
                const img = document.createElement('img');
                img.src = e.target.result;
                container.appendChild(img);
            };
            reader.readAsDataURL(file);
        });
    }
</script>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>