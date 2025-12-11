<?php
include '../../app.php';

if (isset($_POST['tombol'])) {
    $id_barang = intval($_POST['id_barang']);
    if ($id_barang <= 0) {
        die("ID barang tidak valid.");
    }

    // Data barang
    $nama_barang      = escapeString($_POST['nama_barang']);
    $tgl              = $_POST['tgl'] ?? date('Y-m-d');
    $harga_awal       = escapeString($_POST['harga_awal']);
    $deskripsi_barang = escapeString($_POST['deskripsi_barang']);

    // Data lelang
    $status       = $_POST['status'] ?? null;
    $tgl_lelang   = $_POST['tgl_lelang'] ?? null;
    $harga_akhir  = !empty($_POST['harga_akhir']) ? intval($_POST['harga_akhir']) : null;

    // Ambil foto lama
    $qSelect = "SELECT foto FROM tb_barang WHERE id_barang='$id_barang'";
    $resSelect = mysqli_query($connect, $qSelect);
    $barangLama = mysqli_fetch_assoc($resSelect);
    $existing_foto = !empty($barangLama['foto']) ? json_decode($barangLama['foto'], true) : [];

    $foto_sql = "";

    // Jika upload foto baru
    if (!empty($_FILES['foto']['name'][0])) {
        // Hapus foto lama
        foreach ($existing_foto as $old_foto) {
            $file_path = "../../../storages/barang/" . $old_foto;
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }

        // Upload foto baru
        $foto_names = [];
        $folder = "../../../storages/barang/";
        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        foreach ($_FILES['foto']['tmp_name'] as $key => $tmp_name) {
            $foto_name = $_FILES['foto']['name'][$key];
            $ext = pathinfo($foto_name, PATHINFO_EXTENSION);
            $imageNew = time() . '_' . uniqid() . "." . strtolower($ext);
            $target_file = $folder . $imageNew;

            if (move_uploaded_file($tmp_name, $target_file)) {
                $foto_names[] = $imageNew;
            }
        }

        $foto_json = json_encode($foto_names);
        $foto_sql = ", foto='$foto_json'";
    }

    // Update barang
    $qUpdateBarang = "
        UPDATE tb_barang 
        SET nama_barang='$nama_barang', 
            tgl='$tgl', 
            harga_awal='$harga_awal', 
            deskripsi_barang='$deskripsi_barang'
            $foto_sql
        WHERE id_barang='$id_barang'
    ";

    if (mysqli_query($connect, $qUpdateBarang)) {
        // Cek apakah barang sudah punya data lelang
        $qCheck = "SELECT id_lelang FROM tb_lelang WHERE id_barang='$id_barang'";
        $resCheck = mysqli_query($connect, $qCheck);

        if (mysqli_num_rows($resCheck) > 0) {
            // Update lelang
            $qUpdateLelang = "
                UPDATE tb_lelang 
                SET tgl_lelang = " . ($tgl_lelang ? "'$tgl_lelang'" : "NULL") . ",
                    status = " . ($status ? "'$status'" : "NULL") . "
                    " . ($harga_akhir !== null ? ", harga_akhir = $harga_akhir" : "") . "
                WHERE id_barang = '$id_barang'
            ";
            mysqli_query($connect, $qUpdateLelang);
        } else {
            // Insert lelang baru
            $qInsertLelang = "
                INSERT INTO tb_lelang (id_barang, tgl_lelang, status, harga_akhir)
                VALUES (
                    '$id_barang',
                    " . ($tgl_lelang ? "'$tgl_lelang'" : "NULL") . ",
                    " . ($status ? "'$status'" : "NULL") . ",
                    " . ($harga_akhir !== null ? $harga_akhir : "NULL") . "
                )
            ";
            mysqli_query($connect, $qInsertLelang);
        }

        echo "<script>
                alert('Data barang & lelang berhasil diubah');
                window.location.href='../../pages/barang/index.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal update: " . mysqli_error($connect) . "');
                window.location.href='../../pages/barang/edit.php?id=$id_barang';
              </script>";
    }
}
