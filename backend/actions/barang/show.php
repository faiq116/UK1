<?php
include '../../../config/connection.php'; // Sesuaikan path ke file koneksi Anda

if (isset($_POST['tombol'])) {

    $nama_barang   = mysqli_real_escape_string($connect, $_POST['nama_barang']);
    $tgl           = mysqli_real_escape_string($connect, $_POST['tgl']);
    $harga_awal    = mysqli_real_escape_string($connect, $_POST['harga_awal']);
    $deskripsi     = mysqli_real_escape_string($connect, $_POST['deskripsi_barang']);

    // Direktori penyimpanan foto
    $storages = "../../../storages/barang/";

    if (!is_dir($storages)) {
        mkdir($storages, 0775, true);
    }

    $fotoNames = [];

    if (isset($_FILES['foto']) && !empty($_FILES['foto']['name'][0])) {
        $totalFiles = count($_FILES['foto']['name']);

        for ($i = 0; $i < $totalFiles; $i++) {
            $fileTmpName = $_FILES['foto']['tmp_name'][$i];
            $fileName = $_FILES['foto']['name'][$i];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            // Buat nama unik untuk file
            $imageNew = time() . '_' . uniqid() . "." . $fileExtension;
            $destination = $storages . $imageNew;

            if (move_uploaded_file($fileTmpName, $destination)) {
                $fotoNames[] = $imageNew;
            }
        }
    }

    // Simpan daftar foto dalam bentuk JSON
    $fotoJson = json_encode($fotoNames);

    // Insert hanya ke tb_barang
    $qInsertBarang = "
        INSERT INTO tb_barang (nama_barang, tgl, harga_awal, deskripsi_barang, foto) 
        VALUES ('$nama_barang', '$tgl', '$harga_awal', '$deskripsi', '$fotoJson')
    ";

    if (mysqli_query($connect, $qInsertBarang)) {
        echo "<script>
            alert('Data barang berhasil ditambah');
            window.location.href='../../pages/barang/index.php';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menyimpan data ke database.');
            window.location.href='../../pages/barang/create.php';
        </script>";
    }
}
