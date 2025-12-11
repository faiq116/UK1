<?php
// Koneksi database
include '../../app.php';
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';

// Query data lelang
$qlelang = "
    SELECT 
        l.id_lelang,
        l.tgl_lelang,
        b.nama_barang,
        b.harga_awal,
        l.harga_akhir,
        l.status,
        p.nama_petugas,
        m.nama_lengkap AS nama_pemenang
    FROM tb_lelang l
    LEFT JOIN tb_barang b ON l.id_barang = b.id_barang
    LEFT JOIN tb_petugas p ON l.id_petugas = p.id_petugas
    LEFT JOIN history_lelang h ON l.id_lelang = h.id_lelang AND h.status = 'pemenang'
    LEFT JOIN tb_masyarakat m ON h.id_user = m.id_user
    ORDER BY l.tgl_lelang ASC
";

$result = mysqli_query($connect, $qlelang) or die(mysqli_error($connect));
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Lelang Online</title>
    <style>
        body {
            background: #111;
            color: #eee;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }

        .report-container {
            max-width: 1000px;
            margin: 40px auto;
            background: #1b1b1b;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.4);
        }

        h2 {
            text-align: center;
            color: #ff3b2e;
            margin-bottom: 25px;
            font-size: 26px;
        }

        .print-btn {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 20px;
            background: #ff3b2e;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s ease;
        }

        .print-btn:hover {
            background: #e02a1f;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
            border-radius: 10px;
        }

        thead {
            background: linear-gradient(90deg, #2c2c2c 0%, #1a1a1a 100%);
        }

        thead th {
            padding: 14px 10px;
            color: #ff3b2e;
            text-align: center;
            border-bottom: 2px solid #ff3b2e;
            font-weight: 600;
        }

        tbody td {
            padding: 12px 10px;
            border-bottom: 1px solid #333;
            text-align: center;
            color: #fff;
        }

        tbody tr:nth-child(even) {
            background: #222;
        }

        .status-open {
            color: #5cb85c;
            font-weight: 600;
        }

        .status-closed {
            color: #f0ad4e;
            font-weight: 600;
        }

        .status-cancelled {
            color: #d9534f;
            font-weight: 600;
        }

        /* --- CETAK --- */
        @media print {
            body {
                background: #fff;
                color: #000;
            }

            .print-btn {
                display: none !important;
            }

            .report-container {
                background: #fff;
                box-shadow: none;
                padding: 0;
                margin: 0;
            }

            /* pastikan tabel & judul tidak terpisah */
            .report-container,
            h2,
            table,
            thead,
            tbody,
            tr,
            td,
            th {
                page-break-inside: avoid !important;
                page-break-before: auto;
                page-break-after: auto;
            }
        }
    </style>
</head>

<body>
    <div class="report-container">
        <button class="print-btn" onclick="window.print()">Cetak Laporan</button>
        <h2>📝 Laporan Lelang Online</h2>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Lelang</th>
                    <th>Tanggal</th>
                    <th>Nama Barang</th>
                    <th>Harga Awal</th>
                    <th>Harga Akhir</th>
                    <th>Pemenang</th>
                    <th>Petugas</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                while ($item = $result->fetch_object()):
                    $statusClass = '';
                    switch ($item->status) {
                        case 'dibuka':
                            $statusClass = 'status-open';
                            break;
                        case 'ditutup':
                            $statusClass = 'status-closed';
                            break;
                        case 'batal':
                            $statusClass = 'status-cancelled';
                            break;
                    }
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $item->id_lelang ?></td>
                        <td><?= $item->tgl_lelang ?></td>
                        <td><?= $item->nama_barang ?></td>
                        <td>Rp<?= number_format($item->harga_awal, 0, ',', '.') ?></td>
                        <td>Rp<?= number_format($item->harga_akhir ?? 0, 0, ',', '.') ?></td>
                        <td><?= $item->nama_pemenang ?? '-' ?></td>
                        <td><?= $item->nama_petugas ?? '-' ?></td>
                        <td><span class="<?= $statusClass ?>"><?= strtoupper($item->status) ?></span></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php
    include '../../partials/footer.php';
    include '../../partials/script.php';
    ?>
</body>

</html>