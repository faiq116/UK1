<?php
include '../../app.php'; // pastikan koneksi $connect sudah tersedia

if (!isset($_GET['id'])) {
    echo "
        <script>
            alert('Tidak bisa memilih ID ini');
            window.location.href = '../../pages/petugas/index.php'
        </script>
        ";
    exit;
}

$id = escapeString($_GET['id']); // pakai escape untuk keamanan

$qSelect = "SELECT * FROM tb_petugas WHERE id_petugas = '$id'";
$result = mysqli_query($connect, $qSelect) or die(mysqli_error($connect));

$petugas = mysqli_fetch_object($result);
if (!$petugas) {
    die("Data tidak ditemukan");
}
