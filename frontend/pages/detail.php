<?php
include '../../config/connection.php';

if (!isset($_GET['id_barang'])) {
    die("ID Barang tidak ditemukan");
}

$id_barang = intval($_GET['id_barang']); // keamanan

// LEFT JOIN agar data barang tetap muncul walau belum ada data di tb_lelang
$query = "SELECT b.*, l.id_lelang, l.status, l.harga_akhir
          FROM tb_barang b
          LEFT JOIN tb_lelang l ON b.id_barang = l.id_barang
          WHERE b.id_barang = $id_barang";

$result = mysqli_query($connect, $query) or die(mysqli_error($connect));
if (mysqli_num_rows($result) === 0) {
    die("Barang tidak ditemukan");
}
$item = $result->fetch_object();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Detail Produk - <?= htmlspecialchars($item->nama_barang) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: #111;
            color: #f8f9fa;
        }

        .card {
            border-radius: 16px;
            background: #1a1a1a;
            color: #f8f9fa;
        }

        .card h4,
        .card p,
        .card strong {
            color: #fff;
        }

        .btn-outline-secondary {
            color: #fff;
            border-color: #dc3545;
        }

        .btn-outline-secondary:hover {
            background: #dc3545;
            color: #fff;
        }

        .btn-warning {
            background: #ffb400;
            border: none;
            color: #000;
            font-weight: bold;
        }

        .btn-warning:hover {
            background: #e0a800;
        }

        .thumbnail-click {
            transition: all 0.3s ease-in-out;
        }

        .thumbnail-click:hover {
            transform: scale(1.1);
            border: 2px solid #dc3545 !important;
        }

        .alert-danger {
            background: #dc3545;
            color: #fff;
            border: none;
        }

        /* custom input harga */
        .form-control {
            border-radius: 10px;
        }

        .input-group .btn {
            border-radius: 10px;
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <div class="card shadow-lg border-0 position-relative p-3">
            <a href="../index.php#home" class="btn btn-outline-secondary position-absolute top-0 end-0 m-3">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>

            <div class="row g-4">
                <!-- Bagian Foto -->
                <div class="col-md-5">
                    <div class="p-3 text-center">
                        <?php
                        $fotos = json_decode($item->foto, true);

                        if (json_last_error() === JSON_ERROR_NONE && !empty($fotos)) {
                            $foto_pertama = $fotos[0];
                            echo '<img src="../../storages/barang/' . htmlspecialchars($foto_pertama) . '" 
                                alt="' . htmlspecialchars($item->nama_barang) . '" 
                                class="img-fluid rounded shadow mb-3" 
                                style="max-height:350px; object-fit:cover;" 
                                id="mainImage">';

                            echo '<div class="d-flex flex-wrap gap-2 justify-content-center">';
                            foreach ($fotos as $index => $foto) {
                                $activeClass = $index === 0 ? 'border border-2 border-danger' : '';
                                echo '<img src="../../storages/barang/' . htmlspecialchars($foto) . '" 
                                    alt="Thumbnail" 
                                    class="img-thumbnail bg-dark shadow-sm thumbnail-click ' . $activeClass . '" 
                                    style="width:90px; height:90px; object-fit:cover; cursor:pointer;">';
                            }
                            echo '</div>';
                        } else {
                            echo '<span class="text-muted">Tidak ada foto</span>';
                        }
                        ?>
                    </div>
                </div>

                <!-- Bagian Detail -->
                <div class="col-md-7">
                    <div class="card-body">
                        <h4 class="card-title fw-bold text-danger"><?= htmlspecialchars($item->nama_barang); ?></h4>
                        <p class="text-light">Harga Awal:
                            <span class="fw-bold text-warning">Rp<?= number_format($item->harga_awal, 0, ',', '.'); ?></span>
                        </p>
                        <p><strong>Harga Tertinggi Saat Ini:</strong>
                            <span class="text-success fw-bold">
                                Rp<?= number_format((int)($item->harga_akhir ?? 0), 0, ',', '.'); ?>
                            </span>
                        </p>
                        <p><?= nl2br(htmlspecialchars($item->deskripsi_barang)); ?></p>
                        <p><strong>Status Lelang:</strong>
                            <span class="badge bg-<?= $item->status === 'dibuka' ? 'success' : 'danger' ?>">
                                <?= htmlspecialchars($item->status ?? 'Belum dibuka'); ?>
                            </span>
                        </p>

                        <?php if ($item->status === 'dibuka') : ?>
                            <form id="formTawar" class="mt-3">
                                <input type="hidden" name="id_lelang" value="<?= $item->id_lelang ?? ''; ?>">
                                <input type="hidden" name="id_barang" value="<?= $item->id_barang; ?>">
                                <div class="input-group mb-3">
                                    <input type="text" id="penawaran_harga" name="penawaran_harga"
                                        class="form-control" required placeholder="Masukkan tawaran Anda">
                                    <button type="submit" class="btn btn-warning">Tawar</button>
                                </div>
                            </form>

                            <div id="tabelPenawar">
                                <?php include __DIR__ . '/../action/daftar_penawar.php'; ?>
                            </div>
                        <?php else : ?>
                            <div class="alert alert-danger mt-3">
                                <i class="fa fa-ban"></i> Lelang sudah <strong>ditutup</strong>, tidak bisa melakukan penawaran lagi.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const formTawar = document.getElementById("formTawar");
        const tabelPenawar = document.getElementById("tabelPenawar");
        const inputHarga = document.getElementById("penawaran_harga");
        const mainImage = document.getElementById('mainImage');
        const thumbnails = document.querySelectorAll('.thumbnail-click');

        if (inputHarga) {
            inputHarga.addEventListener("input", function() {
                let value = this.value.replace(/[^,\d]/g, "");
                let rupiah = new Intl.NumberFormat("id-ID").format(value);
                this.value = rupiah ? "Rp" + rupiah : "";
            });
        }

        if (formTawar) {
            formTawar.addEventListener("submit", async (e) => {
                e.preventDefault();
                const formData = new FormData(formTawar);

                // Convert kembali ke angka murni sebelum dikirim
                let cleanValue = inputHarga.value.replace(/[^0-9]/g, "");
                formData.set("penawaran_harga", cleanValue);

                try {
                    const response = await fetch("/UK1/frontend/action/ikut_lelang.php", {
                        method: "POST",
                        body: formData
                    });

                    const html = await response.text();
                    tabelPenawar.innerHTML = html;
                    formTawar.reset();
                } catch (err) {
                    alert("Gagal mengirim tawaran: " + err.message);
                }
            });
        }

        // Ganti foto utama ketika thumbnail diklik
        thumbnails.forEach(thumbnail => {
            thumbnail.addEventListener('click', (e) => {
                mainImage.src = e.target.src;
                thumbnails.forEach(t => t.classList.remove("border", "border-2", "border-danger"));
                e.target.classList.add("border", "border-2", "border-danger");
            });
        });

        // Auto refresh daftar penawar tiap 5 detik
        setInterval(async () => {
            try {
                const response = await fetch("/UK1/frontend/action/daftar_penawar.php?id_barang=<?= $item->id_barang ?>");
                const html = await response.text();
                tabelPenawar.innerHTML = html;
            } catch (err) {
                console.error("Gagal refresh daftar penawar:", err);
            }
        }, 5000);
    });
</script>