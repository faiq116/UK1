<?php
require_once(__DIR__ . '/../../../config/connection.php');

// pastikan request POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_barang = intval($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? '';

    if ($id_barang <= 0 || ($status !== 'dibuka' && $status !== 'ditutup')) {
        http_response_code(400);
        echo "Data tidak valid";
        exit;
    }

    // cek apakah sudah ada lelang untuk barang ini
    $qCheck = "SELECT id_lelang FROM tb_lelang WHERE id_barang = $id_barang LIMIT 1";
    $resCheck = mysqli_query($connect, $qCheck);

    if (mysqli_num_rows($resCheck) > 0) {
        // kalau sudah ada, update status
        $row = mysqli_fetch_assoc($resCheck);
        $id_lelang = $row['id_lelang'];

        $qUpdate = "UPDATE tb_lelang SET status = '$status' WHERE id_lelang = $id_lelang";
        if (mysqli_query($connect, $qUpdate)) {
            echo "Status berhasil diperbarui";
        } else {
            http_response_code(500);
            echo "Gagal update: " . mysqli_error($connect);
        }
    } else {
        // kalau belum ada, insert record lelang baru
        $tgl = date('Y-m-d');
        $qInsert = "INSERT INTO tb_lelang (id_barang, tgl_lelang, status) 
                    VALUES ($id_barang, '$tgl', '$status')";
        if (mysqli_query($connect, $qInsert)) {
            echo "Status baru berhasil dibuat";
        } else {
            http_response_code(500);
            echo "Gagal insert: " . mysqli_error($connect);
        }
    }
} else {
    http_response_code(405);
    echo "Metode tidak diizinkan";
}
