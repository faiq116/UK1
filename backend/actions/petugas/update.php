<?php
include '../../app.php';
include './show.php';

if (isset($_POST['tombol'])) {
    $nama_petugas = escapeString($_POST['nama_petugas']);
    $username = escapeString($_POST['username']);
    $password = escapeString($_POST['password']);
    $level = escapeString($_POST['level']);

    $qUpdate = "UPDATE tb_petugas SET nama_petugas='$nama_petugas', username='$username', password='$password', level='$level' WHERE id_petugas='$petugas->id_petugas'";

    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
    if ($result) {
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
                    window.location.href='../../pages/petugas/edit.php?id=$petugas->id_petugas';
                </script> 
                ";
    }
}
