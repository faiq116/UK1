<?php
session_start(); // untuk memulai sesi $_SESSION
session_unset(); // menghapus semua variabel sesi
session_destroy(); // menghancurkan sesi sepenuhnya

echo "
        <script>
            alert('Berhasil Logout');
            window.location.href='../../pages/auth/login.php';
        </script>  
     ";
