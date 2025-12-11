<?php
include '../../app.php';
include './show.php';

// Pastikan folder storage
$storage_dir = realpath(__DIR__ . '/../../../storages/barang/');

// Cek apakah ada foto yang terdaftar
if (!empty($barang->foto)) {
    // Pecah string foto (kalau dipisah koma)
    $fotos = explode(',', $barang->foto);

    foreach ($fotos as $foto_name) {
        $foto_name = trim($foto_name);

        if ($foto_name !== '') {
            $file_path = $storage_dir . DIRECTORY_SEPARATOR . $foto_name;

            // Cek apakah file ada sebelum dihapus
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }
    }
}

// Hapus data dari database
$qDelete = "DELETE FROM tb_barang WHERE id_barang = '$barang->id_barang'";
$result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

// Cek apakah data berhasil dihapus
if ($result) {
    echo "
        <script>
            alert('Data Berhasil Dihapus');
            window.location.href='../../pages/barang/index.php';
        </script>    
    ";
} else {
    echo "
        <script>
            alert('Data Gagal Dihapus: " . mysqli_error($connect) . "');
            window.location.href='../../pages/barang/index.php';
        </script> 
    ";
}
