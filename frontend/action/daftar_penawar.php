<?php
include '../../config/connection.php';


$id_barang = intval($_GET['id_barang'] ?? 0);

$qHistory = "
    SELECT m.nama_lengkap, m.email, m.telp, h.penawaran_harga, h.status, m.id_user
    FROM history_lelang h
    JOIN tb_masyarakat m ON h.id_user = m.id_user
    WHERE h.id_barang = $id_barang
    ORDER BY h.penawaran_harga DESC
";
$rHistory = mysqli_query($connect, $qHistory) or die(mysqli_error($connect));
?>

<table class="table table-striped">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>Telp</th>
            <th>Penawaran</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $rHistory->fetch_object()): ?>
            <tr>
                <td><?= htmlspecialchars($row->nama_lengkap) ?></td>
                <td><?= htmlspecialchars($row->email) ?></td>
                <td><?= htmlspecialchars($row->telp) ?></td>
                <td>Rp<?= number_format($row->penawaran_harga, 0, ',', '.') ?></td>
                <td>
                    <?php if ($row->status == 'pemenang'): ?>
                        <span class="badge bg-success">Pemenang</span>
                    <?php elseif ($row->status == 'kalah'): ?>
                        <span class="badge bg-danger">Kalah</span>
                    <?php else: ?>
                        <span class="badge bg-secondary">Tunda</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>