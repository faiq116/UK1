<?php
session_start();
include '../../app.php';

// Mengecek apakah form di kirim dengan method POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = htmlspecialchars($_POST['username']);
    $password = htmlspecialchars($_POST['password']);

    // Menggunakan tabel tb_petugas
    $qSelect = "SELECT * FROM tb_petugas WHERE username = '$username'";
    $result = mysqli_query($connect, $qSelect);

    // Mengecek apakah ada hasil query
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_object();

        // Mencocokkan password (plaintext)
        if ($password === $row->password) {
            // Menyimpan informasi user ke session
            $_SESSION['id_petugas'] = $row->id_petugas;
            $_SESSION['username'] = $row->username;
            $_SESSION['nama_petugas'] = $row->nama_petugas;
            $_SESSION['level'] = $row->level;

            echo "
                <script>
                 alert('Berhasil Login');
                 window.location.href='../../pages/dashboard/index.php';
                </script>    
            ";
        } else {
            echo "
                <script>
                 alert('Password Salah');
                 window.location.href='../../pages/auth/login.php';
                </script>
            ";
        }
    } else {
        echo "
            <script>
             alert('Username salah atau belum terdaftar');
             window.location.href='../../pages/auth/login.php';
            </script>
        ";
    }
}
