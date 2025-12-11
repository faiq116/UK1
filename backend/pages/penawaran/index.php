<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
include '../../../config/connection.php';

// --- Ambil parameter GET ---
$search = $_GET['search'] ?? '';
$sort   = $_GET['sort'] ?? 'id_desc';
$limit  = isset($_GET['limit']) ? max(5, intval($_GET['limit'])) : 5;
$page   = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $limit;

// --- Filter pencarian ---
$qWhere = "";
if (!empty($search)) {
    $searchSafe = mysqli_real_escape_string($connect, $search);
    $qWhere = "WHERE b.nama_barang LIKE '%$searchSafe%' OR h.status LIKE '%$searchSafe%'";
}

// --- Sorting ---
switch ($sort) {
    case 'nama_asc':
        $orderBy = "ORDER BY b.nama_barang ASC";
        break;
    case 'nama_desc':
        $orderBy = "ORDER BY b.nama_barang DESC";
        break;
    case 'harga_asc':
        $orderBy = "ORDER BY h.penawaran_harga ASC";
        break;
    case 'harga_desc':
        $orderBy = "ORDER BY h.penawaran_harga DESC";
        break;
    case 'id_asc':
        $orderBy = "ORDER BY h.id_history ASC";
        break;
    default:
        $orderBy = "ORDER BY h.id_history DESC";
        break;
}

// --- Hitung total data ---
$qCount = "
    SELECT COUNT(*) as total
    FROM history_lelang h
    JOIN tb_barang b ON h.id_barang = b.id_barang
    JOIN tb_lelang l ON h.id_lelang = l.id_lelang
    $qWhere
";
$totalResult = mysqli_query($connect, $qCount);
$totalData = mysqli_fetch_assoc($totalResult)['total'];
$totalPages = ceil($totalData / $limit);

// --- Query data dengan limit & offset ---
$qLelang = "
    SELECT 
        h.id_history,
        h.penawaran_harga,
        h.status,
        b.id_barang,
        b.nama_barang,
        b.foto,
        b.harga_awal,
        b.tgl,
        l.id_lelang
    FROM history_lelang h
    JOIN tb_barang b ON h.id_barang = b.id_barang
    JOIN tb_lelang l ON h.id_lelang = l.id_lelang
    $qWhere
    $orderBy
    LIMIT $limit OFFSET $offset
";
$result = mysqli_query($connect, $qLelang) or die(mysqli_error($connect));
?>

<div class="container-fluid pt-4 px-4">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden"
                style="background: rgba(40, 40, 40, 0.9); backdrop-filter: blur(12px);">

                <!-- Header -->
                <div class="card-header border-0 text-white py-4 d-flex justify-content-between align-items-center"
                    style="background: linear-gradient(135deg, #535353ff 0%, #000000ff 100%);">
                    <h4 class="mb-0 fw-bold d-flex align-items-center">
                        <i class="bi bi-box-seam-fill me-2"></i> Data Penawaran
                    </h4>
                </div>

                <!-- Filter -->
                <div class="p-3">
                    <form method="GET" class="d-flex gap-2">
                        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" class="form-control rounded-pill" placeholder="Cari barang / status...">

                        <select name="sort" class="form-select rounded-pill">
                            <option value="id_desc" <?= $sort == 'id_desc' ? 'selected' : '' ?>>Terbaru</option>
                            <option value="id_asc" <?= $sort == 'id_asc' ? 'selected' : '' ?>>Terlama</option>
                            <option value="nama_asc" <?= $sort == 'nama_asc' ? 'selected' : '' ?>>Nama A-Z</option>
                            <option value="nama_desc" <?= $sort == 'nama_desc' ? 'selected' : '' ?>>Nama Z-A</option>
                            <option value="harga_asc" <?= $sort == 'harga_asc' ? 'selected' : '' ?>>Penawaran Termurah</option>
                            <option value="harga_desc" <?= $sort == 'harga_desc' ? 'selected' : '' ?>>Penawaran Termahal</option>
                        </select>

                        <select name="limit" class="form-select rounded-pill" onchange="this.form.submit()">
                            <option value="5" <?= $limit == 5 ? 'selected' : '' ?>>5</option>
                            <option value="10" <?= $limit == 10 ? 'selected' : '' ?>>10</option>
                            <option value="25" <?= $limit == 25 ? 'selected' : '' ?>>25</option>
                        </select>

                        <button type="submit" class="btn btn-gradient rounded-pill px-4">Cari</button>
                    </form>
                </div>

                <!-- Body -->
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle mb-0 text-center">
                            <thead style="background: rgba(255,255,255,0.08);">
                                <tr>
                                    <th>No</th>
                                    <th>Foto</th>
                                    <th>Nama Barang</th>
                                    <th>Harga Awal</th>
                                    <th>Penawaran</th>
                                    <th>Status</th>
                                    <th>Tanggal Lelang</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = $offset + 1;
                                if (mysqli_num_rows($result) > 0) {
                                    while ($item = $result->fetch_object()) {
                                ?>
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
                                                <span class="badge bg-success px-3 py-2 shadow-sm">
                                                    Rp <?= number_format($item->harga_awal ?? 0, 0, ',', '.') ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-warning text-dark px-3 py-2 shadow-sm">
                                                    Rp <?= number_format($item->penawaran_harga ?? 0, 0, ',', '.') ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($item->status == 'pemenang') : ?>
                                                    <span class="badge bg-success">Pemenang</span>
                                                <?php elseif ($item->status == 'kalah') : ?>
                                                    <span class="badge bg-danger">Kalah</span>
                                                <?php else : ?>
                                                    <span class="badge bg-secondary">Tunda</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="badge bg-info text-dark px-3 py-2 shadow-sm">
                                                    <?= htmlspecialchars($item->tgl ?? '-') ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="./edit.php?id=<?= $item->id_history ?>"
                                                    class="btn btn-sm btn-outline-warning rounded-pill px-3 me-1 shadow-sm">
                                                    <i class="bi bi-pencil-square"></i> Edit
                                                </a>
                                            </td>
                                        </tr>
                                <?php
                                    }
                                } else {
                                    echo "<tr><td colspan='8' class='text-center text-muted py-4'>Tidak ada data penawaran</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Pagination -->
                <div class="card-footer text-center py-3">
                    <?php if ($totalPages > 1): ?>
                        <nav>
                            <ul class="pagination justify-content-center">
                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                                        <a class="page-link" href="?search=<?= urlencode($search) ?>&sort=<?= $sort ?>&limit=<?= $limit ?>&page=<?= $i ?>">
                                            <?= $i ?>
                                        </a>
                                    </li>
                                <?php endfor; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>
</div>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>