<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
include '../../../config/connection.php';

$qPetugas = "SELECT * FROM tb_petugas";
$result   = mysqli_query($connect, $qPetugas) or die(mysqli_error($connect));
?>

<div class="container-fluid pt-4 px-4">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden"
                style="background: rgba(30, 30, 30, 0.95); backdrop-filter: blur(12px);">

                <!-- Header -->
                <div class="card-header border-0 text-white py-4 d-flex justify-content-between align-items-center"
                    style="background: linear-gradient(135deg, #333 0%, #000 100%); border-bottom:2px solid #d9534f;">
                    <h4 class="mb-0 fw-bold d-flex align-items-center">
                        <i class="bi bi-people-fill me-2 text-danger"></i> Data Operator
                    </h4>
                    <?php if (isset($_SESSION['level']) && $_SESSION['level'] === 'administrator') { ?>
                        <a href="./create.php"
                            class="btn btn-gradient px-4 py-2 rounded-pill shadow-sm text-white">
                            <i class="bi bi-plus-circle me-1"></i> Tambah
                        </a>
                    <?php } ?>
                </div>

                <!-- Body -->
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle mb-0 text-center table-custom">
                            <thead>
                                <tr>
                                    <th class="fw-semibold">No</th>
                                    <th class="fw-semibold text-start ps-3">Nama</th>
                                    <th class="fw-semibold">Username</th>
                                    <th class="fw-semibold">Level</th>
                                    <th class="fw-semibold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                while ($item = $result->fetch_object()):
                                    $badgeClass = "bg-secondary";
                                    if (strtolower($item->level) === "petugas") {
                                        $badgeClass = "bg-danger";
                                    } elseif (strtolower($item->level) === "administrator") {
                                        $badgeClass = "bg-success";
                                    }
                                ?>
                                    <tr>
                                        <td class="fw-bold text-white-50"><?= $no ?></td>
                                        <td class="text-start ps-3"><?= htmlspecialchars($item->nama_petugas) ?></td>
                                        <td><?= htmlspecialchars($item->username) ?></td>
                                        <td>
                                            <span class="badge <?= $badgeClass ?> text-uppercase px-3 py-2 shadow-sm rounded-pill">
                                                <?= $item->level ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if (isset($_SESSION['level']) && $_SESSION['level'] === 'administrator') { ?>
                                                <a href="./edit.php?id=<?= $item->id_petugas ?>"
                                                    class="btn btn-sm btn-outline-warning rounded-pill px-3 me-1 shadow-sm">
                                                    <i class="bi bi-pencil-square"></i> Edit
                                                </a>
                                                <a href="../../actions/petugas/destroy.php?id=<?= $item->id_petugas ?>"
                                                    class="btn btn-sm btn-outline-danger rounded-pill px-3 shadow-sm"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </a>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                <?php $no++;
                                endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Custom Style -->
<style>
    body {
        background: linear-gradient(135deg, #1c1c1c, #2e2e2e);
        background-attachment: fixed;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #f5f5f5;
    }

    .btn-gradient {
        background: linear-gradient(135deg, #d9534f, #b52b27);
        border: none;
        color: #fff;
        transition: all 0.3s ease;
        border-radius: 50px;
    }

    .btn-gradient:hover {
        background: #b52b27;
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.4);
    }

    /* Table Dark Modern */
    .table-dark {
        background: rgba(40, 40, 40, 0.9);
        color: #fff;
    }

    .table-dark thead th {
        color: #d9534f;
        font-weight: bold;
        border-bottom: 2px solid rgba(217, 83, 79, 0.5);
    }

    .table-dark tbody tr:hover {
        background: rgba(217, 83, 79, 0.15) !important;
        transition: background 0.3s ease;
    }

    /* Placeholder putih */
    input::placeholder,
    textarea::placeholder {
        color: rgba(255, 255, 255, 0.8) !important;
    }
</style>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>