<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
include __DIR__ . '/../../../config/connection.php';

// --- Hitung data utama ---
$totalBarang     = (int)mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) AS t FROM tb_barang"))['t'];
$totalHargaAwal  = (int)mysqli_fetch_assoc(mysqli_query($connect, "SELECT SUM(harga_awal) AS t FROM tb_barang"))['t'];

// Cek tb_petugas atau tb_user
$resPetugas = mysqli_query($connect, "SHOW TABLES LIKE 'tb_petugas'");
if (mysqli_num_rows($resPetugas) > 0) {
    $totalOperator = (int)mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) AS t FROM tb_petugas"))['t'];
} else {
    $totalOperator = (int)mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) AS t FROM tb_user"))['t'];
}

// Cek tb_penawaran atau tb_lelang
$resPenawaran = mysqli_query($connect, "SHOW TABLES LIKE 'tb_penawaran'");
if (mysqli_num_rows($resPenawaran) > 0) {
    $totalPenawaran = (int)mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) AS t FROM tb_penawaran"))['t'];
    $usePenawaran = true;
} elseif (mysqli_num_rows(mysqli_query($connect, "SHOW TABLES LIKE 'tb_lelang'")) > 0) {
    $totalPenawaran = (int)mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) AS t FROM tb_lelang"))['t'];
    $usePenawaran = false;
} else {
    $totalPenawaran = 0;
    $usePenawaran = false;
}

// --- Query barang terbaru + harga penawaran/harga akhir ---
$limit  = 5;
$offset = 0;

if ($usePenawaran) {
    // Jika ada tb_penawaran
    $sqlBarang = "
        SELECT b.id_barang, b.nama_barang, b.harga_awal, b.foto, b.tgl,
               COALESCE(MAX(p.harga_tawar), 0) AS harga_penawaran
        FROM tb_barang b
        LEFT JOIN tb_penawaran p ON b.id_barang = p.id_barang
        GROUP BY b.id_barang, b.nama_barang, b.harga_awal, b.foto, b.tgl
        ORDER BY b.tgl DESC
        LIMIT $limit OFFSET $offset
    ";
} else {
    // Kalau tidak ada tb_penawaran → pakai harga_akhir di tb_lelang
    $sqlBarang = "
        SELECT b.id_barang, b.nama_barang, b.harga_awal, b.foto, b.tgl,
               COALESCE(l.harga_akhir, 0) AS harga_penawaran
        FROM tb_barang b
        LEFT JOIN tb_lelang l ON b.id_barang = l.id_barang
        ORDER BY b.tgl DESC
        LIMIT $limit OFFSET $offset
    ";
}

$result = mysqli_query($connect, $sqlBarang);
?>


<style>
    body {
        background-color: #121212;
    }

    .card-glass {
        background: rgba(40, 40, 40, 0.9);
        backdrop-filter: blur(12px);
        border: none;
        border-radius: 1rem;
        box-shadow: 0 0 15px rgba(0, 0, 0, .4);
    }

    .icon-xl {
        font-size: 2.5rem;
    }

    .foto-barang {
        width: 70px;
        height: 70px;
        object-fit: cover;
        border-radius: .5rem;
        cursor: pointer;
        transition: transform 0.2s ease-in-out;
    }

    .foto-barang:hover {
        transform: scale(1.15);
    }

    .jam-digital {
        font-size: 1.1rem;
        font-weight: bold;
        color: #ff4d4d;
    }
</style>

