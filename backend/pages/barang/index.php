<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
include '../../../config/connection.php';

// --- Ambil filter & pencarian dari URL ---
$search = $_GET['search'] ?? '';
$sort   = $_GET['sort'] ?? '';
$page   = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit  = isset($_GET['limit']) ? max(1, intval($_GET['limit'])) : 10; // default 10
$offset = ($page - 1) * $limit;

// --- Hitung total data ---
$qCount = "SELECT COUNT(*) AS total FROM tb_barang WHERE 1=1";
if (!empty($search)) {
    $qCount .= " AND nama_barang LIKE '%" . mysqli_real_escape_string($connect, $search) . "%'";
}
$resCount   = mysqli_query($connect, $qCount);
$totalRows  = mysqli_fetch_assoc($resCount)['total'];
$totalPages = ceil($totalRows / $limit);

// --- Query data barang ---
$qBarang = "SELECT * FROM tb_barang WHERE 1=1";
if (!empty($search)) {
    $qBarang .= " AND nama_barang LIKE '%" . mysqli_real_escape_string($connect, $search) . "%'";
}

// Sorting
if ($sort == 'harga_asc') {
    $qBarang .= " ORDER BY harga_awal ASC";
} elseif ($sort == 'harga_desc') {
    $qBarang .= " ORDER BY harga_awal DESC";
} elseif ($sort == 'tgl_asc') {
    $qBarang .= " ORDER BY tgl ASC";
} elseif ($sort == 'tgl_desc') {
    $qBarang .= " ORDER BY tgl DESC";
} else {
    $qBarang .= " ORDER BY id_barang DESC";
}

// Limit & offset
$qBarang .= " LIMIT $limit OFFSET $offset";
$result = mysqli_query($connect, $qBarang) or die(mysqli_error($connect));
?>

