<?php
include '../../../config/connection.php'; // Sesuaikan path ke file koneksi Anda

if (isset($_POST['tombol'])) {

    $namafoto = mysqli_real_escape_string($connect, $_POST['namafoto']);
    $deskripsi = mysqli_real_escape_string($connect, $_POST['deskripsi']);

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {

        $file = $_FILES['foto'];
        $fileTmpName = $file['tmp_name'];

        // 1. Tentukan direktori tujuan
        $storages = "../../../storages/foto/";

        // 2. Buat direktori jika belum ada
        if (!is_dir($storages)) {
            mkdir($storages, 0775, true);
        }

        // 3. Buat nama file baru yang unik
        $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $imageNew = time() . uniqid('', true) . "." . $fileExtension;
        $destination = $storages . $imageNew;

        // 4. Pindahkan file
        if (move_uploaded_file($fileTmpName, $destination)) {
            // Masukkan ke database lengkap dengan namafoto dan deskripsi
            $qInsert = "INSERT INTO tb_foto (foto, namafoto, deskripsi) 
                        VALUES ('$imageNew', '$namafoto', '$deskripsi')";

            if (mysqli_query($connect, $qInsert)) {
                echo "<script>
                    alert('Data berhasil ditambah');
                    window.location.href='../../pages/foto/index.php';
                </script>";
            } else {
                unlink($destination); // Hapus file jika query gagal
                echo "<script>
                    alert('Gagal menyimpan data ke database.');
                    window.location.href='../../pages/foto/create.php';
                </script>";
            }
        } else {
            echo "<script>
                alert('Gagal mengunggah file. Periksa izin (permission) pada folder storages.');
                window.location.href='../../pages/foto/create.php';
            </script>";
        }
    } else {
        echo "<script>
            alert('Tidak ada file yang dipilih atau terjadi kesalahan.');
            window.location.href='../../pages/foto/create.php';
        </script>";
    }
}