<div class="container-fluid pt-4 px-4">
    <div class="row g-4 mb-3">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h3 class="text-white fw-bold">Dashboard Lelang Online</h3>
            <div id="jamTanggal" class="jam-digital"></div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Card Ringkasan -->
        <?php
        $cards = [
            ['Total Barang', $totalBarang, 'fa-box'],
            ['Total Operator', $totalOperator, 'fa-user-tie'],
            ['Total Penawaran', $totalPenawaran, 'fa-handshake'],
            ['Total Harga Awal', 'Rp ' . number_format($totalHargaAwal, 0, ',', '.'), 'fa-money-bill-wave']
        ];
        foreach ($cards as $c) : ?>
            <div class="col-sm-6 col-xl-3">
                <div class="card-glass p-4 d-flex justify-content-between align-items-center h-100">
                    <i class="fa <?= $c[2] ?> icon-xl text-danger"></i>
                    <div class="text-end">
                        <p class="mb-1 text-light"><?= $c[0] ?></p>
                        <h5 class="fw-bold text-white"><?= $c[1] ?></h5>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Tabel Barang Terbaru -->
    <div class="row g-4 mt-2">
        <div class="col-12">
            <div class="card-glass p-4 shadow-lg">
                <h5 class="text-white mb-3">
                    <i class="fa fa-clock text-danger me-2"></i> Barang Terbaru
                </h5>
                <div class="table-responsive">
                    <table class="table table-dark table-hover table-striped align-middle text-center mb-0 rounded-3 overflow-hidden">
                        <thead style="background:linear-gradient(90deg,#1f1f1f,#2b2b2b);">
                            <tr>
                                <th><i class="fa fa-hashtag me-1"></i>No</th>
                                <th><i class="fa fa-image me-1"></i>Foto</th>
                                <th><i class="fa fa-box me-1"></i>Nama Barang</th>
                                <th><i class="fa fa-tags me-1"></i>Harga Awal</th>
                                <th><i class="fa fa-gavel me-1"></i>Harga Penawaran</th>
                                <th><i class="fa fa-calendar-alt me-1"></i>Tanggal Upload</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = $offset + 1;
                            if ($result && mysqli_num_rows($result) > 0) {
                                while ($item = $result->fetch_object()) { ?>
                                    <tr>
                                        <td class="fw-bold text-light"><?= $no++ ?></td>
                                        <td>
                                            <?php
                                            if (!empty($item->foto)) {
                                                $fotos = json_decode($item->foto, true);
                                                if (json_last_error() === JSON_ERROR_NONE && !empty($fotos)) {
                                                    $foto_pertama = $fotos[0];
                                                    echo '<img src="../../../storages/barang/' . htmlspecialchars($foto_pertama) . '" 
                                                             alt="' . htmlspecialchars($item->nama_barang) . '" 
                                                             class="foto-barang foto-clickable shadow-sm"
                                                             data-fotos=\'' . json_encode($fotos) . '\'>';
                                                } else {
                                                    echo '<span class="badge bg-secondary">No Foto</span>';
                                                }
                                            } else {
                                                echo '<span class="badge bg-secondary">No Foto</span>';
                                            }
                                            ?>
                                        </td>
                                        <td class="text-start ps-3 fw-semibold"><?= htmlspecialchars($item->nama_barang ?? '-') ?></td>
                                        <td>
                                            <span class="badge bg-success bg-gradient px-3 py-2 shadow-sm">
                                                Rp <?= number_format($item->harga_awal ?? 0, 0, ',', '.') ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($item->harga_penawaran > 0) { ?>
                                                <span class="badge bg-warning text-dark px-3 py-2 shadow-sm">
                                                    Rp <?= number_format($item->harga_penawaran, 0, ',', '.') ?>
                                                </span>
                                            <?php } else { ?>
                                                <span class="badge bg-secondary px-3 py-2 shadow-sm">Belum ada</span>
                                            <?php } ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-info text-dark px-3 py-2 shadow-sm">
                                                <?= htmlspecialchars($item->tgl ?? '-') ?>
                                            </span>
                                        </td>
                                    </tr>
                            <?php }
                            } else {
                                echo "<tr><td colspan='6' class='text-center text-muted py-4'>Tidak ada data barang</td></tr>";
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Preview Foto (dengan carousel slider) -->
<div class="modal fade" id="fotoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark text-white">
            <div class="modal-header border-0">
                <h5 class="modal-title">Preview Foto Barang</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <!-- Carousel -->
                <div id="fotoCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner" id="carouselItems"></div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#fotoCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#fotoCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>

<script>
    // Jam & tanggal digital
    function updateClock() {
        const now = new Date();
        const options = {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        };
        const tanggal = now.toLocaleDateString('id-ID', options);
        const jam = now.toLocaleTimeString('id-ID');
        document.getElementById('jamTanggal').innerText = tanggal + " | " + jam;
    }
    setInterval(updateClock, 1000);
    updateClock();

    // Preview foto dengan slider
    document.addEventListener("DOMContentLoaded", function() {
        const fotoModal = new bootstrap.Modal(document.getElementById("fotoModal"));
        const carouselItems = document.getElementById("carouselItems");

        document.querySelectorAll(".foto-clickable").forEach(img => {
            img.addEventListener("click", function() {
                let fotos = this.getAttribute("data-fotos");
                fotos = fotos ? JSON.parse(fotos) : [this.src];

                // Reset isi carousel
                carouselItems.innerHTML = "";

                fotos.forEach((src, index) => {
                    const active = index === 0 ? "active" : "";
                    carouselItems.innerHTML += `
                        <div class="carousel-item ${active}">
                            <img src="../../../storages/barang/${src}" class="d-block w-100 rounded shadow">
                        </div>
                    `;
                });

                fotoModal.show();
            });
        });
    });
</script>