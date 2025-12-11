<?php
include '../../app.php';

// Mengecek apakah form di kirim dengan method POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_petugas = htmlentities($_POST['nama_petugas']);
    $username = htmlentities($_POST['username']);
    $password = htmlentities($_POST['password']); // Password plaintext
    $level = htmlentities($_POST['level']);

    // Menggunakan tabel tb_petugas
    $qInsert = "INSERT INTO tb_petugas(nama_petugas, username, password, level) VALUES('$nama_petugas', '$username', '$password', '$level')";

    if (mysqli_query($connect, $qInsert)) {
        echo "
            <script>
                alert('Akun Berhasil Dibuat');
                window.location.href='../../pages/auth/login.php';
            </script>    
        ";
    } else {
        echo "
            <script>
                alert('Akun Gagal Dibuat : " . mysqli_error($connect) . "');
                window.location.href='../../pages/auth/register.php';
            </script> 
        ";
    }
}
