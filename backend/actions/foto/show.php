<?php
include '../../app.php'; // pastikan koneksi $connect sudah tersedia

if (!isset($_GET['id'])) {
    echo "
        <script>
            alert('Tidak bisa memilih ID ini');
            window.location.href = '../../pages/foto/index.php'
        </script>
        ";
    exit;
}

$id = escapeString($_GET['id']); // pakai escape untuk keamanan

$qSelect = "SELECT * FROM tb_foto WHERE id = '$id'";
$result = mysqli_query($connect, $qSelect) or die(mysqli_error($connect));

$foto = mysqli_fetch_object($result);
if (!$foto) {
    die("Data tidak ditemukan");
}
