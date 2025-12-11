<?php
include '../../app.php';

if (isset($_POST['tombol'])) {
    $nama_petugas = escapeString($_POST['nama_petugas']);
    $username = escapeString($_POST['username']);
    $password = escapeString($_POST['password']);
    $level = escapeString($_POST['level']);

    $qInsert = "INSERT INTO tb_petugas(nama_petugas, username, password, level) VALUES('$nama_petugas', '$username', '$password', '$level')";

    if (mysqli_query($connect, $qInsert)) {
        echo "
            <script>
                alert('Data Berhasil Ditambah');
                window.location.href='../../pages/petugas/index.php';
            </script>    
        ";
    } else {
        echo "
            <script>
                alert('Data Gagal Ditambah : " . mysqli_error($connect) . "');
                window.location.href='../../pages/petugas/create.php';
            </script> 
        ";
    }
}
