<?php
require_once('../../../config/connection.php');

// Cek apakah tombol submit ditekan
if (isset($_POST['tombol'])) {
    $id         = $_GET['id'];
    $namafoto   = mysqli_real_escape_string($connect, $_POST['namafoto']);
    $deskripsi  = mysqli_real_escape_string($connect, $_POST['deskripsi']);

    // Ambil data lama
    $qLama   = "SELECT * FROM tb_foto WHERE id = $id LIMIT 1";
    $result  = mysqli_query($connect, $qLama);
    $fotoLama = mysqli_fetch_assoc($result);

    $namaFileLama = $fotoLama['foto'];

    // Cek apakah ada file baru diupload
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $tmpName  = $_FILES['foto']['tmp_name'];
        $fileName = time() . '_' . basename($_FILES['foto']['name']); // beri nama unik
        $target   = "../../../storages/foto/" . $fileName;

        // Pindahkan file
        if (move_uploaded_file($tmpName, $target)) {
            // Hapus file lama jika ada
            if (!empty($namaFileLama) && file_exists("../../../storages/foto/" . $namaFileLama)) {
                unlink("../../../storages/foto/" . $namaFileLama);
            }

            $namaFileBaru = $fileName;
        } else {
            // Jika gagal upload, tetap pakai file lama
            $namaFileBaru = $namaFileLama;
        }
    } else {
        // Tidak ada upload baru → pakai file lama
        $namaFileBaru = $namaFileLama;
    }

    // Update ke database
    $qUpdate = "UPDATE tb_foto 
                SET foto = '$namaFileBaru', namafoto = '$namafoto', deskripsi = '$deskripsi'
                WHERE id = $id";

    if (mysqli_query($connect, $qUpdate)) {
        header("Location: ../../pages/foto/index.php?status=success");
        exit;
        echo "
                <script>
                    alert('Data Berhasil Diubah');
                    window.location.href='../../pages/petugas/index.php';
                </script>    
            ";
    } else {
        echo "
                    <script>
                    alert('Data Gagal Diubah');
                    window.location.href='../../pages/petugas/edit.php';
                </script> 
                ";
    }
}
