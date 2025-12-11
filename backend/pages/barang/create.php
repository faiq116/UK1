<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
?>

<div class="container-fluid pt-4 px-4">
    <div class="row">
        <div class="col-12 col-lg-10 mx-auto">
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden"
                style="background: rgba(40,40,40,0.9); backdrop-filter: blur(12px);">

                <!-- Header -->
                <div class="card-header border-0 text-white py-4"
                    style="background: linear-gradient(135deg, #535353 0%, #000000 100%);">
                    <h4 class="mb-0 fw-bold d-flex align-items-center">
                        <i class="bi bi-box-seam-fill me-2"></i> Tambah Data Barang
                    </h4>
                </div>

                <!-- Body -->
                <div class="card-body text-white">
                    <form action="../../actions/barang/store.php" method="POST" enctype="multipart/form-data">

                        <!-- Nama Barang -->
                        <div class="mb-3">
                            <label for="namaInput" class="form-label fw-semibold">Nama Barang</label>
                            <input type="text" name="nama_barang" id="namaInput"
                                class="form-control form-modern"
                                placeholder="Masukkan nama barang" required>
                        </div>

                        <!-- Tanggal Lelang -->
                        <div class="mb-3">
                            <label for="tglInput" class="form-label fw-semibold">Tanggal Lelang</label>
                            <input type="date" name="tgl" id="tglInput"
                                class="form-control form-modern" required>
                        </div>

                        <!-- Harga Awal -->
                        <div class="mb-3">
                            <label for="harga_awalInput" class="form-label fw-semibold">Harga Awal</label>
                            <input type="text" id="harga_awalInput"
                                class="form-control form-modern"
                                placeholder="Masukkan harga awal" required>
                            <input type="hidden" name="harga_awal" id="harga_awalHidden">
                        </div>

                        <!-- Deskripsi Barang -->
                        <div class="mb-3">
                            <label for="deskripsi_barangInput" class="form-label fw-semibold">Deskripsi Barang</label>
                            <textarea name="deskripsi_barang" id="deskripsi_barangInput"
                                class="form-control form-modern"
                                placeholder="Masukkan deskripsi barang" rows="5"></textarea>
                        </div>

                        <!-- Upload Foto -->
                        <div class="mb-3">
                            <label for="fotoInput" class="form-label fw-semibold">Foto Barang</label>
                            <input type="file" name="foto[]" id="fotoInput"
                                class="form-control form-modern" multiple required
                                onchange="previewImages(event)">
                            <div id="preview-container" class="mt-3 d-flex flex-wrap gap-2"></div>
                        </div>

                        <!-- Tombol -->
                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" name="tombol"
                                class="btn btn-gradient rounded-pill px-4 shadow-sm me-2">
                                <i class="bi bi-save me-1"></i> Simpan
                            </button>
                            <a href="./index.php"
                                class="btn btn-outline-light rounded-pill px-4 shadow-sm">
                                <i class="bi bi-x-circle me-1"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    body {
        background: linear-gradient(135deg, #1f1c2c, #928dab);
        background-attachment: fixed;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .form-modern {
        background: rgba(0, 0, 0, 0.6);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #fff;
        border-radius: 12px;
        padding: 10px 14px;
        transition: all 0.3s ease;
    }

    .form-modern:focus {
        background: rgba(255, 255, 255, 0.1);
        border-color: #ff416c;
        box-shadow: 0 0 0 0.25rem rgba(255, 65, 108, 0.3);
    }

    input::placeholder,
    textarea::placeholder {
        color: rgba(255, 255, 255, 0.6) !important;
    }

    .btn-gradient {
        background: linear-gradient(135deg, #ff416c, #ff4b2b);
        border: none;
        color: #fff;
        transition: all 0.3s ease;
    }

    .btn-gradient:hover {
        opacity: 0.9;
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.3);
    }

    #preview-container img {
        border-radius: 12px;
        object-fit: cover;
        width: 100px;
        height: 100px;
        border: 2px solid rgba(255, 255, 255, 0.2);
    }
</style>

<script>
    // Preview gambar
    function previewImages(event) {
        const container = document.getElementById('preview-container');
        container.innerHTML = '';
        const files = event.target.files;

        Array.from(files).forEach(file => {
            const reader = new FileReader();
            reader.onload = e => {
                const img = document.createElement('img');
                img.src = e.target.result;
                container.appendChild(img);
            };
            reader.readAsDataURL(file);
        });
    }

    // Format harga otomatis
    const hargaInput = document.getElementById('harga_awalInput');
    const hargaHidden = document.getElementById('harga_awalHidden');

    hargaInput.addEventListener('input', () => {
        let raw = hargaInput.value.replace(/\D/g, "");
        hargaHidden.value = raw;

        if (raw) {
            hargaInput.value = new Intl.NumberFormat('id-ID').format(raw);
        } else {
            hargaInput.value = "";
        }
    });
</script>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>