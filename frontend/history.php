<?php
session_start();
include '../config/connection.php';

// Ambil ID user login
$id_user = $_SESSION['id_user'] ?? 0;

// Query riwayat lelang user (unik per lelang)
$query = "
    SELECT 
        b.nama_barang, 
        b.foto, 
        l.harga_akhir, 
        l.status,
        MAX(h.penawaran_harga) AS tawaran_user
    FROM history_lelang h
    JOIN tb_barang b ON h.id_barang = b.id_barang
    JOIN tb_lelang l ON h.id_lelang = l.id_lelang
    WHERE h.id_user = $id_user
    GROUP BY h.id_lelang, b.nama_barang, b.foto, l.harga_akhir, l.status
    ORDER BY MAX(h.id_history) DESC
";

$result = mysqli_query($connect, $query) or die(mysqli_error($connect));

// deteksi halaman aktif
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Riwayat Lelang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: #111;
            /* hitam elegan */
            color: #eee;
        }

        /* Section Title */
        h3.section-title {
            color: #fff;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            position: relative;
        }

        h3.section-title::after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background: #dc3545;
            margin: 10px auto 0;
            border-radius: 2px;
        }

        /* Card style */
        .card {
            border-radius: 18px;
            background: #1a1a1a;
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.08);
            transition: all 0.3s ease-in-out;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0px 8px 20px rgba(220, 53, 69, 0.5);
        }

        .card-title {
            font-weight: 600;
            color: #fff;
        }

        .card p,
        .card small {
            color: #bbb;
        }

        .fw-bold.text-danger {
            color: #ff4444 !important;
        }

        /* Badge style */
        .badge-custom {
            font-size: 0.8rem;
            padding: 6px 14px;
            border-radius: 20px;
        }

        .badge-custom.bg-success {
            background: linear-gradient(45deg, #28a745, #218838);
        }

        .badge-custom.bg-danger {
            background: linear-gradient(45deg, #dc3545, #b02a37);
        }

        /* Alert */
        .alert-info {
            background: #222;
            color: #ff4d4d;
            border: 1px solid #ff4d4d;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <?php include './partials/navbar.php'; ?>

    <!-- CONTENT -->
    <div class="container my-5">
        <h3 class="section-title text-center mb-5">📜 Riwayat Lelang</h3>
        <div class="row g-4">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <div class="col-md-3">
                        <div class="card shadow-sm h-100">
                            <!-- Foto Barang -->
                            <?php
                            $foto = '';
                            $fotos = json_decode($row['foto'], true);
                            if (json_last_error() === JSON_ERROR_NONE && !empty($fotos)) {
                                $foto = '../storages/barang/' . $fotos[0];
                            }
                            ?>
                            <?php if ($foto): ?>
                                <img src="<?= $foto ?>" class="card-img-top rounded-top"
                                    style="height:180px; object-fit:cover;" alt="<?= htmlspecialchars($row['nama_barang']) ?>">
                            <?php else: ?>
                                <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded-top"
                                    style="height:180px;">
                                    Tidak ada foto
                                </div>
                            <?php endif; ?>

                            <!-- Detail Barang -->
                            <div class="card-body text-center">
                                <h6 class="card-title mb-2"><?= htmlspecialchars($row['nama_barang']) ?></h6>
                                <p class="fw-bold text-danger mb-0">
                                    Tawaran Anda: Rp<?= number_format($row['tawaran_user'], 0, ',', '.') ?>
                                </p>
                                <small class="d-block">Harga Akhir: Rp<?= number_format($row['harga_akhir'], 0, ',', '.') ?></small>
                                <span class="badge badge-custom bg-<?= $row['status'] == 'ditutup' ? 'danger' : 'success' ?> mt-3">
                                    <?= htmlspecialchars($row['status']) ?>
                                </span>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">Belum ada riwayat lelang.</div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- FOOTER -->
    <?php include './partials/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>