<style>
    :root {
        --bg-dark: #1a1a1a;
        --bg-card: #2a2a2a;
        --accent-red: #d9534f;
        --accent-red-dark: #b52b27;
        --text-light: #f5f5f5;
        --text-muted: #bbbbbb;
    }

    body {
        background-color: var(--bg-dark);
        color: var(--text-light);
    }

    /* Card */
    .card-custom {
        background: var(--bg-card);
        border: none;
        border-radius: 18px;
        box-shadow: 0 6px 24px rgba(0, 0, 0, 0.6);
    }

    /* Header */
    .card-header-custom {
        background: linear-gradient(135deg, #333, #000);
        border-bottom: 2px solid var(--accent-red);
        color: var(--text-light);
        font-weight: bold;
    }

    /* Input & select */
    .form-control,
    .form-select {
        background: #333;
        border: 1px solid #555;
        color: var(--text-light);
        border-radius: 50px;
    }

    .form-control::placeholder {
        color: #fff;
        /* placeholder putih */
    }

    .form-control:focus,
    .form-select:focus {
        background: #333;
        border-color: var(--accent-red);
        box-shadow: 0 0 0 .2rem rgba(217, 83, 79, .25);
        color: var(--text-light);
    }

    /* Buttons */
    .btn-gradient {
        background: var(--accent-red);
        color: #fff;
        border: none;
        border-radius: 50px;
        transition: all 0.3s ease;
    }

    .btn-gradient:hover {
        background: var(--accent-red-dark);
        transform: translateY(-2px);
    }

    /* Table */
    .table-custom {
        color: var(--text-light);
        background: var(--bg-dark);
    }

    .table-custom thead {
        background: #333;
        color: var(--accent-red);
    }

    .table-custom tbody tr:hover {
        background: rgba(217, 83, 79, 0.12);
        transition: background 0.2s ease;
    }

    .badge-harga {
        background: var(--accent-red);
        font-weight: bold;
    }

    .badge-tgl {
        background: #444;
    }

    /* Pagination */
    .pagination .page-link {
        background: #2a2a2a;
        border: 1px solid #444;
        color: var(--text-light);
        border-radius: 50px;
        margin: 0 2px;
    }

    .pagination .page-link:hover {
        background: var(--accent-red);
        color: #fff;
    }

    .pagination .active .page-link {
        background: var(--accent-red);
        border-color: var(--accent-red);
        color: #fff;
    }
</style>

<div class="container-fluid pt-4 px-4">
    <div class="row">
        <div class="col-12">
            <div class="card card-custom">

                <!-- Header -->
                <div class="card-header card-header-custom d-flex flex-column flex-md-row justify-content-between align-items-center p-4">
                    <h4 class="mb-2 mb-md-0 fw-bold d-flex align-items-center">
                        <i class="bi bi-box-seam-fill me-2"></i> Data Barang
                    </h4>
                    <div class="d-flex flex-column flex-md-row align-items-md-center gap-2">
                        <!-- Form Search + Sort -->
                        <form method="GET" class="d-flex gap-2">
                            <input type="text" name="search" value="<?= htmlspecialchars($search) ?>"
                                class="form-control form-control-sm px-3"
                                placeholder="Cari barang...">
                            <select name="sort" class="form-select form-select-sm">
                                <option value="">Urutkan</option>
                                <option value="harga_asc" <?= $sort == 'harga_asc' ? 'selected' : '' ?>>Harga Terendah</option>
                                <option value="harga_desc" <?= $sort == 'harga_desc' ? 'selected' : '' ?>>Harga Tertinggi</option>
                                <option value="tgl_asc" <?= $sort == 'tgl_asc'  ? 'selected' : '' ?>>Tanggal Terlama</option>
                                <option value="tgl_desc" <?= $sort == 'tgl_desc' ? 'selected' : '' ?>>Tanggal Terbaru</option>
                            </select>
                            <select name="limit" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="5" <?= $limit == 5   ? 'selected' : '' ?>>5</option>
                                <option value="10" <?= $limit == 10  ? 'selected' : '' ?>>10</option>
                                <option value="25" <?= $limit == 25  ? 'selected' : '' ?>>25</option>
                                <option value="50" <?= $limit == 50  ? 'selected' : '' ?>>50</option>
                                <option value="100" <?= $limit == 100 ? 'selected' : '' ?>>100</option>
                            </select>
                            <button type="submit" class="btn btn-sm btn-gradient px-3">
                                <i class="bi bi-search"></i> Cari
                            </button>
                        </form>
                        <a href="./create.php" class="btn btn-gradient px-4 py-2 ms-md-2">
                            <i class="bi bi-plus-circle me-1"></i> Tambah
                        </a>
                    </div>
                </div>

                <!-- Body -->
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-custom table-hover align-middle mb-0 text-center">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Foto</th>
                                    <th>Nama Barang</th>
                                    <th>Harga Awal</th>
                                    <th>Tanggal Lelang</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = $offset + 1;
                                if (mysqli_num_rows($result) > 0) {
                                    while ($item = $result->fetch_object()) { ?>
                                        <tr>
                                            <td class="fw-bold"><?= $no++ ?></td>
                                            <td>
                                                <?php
                                                if (!empty($item->foto)) {
                                                    $fotos = json_decode($item->foto, true);
                                                    if (json_last_error() === JSON_ERROR_NONE && !empty($fotos)) {
                                                        $foto_pertama = $fotos[0];
                                                        echo '<img src="../../../storages/barang/' . htmlspecialchars($foto_pertama) . '"
                                        alt="' . htmlspecialchars($item->nama_barang) . '"
                                        class="img-thumbnail rounded shadow-sm" width="90" height="90">';
                                                    } else {
                                                        echo '<span class="text-muted">Tidak ada foto</span>';
                                                    }
                                                } else {
                                                    echo '<span class="text-muted">Tidak ada foto</span>';
                                                }
                                                ?>
                                            </td>
                                            <td class="text-start ps-3"><?= htmlspecialchars($item->nama_barang ?? '-') ?></td>
                                            <td>
                                                <span class="badge badge-harga px-3 py-2 shadow-sm">
                                                    Rp <?= number_format($item->harga_awal ?? 0, 0, ',', '.') ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge badge-tgl px-3 py-2 shadow-sm">
                                                    <?= htmlspecialchars($item->tgl ?? '-') ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="./detail.php?id=<?= $item->id_barang ?>"
                                                    class="btn btn-sm btn-outline-info rounded-pill px-3 me-1">
                                                    <i class="bi bi-eye"></i> Detail</a>
                                                <a href="./edit.php?id=<?= $item->id_barang ?>"
                                                    class="btn btn-sm btn-outline-warning rounded-pill px-3 me-1">
                                                    <i class="bi bi-pencil-square"></i> Edit</a>
                                                <a href="../../actions/barang/destroy.php?id=<?= $item->id_barang ?>"
                                                    class="btn btn-sm btn-outline-danger rounded-pill px-3"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                    <i class="bi bi-trash3"></i> Hapus</a>
                                            </td>
                                        </tr>
                                <?php }
                                } else {
                                    echo "<tr><td colspan='6' class='text-center text-muted py-4'>Tidak ada data barang</td></tr>";
                                } ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-between align-items-center px-3 py-3">
                        <div class="small">
                            Menampilkan <?= $offset + 1 ?> - <?= min($offset + $limit, $totalRows) ?> dari <?= $totalRows ?> data
                        </div>
                        <nav>
                            <ul class="pagination pagination-sm mb-0">
                                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                                    <a class="page-link"
                                        href="?search=<?= urlencode($search) ?>&sort=<?= urlencode($sort) ?>&limit=<?= $limit ?>&page=<?= $page - 1 ?>">«</a>
                                </li>
                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                    <li class="page-item <?= $page == $i ? 'active' : '' ?>">
                                        <a class="page-link"
                                            href="?search=<?= urlencode($search) ?>&sort=<?= urlencode($sort) ?>&limit=<?= $limit ?>&page=<?= $i ?>">
                                            <?= $i ?></a>
                                    </li>
                                <?php endfor; ?>
                                <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                                    <a class="page-link"
                                        href="?search=<?= urlencode($search) ?>&sort=<?= urlencode($sort) ?>&limit=<?= $limit ?>&page=<?= $page + 1 ?>">»</a>
                                </li>
                            </ul>
                        </nav>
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