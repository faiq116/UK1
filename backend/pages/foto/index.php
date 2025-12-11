<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
include '../../../config/connection.php';

// --- Ambil filter & pencarian dari URL ---
$search = $_GET['search'] ?? '';
$sort   = $_GET['sort'] ?? 'id_desc';
$limit  = isset($_GET['limit']) ? max(5, intval($_GET['limit'])) : 5;
$page   = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $limit;

// --- Query dasar ---
$qWhere = "";
if (!empty($search)) {
    $searchSafe = mysqli_real_escape_string($connect, $search);
    $qWhere = "WHERE namafoto LIKE '%$searchSafe%' OR deskripsi LIKE '%$searchSafe%'";
}

// --- Sorting ---
switch ($sort) {
    case 'nama_asc':
        $orderBy = "ORDER BY namafoto ASC";
        break;
    case 'nama_desc':
        $orderBy = "ORDER BY namafoto DESC";
        break;
    case 'id_asc':
        $orderBy = "ORDER BY id ASC";
        break;
    default:
        $orderBy = "ORDER BY id DESC";
        break;
}

// --- Hitung total data ---
$qCount = "SELECT COUNT(*) as total FROM tb_foto $qWhere";
$totalResult = mysqli_query($connect, $qCount);
$totalData = mysqli_fetch_assoc($totalResult)['total'];
$totalPages = ceil($totalData / $limit);

// --- Ambil data ---
$qFoto = "SELECT * FROM tb_foto $qWhere $orderBy LIMIT $limit OFFSET $offset";
$result = mysqli_query($connect, $qFoto) or die(mysqli_error($connect));
?>

<div class="row mt-5">
    <div class="col-11 mx-auto">
        <div class="card glass-card border-0 shadow-xl rounded-4 overflow-hidden">

            <!-- Header -->
            <div class="card-header border-0 text-white py-4 header-gradient d-flex justify-content-between align-items-center">
                <h4 class="mb-0 fw-bold d-flex align-items-center">
                    <i class="bi bi-images me-2 text-danger"></i> Data Foto Halaman Beranda
                </h4>
                <?php if (isset($_SESSION['level']) && $_SESSION['level'] === 'administrator'): ?>
                    <a href="./create.php" class="btn btn-gradient px-4 py-2 rounded-pill shadow-sm text-white">
                        <i class="bi bi-plus-circle me-1"></i> Tambah
                    </a>
                <?php endif; ?>
            </div>

            <!-- Filter & Search -->
            <div class="p-4">
                <form method="GET" class="d-flex flex-wrap gap-2">
                    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>"
                        class="form-control modern-input rounded-pill flex-grow-1"
                        placeholder="Cari foto...">
                    <select name="sort" class="form-select modern-select rounded-pill">
                        <option value="id_desc" <?= $sort == 'id_desc' ? 'selected' : ''; ?>>Terbaru</option>
                        <option value="id_asc" <?= $sort == 'id_asc' ? 'selected' : ''; ?>>Terlama</option>
                        <option value="nama_asc" <?= $sort == 'nama_asc' ? 'selected' : ''; ?>>Nama A-Z</option>
                        <option value="nama_desc" <?= $sort == 'nama_desc' ? 'selected' : ''; ?>>Nama Z-A</option>
                    </select>
                    <select name="limit" class="form-select modern-select rounded-pill" onchange="this.form.submit()">
                        <option value="5" <?= $limit == 5  ? 'selected' : ''; ?>>5</option>
                        <option value="10" <?= $limit == 10 ? 'selected' : ''; ?>>10</option>
                        <option value="25" <?= $limit == 25 ? 'selected' : ''; ?>>25</option>
                    </select>
                    <button type="submit" class="btn btn-gradient rounded-pill px-4">Cari</button>
                </form>
            </div>

            <!-- Body -->
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle mb-0 text-center modern-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th class="text-start ps-3">Foto</th>
                                <th>Nama Foto</th>
                                <th>Deskripsi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($result) == 0) {
                                echo '<tr><td colspan="5" class="text-center text-muted">Tidak ada data</td></tr>';
                            } else {
                                $no = $offset + 1;
                                while ($item = mysqli_fetch_object($result)):
                            ?>
                                    <tr>
                                        <td class="fw-bold"><?= $no ?></td>
                                        <td class="text-start ps-3">
                                            <img src="../../../storages/foto/<?= $item->foto ?>"
                                                alt="<?= htmlspecialchars($item->namafoto) ?>"
                                                width="160" height="100"
                                                class="rounded-3 border border-secondary shadow-sm"
                                                style="object-fit: cover;">
                                        </td>
                                        <td class="fw-semibold"><?= htmlspecialchars($item->namafoto) ?></td>
                                        <td>
                                            <?php
                                            $full = strip_tags($item->deskripsi);
                                            $max  = 50;
                                            if (strlen($full) > $max) {
                                                $short = substr($full, 0, $max) . '...';
                                                echo '<span class="short-desc">' . htmlspecialchars($short) . '</span>';
                                                echo '<span class="full-desc d-none">' . htmlspecialchars($full) . '</span>';
                                                echo '<a href="#" class="read-more text-danger ms-1">Baca selengkapnya</a>';
                                            } else {
                                                echo htmlspecialchars($full);
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <a href="./edit.php?id=<?= $item->id ?>" class="btn btn-sm btn-outline-warning rounded-pill px-3 me-1 shadow-sm">
                                                <i class="bi bi-pencil-square"></i> Edit
                                            </a>
                                            <?php if (isset($_SESSION['level']) && $_SESSION['level'] === 'administrator'): ?>
                                                <a href="../../actions/foto/destroy.php?id=<?= $item->id ?>"
                                                    class="btn btn-sm btn-outline-danger rounded-pill px-3 shadow-sm"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                            <?php $no++;
                                endwhile;
                            } ?>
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
                                    <a class="page-link"
                                        href="?search=<?= urlencode($search) ?>&sort=<?= $sort ?>&limit=<?= $limit ?>&page=<?= $i ?>">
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

<style>
    body {
        background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
        background-attachment: fixed;
        font-family: 'Poppins', sans-serif;
        color: #fff;
    }

    /* Glass effect & header */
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

    .header-gradient {
        background: linear-gradient(135deg, #535353 0%, #000000 100%);
    }

    /* Modern input/select */
    .modern-input,
    .modern-select {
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

    .modern-input:focus,
    .modern-select:focus {
        background: rgba(255, 255, 255, 0.15);
        border-color: #ff512f;
        box-shadow: 0 0 12px rgba(255, 81, 47, 0.6);
        outline: none;
    }

    .modern-select option {
        background: #1f1c2c;
        color: #fff;
    }

    /* Gradient button */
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

    /* Table */
    .modern-table th,
    .modern-table td {
        vertical-align: middle;
    }
</style>

<script>
    // Baca selengkapnya toggle
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('read-more')) {
            e.preventDefault();
            const tr = e.target.closest('tr');
            tr.querySelector('.short-desc').classList.toggle('d-none');
            tr.querySelector('.full-desc').classList.toggle('d-none');
            e.target.textContent =
                e.target.textContent === 'Baca selengkapnya' ? 'Tutup' : 'Baca selengkapnya';
        }
    });
</script>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>